<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\User;
use App\Services\ShippingService;
use Illuminate\Http\Request;

/** Endpoint AJAX untuk pencarian lokasi & estimasi ongkir. */
class ShippingController extends Controller
{
    public function __construct(private ShippingService $shipping) {}

    public function destinations(Request $request)
    {
        $request->validate(['q' => 'required|string|min:3']);

        return response()->json($this->shipping->searchDestination($request->q));
    }

    /** Ongkir untuk barang milik satu penjual di keranjang pembeli. */
    public function cost(Request $request)
    {
        $data = $request->validate([
            'seller_id'      => 'required|exists:users,id',
            'destination_id' => 'required|integer',
            'courier'        => 'required|in:'.implode(',', array_keys(config('shipping.couriers'))),
        ]);

        $seller = User::findOrFail($data['seller_id']);

        if (! $seller->destination_id) {
            return response()->json(['message' => 'Penjual belum mengatur alamat asal pengiriman.'], 422);
        }

        $weight = CartItem::with('product')->where('user_id', auth()->id())
            ->whereHas('product', fn ($q) => $q->where('seller_id', $seller->id))
            ->get()->sum(fn ($i) => $i->qty * $i->product->weight);

        $services = $this->shipping->cost($seller->destination_id, (int) $data['destination_id'], $weight, $data['courier']);

        return response()->json(['weight' => $weight, 'services' => $services]);
    }
}
