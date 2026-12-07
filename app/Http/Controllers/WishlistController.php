<?php

namespace App\Http\Controllers;

use App\Models\Product;

/**
 * BONUS — session-based wishlist ("Party board").
 * session('wishlist') = [productId, productId, ...]
 */
class WishlistController extends Controller
{
    public function index()
    {
        $ids      = session('wishlist', []);
        $products = Product::with('category')->whereIn('id', $ids)->get();

        // Forget products that were deleted from the store
        session(['wishlist' => $products->pluck('id')->all()]);

        return view('wishlist.index', compact('products'));
    }

    public function toggle(Product $product)
    {
        $list = session('wishlist', []);

        if (in_array($product->id, $list)) {
            $list    = array_values(array_diff($list, [$product->id]));
            $message = 'Removed from your party board.';
        } else {
            $list[]  = $product->id;
            $message = 'Saved to your party board ♥';
        }

        session(['wishlist' => $list]);

        return back()->with('success', $message);
    }
}
