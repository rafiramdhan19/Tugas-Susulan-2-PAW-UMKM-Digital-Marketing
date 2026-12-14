<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products()->with('category')->latest()->paginate(10);

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.form', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        auth()->user()->products()->create($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        $this->authorizeOwner($product);

        return view('seller.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeOwner($product);
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeOwner($product);

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    private function authorizeOwner(Product $product): void
    {
        abort_unless($product->seller_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'price'       => 'required|integer|min:100',
            'stock'       => 'required|integer|min:0',
            'weight'      => 'required|integer|min:1',     // gram
            'photo'       => 'nullable|image|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        return $data;
    }
}
