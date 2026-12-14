<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\TrackingService;
use Illuminate\Support\Facades\DB;

/** Riwayat transaksi pembeli. */
class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->purchases()->with('seller')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order, TrackingService $tracking)
    {
        abort_unless($order->buyer_id === auth()->id(), 403);
        $order->load(['items', 'seller']);

        $track = $order->tracking_number ? $tracking->track($order->courier, $order->tracking_number) : null;

        return view('orders.show', compact('order', 'track'));
    }

    public function complete(Order $order)
    {
        abort_unless($order->buyer_id === auth()->id() && $order->status === 'shipped', 403);
        $order->update(['status' => 'completed']);

        return back()->with('success', 'Terima kasih! Pesanan ditandai selesai.');
    }

    public function cancel(Order $order)
    {
        abort_unless($order->buyer_id === auth()->id() && $order->status === 'pending', 403);

        DB::transaction(function () use ($order) {
            $order->restock();
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
