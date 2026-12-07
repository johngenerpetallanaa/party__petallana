<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * SHOPPER side — storefront catalog + product detail page.
 */
class ShopController extends Controller
{
    public const FILTERS = ['search', 'category', 'occasion', 'min', 'max', 'in_stock', 'on_sale'];

    public function index(Request $request)
    {
        $products = Product::with('category')
            ->filter($request->only(self::FILTERS))
            ->sorted($request->input('sort'))
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('products')->orderBy('name')->get();

        // How many products each occasion has (for the occasion tiles)
        $occasions = collect(Product::OCCASIONS)->map(fn ($emoji, $name) => [
            'emoji' => $emoji,
            'count' => Product::where('occasions', 'like', "%,{$name},%")->count(),
        ]);

        return view('shop.index', [
            'products'   => $products,
            'categories' => $categories,
            'occasions'  => $occasions,
            'featured'   => Product::latest('id')->take(4)->get(),
            'deals'      => Product::whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price')->where('stock', '>', 0)->latest('id')->take(4)->get(),
            'totalCount' => Product::count(),
            'filtering'  => $request->anyFilled(self::FILTERS),
        ]);
    }

    public function show(Product $product)
    {
        $product->load('category');

        $related = Product::where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
