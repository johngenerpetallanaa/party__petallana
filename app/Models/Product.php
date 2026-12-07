<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** Occasions a product can be tagged with => emoji shown in the store. */
    public const OCCASIONS = [
        'Birthday'    => '🎂',
        'Wedding'     => '💍',
        'Debut'       => '👑',
        'Baby Shower' => '🍼',
        'Christening' => '🕊️',
        'Graduation'  => '🎓',
        'Anniversary' => '💐',
        'Halloween'   => '🎃',
        'Christmas'   => '🎄',
        'New Year'    => '🎆',
    ];

    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'sale_price',
        'stock', 'color', 'pack_size', 'occasions', 'image',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock'      => 'integer',
        'pack_size'  => 'integer',
    ];

    /* ---------------- Relationships ---------------- */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------------- Helpers used in the views ---------------- */

    /** ",Birthday,Wedding," → ['Birthday', 'Wedding'] */
    public function occasionList(): array
    {
        return array_values(array_filter(explode(',', (string) $this->occasions)));
    }

    public function onSale(): bool
    {
        return $this->sale_price !== null && (float) $this->sale_price < (float) $this->price;
    }

    public function currentPrice(): float
    {
        return (float) ($this->onSale() ? $this->sale_price : $this->price);
    }

    public function discountPercent(): int
    {
        return $this->onSale()
            ? (int) round((1 - (float) $this->sale_price / (float) $this->price) * 100)
            : 0;
    }

    /** 'out', 'low' or 'in' */
    public function stockStatus(): string
    {
        return match (true) {
            $this->stock <= 0 => 'out',
            $this->stock <= 5 => 'low',
            default           => 'in',
        };
    }

    public function imageUrl(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset('placeholder.svg');
    }

    /* ---------------- Query scopes ---------------- */

    /** Product::filter($request->only([...])) — works on SQLite and MySQL. */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('color', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
            ->when($filters['occasion'] ?? null, fn ($q, $o) => $q->where('occasions', 'like', "%,{$o},%"))
            ->when(is_numeric($filters['min'] ?? null), fn ($q) => $q->whereRaw('COALESCE(sale_price, price) >= ?', [$filters['min']]))
            ->when(is_numeric($filters['max'] ?? null), fn ($q) => $q->whereRaw('COALESCE(sale_price, price) <= ?', [$filters['max']]))
            ->when($filters['in_stock'] ?? null, fn ($q) => $q->where('stock', '>', 0))
            ->when($filters['on_sale'] ?? null, fn ($q) => $q->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price'))
            ->when($filters['stock'] ?? null, function ($q, $stock) {
                if ($stock === 'out') $q->where('stock', 0);
                if ($stock === 'low') $q->whereBetween('stock', [1, 5]);
            });
    }

    public function scopeSorted(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc'  => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            'name'       => $query->orderBy('name'),
            'stock'      => $query->orderBy('stock'),
            default      => $query->latest('id'),
        };
    }
}
