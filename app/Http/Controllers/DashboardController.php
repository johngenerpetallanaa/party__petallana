<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

/**
 * BONUS — admin dashboard summary.
 */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'products'       => Product::count(),
            'withImages'     => Product::whereNotNull('image')->count(),
            'categories'     => Category::count(),
            'outOfStock'     => Product::where('stock', 0)->count(),
            'onSale'         => Product::whereNotNull('sale_price')->count(),
            'units'          => (int) Product::sum('stock'),
            'inventoryValue' => (float) Product::selectRaw('COALESCE(SUM(price * stock), 0) as total')->value('total'),
        ];

        $occasions = collect(Product::OCCASIONS)->map(fn ($emoji, $name) => [
            'emoji' => $emoji,
            'count' => Product::where('occasions', 'like', "%,{$name},%")->count(),
        ]);

        return view('dashboard', [
            'stats'      => $stats,
            'goal'       => 100,
            'categories' => Category::withCount('products')->orderByDesc('products_count')->get(),
            'occasions'  => $occasions,
            'lowStock'   => Product::where('stock', '<=', 5)->orderBy('stock')->take(6)->get(),
            'recent'     => Product::with('category')->latest('id')->take(6)->get(),
        ]);
    }
}
