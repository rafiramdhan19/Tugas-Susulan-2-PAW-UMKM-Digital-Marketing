<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('product.seller')->get();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn ($i) => $i->qty * $i->product->price),
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $request->validate(['qty' => 'required|integer|min:1']);
        abort_unless($product->is_active, 404);

        if ($product->seller_id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat membeli produk sendiri.');
        }

        $item = CartItem::firstOrNew(['user_id' => auth()->id(), 'product_id' => $product->id]);
        $newQty = ($item->qty ?? 0) + $request->qty;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi (tersisa {$product->stock}).");
        }

        $item->qty = $newQty;
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $request->validate(['qty' => 'required|integer|min:1']);

        if ($request->qty > $item->product->stock) {
            return back()->with('error', "Stok tidak mencukupi (tersisa {$item->product->stock}).");
        }

        $item->update(['qty' => $request->qty]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $item->delete();

        return back()->with('success', 'Item dihapus.');
    }
}
