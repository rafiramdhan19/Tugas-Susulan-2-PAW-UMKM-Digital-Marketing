<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = auth()->user()->sales()->with('buyer')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('seller.orders.index', compact('orders'));
    }

    public function show(Order $order, TrackingService $tracking)
    {
        abort_unless($order->seller_id === auth()->id(), 403);
        $order->load(['items', 'buyer']);

        $track = $order->tracking_number ? $tracking->track($order->courier, $order->tracking_number) : null;

        return view('seller.orders.show', compact('order', 'track'));
    }

    /** Alur: pending -> paid -> shipped (isi resi). pending/paid boleh dibatalkan. */
    public function update(Request $request, Order $order)
    {
        abort_unless($order->seller_id === auth()->id(), 403);

        $action = $request->validate(['action' => 'required|in:confirm_payment,ship,cancel'])['action'];

        match (true) {
            $action === 'confirm_payment' && $order->status === 'pending' =>
                $order->update(['status' => 'paid', 'paid_at' => now()]),

            $action === 'ship' && $order->status === 'paid' => $this->ship($request, $order),

            $action === 'cancel' && in_array($order->status, ['pending', 'paid']) => DB::transaction(function () use ($order) {
                $order->restock();
                $order->update(['status' => 'cancelled']);
            }),

            default => abort(422, 'Perubahan status tidak valid.'),
        };

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    private function ship(Request $request, Order $order): void
    {
        $data = $request->validate(['tracking_number' => 'required|string|max:50']);

        $order->update([
            'status' => 'shipped', 'tracking_number' => $data['tracking_number'], 'shipped_at' => now(),
        ]);
    }
}
