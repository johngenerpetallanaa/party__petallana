<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN side — full CRUD with image upload (+ duplicate and bulk delete).
 * The shopper-facing catalog lives in ShopController.
 */
class ProductController extends Controller
{
    /** READ — admin products table */
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->filter($request->only(['search', 'category', 'stock']))
            ->sorted($request->input('sort'))
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /** CREATE — form. ?from=ID pre-fills it from an existing product (Duplicate button). */
    public function create(Request $request)
    {
        return view('products.create', [
            'categories' => Category::orderBy('name')->get(),
            'template'   => $request->filled('from') ? Product::find($request->input('from')) : null,
            'uploaded'   => Product::count(),
        ]);
    }

    /** CREATE — validate, upload the image, save */
    public function store(ProductRequest $request)
    {
        $data = $request->productData();

        // Saves to storage/app/public/products and returns "products/xxxx.jpg"
        $data['image'] = $request->file('image')->store('products', 'public');

        $product = Product::create($data);

        // "Save & add another" → back to an empty form, keeping category + occasions
        if ($request->boolean('add_another')) {
            return redirect()->route('products.create')
                ->withInput($request->only('category_id', 'occasions'))
                ->with('success', "“{$product->name}” uploaded! Keep going 🎉");
        }

        return redirect()->route('shop.show', $product)
            ->with('success', 'Product uploaded successfully!')
            ->with('confetti', true);
    }

    /** READ (single) — the detail page lives on the storefront */
    public function show(Product $product)
    {
        return redirect()->route('shop.show', $product);
    }

    /** UPDATE — pre-filled form */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /** UPDATE — save; replace the photo only if a new one was chosen */
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->productData();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('shop.show', $product)
            ->with('success', 'Product updated successfully!');
    }

    /** DELETE — remove the record and its image file */
    public function destroy(Product $product)
    {
        $fromDetailPage = url()->previous() === route('shop.show', $product);

        $this->deleteWithImage($product);

        return ($fromDetailPage ? redirect()->route('products.index') : back())
            ->with('success', 'Product deleted successfully');
    }

    /** DELETE (bonus) — delete several selected products at once */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'ids'   => ['required', 'array'],
            'ids.*' => ['integer', 'exists:products,id'],
        ], ['ids.required' => 'Select at least one product first.'])['ids'];

        Product::whereIn('id', $ids)->get()->each(fn ($p) => $this->deleteWithImage($p));

        return back()->with('success', count($ids) . ' products deleted successfully');
    }

    private function deleteWithImage(Product $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
    }
}
