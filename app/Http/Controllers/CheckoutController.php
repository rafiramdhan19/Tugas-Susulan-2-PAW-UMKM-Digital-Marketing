<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private ShippingService $shipping) {}

    public function show()
    {
        $items = auth()->user()->cartItems()->with('product.seller')->get();

        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('checkout.index', [
            'groups'   => $items->groupBy(fn ($i) => $i->product->seller_id),
            'couriers' => config('shipping.couriers'),
            'user'     => auth()->user(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name'    => 'required|string|max:100',
            'recipient_phone'   => 'required|string|max:20',
            'shipping_address'  => 'required|string|max:500',
            'destination_id'    => 'required|integer',
            'destination_label' => 'required|string|max:255',
            'shipping'          => 'required|array|min:1',          // shipping[seller_id] = "kurir|LAYANAN"
        ]);

        $user  = auth()->user();
        $items = $user->cartItems()->with('product.seller')->get();
        abort_if($items->isEmpty(), 404);

        $orders = DB::transaction(function () use ($request, $user, $items) {
            $created = [];

            foreach ($items->groupBy(fn ($i) => $i->product->seller_id) as $sellerId => $group) {
                $seller = $group->first()->product->seller;

                if (! $seller->destination_id) {
                    throw ValidationException::withMessages(['shipping' => "Toko {$seller->store_name} belum mengatur lokasi asal pengiriman."]);
                }

                $choice = $request->input("shipping.$sellerId");
                if (! $choice || ! str_contains($choice, '|')) {
                    throw ValidationException::withMessages(['shipping' => "Pilih kurir & layanan untuk toko {$seller->store_name}."]);
                }
                [$courier, $service] = explode('|', $choice, 2);

                // Hitung ulang di server - jangan percaya ongkir dari browser
                $weight   = $group->sum(fn ($i) => $i->qty * $i->product->weight);
                $options  = collect($this->shipping->cost($seller->destination_id, (int) $request->destination_id, $weight, $courier));
                $selected = $options->firstWhere('service', $service);

                if (! $selected) {
                    throw ValidationException::withMessages(['shipping' => "Layanan pengiriman toko {$seller->store_name} tidak valid."]);
                }

                $subtotal = 0;
                $rows = [];

                foreach ($group as $item) {
                    // kunci baris produk agar stok konsisten saat checkout bersamaan
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                    if (! $product->is_active || $product->stock < $item->qty) {
                        throw ValidationException::withMessages(['stock' => "Stok {$product->name} tidak mencukupi."]);
                    }

                    $product->decrement('stock', $item->qty);
                    $line = $product->price * $item->qty;
                    $subtotal += $line;

                    $rows[] = [
                        'product_id' => $product->id, 'product_name' => $product->name,
                        'price' => $product->price, 'qty' => $item->qty, 'subtotal' => $line,
                    ];
                }

                $order = Order::create([
                    'invoice'           => 'INV-'.now()->format('Ymd').'-'.strtoupper(\Illuminate\Support\Str::random(6)),
                    'buyer_id'          => $user->id,
                    'seller_id'         => $sellerId,
                    'recipient_name'    => $request->recipient_name,
                    'recipient_phone'   => $request->recipient_phone,
                    'shipping_address'  => $request->shipping_address,
                    'destination_id'    => $request->destination_id,
                    'destination_label' => $request->destination_label,
                    'courier'           => $courier,
                    'courier_service'   => $service,
                    'total_weight'      => $weight,
                    'shipping_cost'     => $selected['cost'],
                    'etd'               => $selected['etd'],
                    'subtotal'          => $subtotal,
                    'total'             => $subtotal + $selected['cost'],
                ]);

                $order->items()->createMany($rows);
                $created[] = $order;
            }

            $user->cartItems()->delete();

            return $created;
        });

        return redirect()->route('orders.index')->with('success', count($orders).' pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
