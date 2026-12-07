<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * BONUS — session-based shopping cart.
 * session('cart') = [ productId => quantity, ... ]
 */
class CartController extends Controller
{
    public const FREE_SHIPPING = 2000;
    public const SHIPPING_FEE  = 150;

    public function index()
    {
        $cart     = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        // Forget products that were deleted from the store
        $cart = array_intersect_key($cart, $products->keyBy('id')->all());
        session(['cart' => $cart]);

        $items = $products->map(fn ($product) => (object) [
            'product' => $product,
            'qty'     => $cart[$product->id],
            'total'   => $product->currentPrice() * $cart[$product->id],
        ]);

        $subtotal = $items->sum('total');
        $savings  = $items->sum(fn ($i) => ((float) $i->product->price - $i->product->currentPrice()) * $i->qty);
        $shipping = $subtotal >= self::FREE_SHIPPING || $subtotal == 0 ? 0 : self::SHIPPING_FEE;

        return view('cart.index', [
            'items'        => $items,
            'subtotal'     => $subtotal,
            'savings'      => $savings,
            'shipping'     => $shipping,
            'freeShipping' => self::FREE_SHIPPING,
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['qty' => ['nullable', 'integer', 'min:1', 'max:999']]);

        if ($product->stock <= 0) {
            return back()->with('error', 'Sorry, this item is sold out.');
        }

        $cart = session('cart', []);
        $qty  = ($cart[$product->id] ?? 0) + (int) $request->input('qty', 1);

        $cart[$product->id] = min($qty, $product->stock);
        session(['cart' => $cart]);

        return back()
            ->with('success', "Added “{$product->name}” to your cart!")
            ->with('confetti', true);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:999']]);

        $cart = session('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id] = max(1, min((int) $request->qty, $product->stock));
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Cart cleared.');
    }
}
