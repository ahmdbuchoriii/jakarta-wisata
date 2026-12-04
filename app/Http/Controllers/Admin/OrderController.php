<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar semua pesanan (admin).
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'destination', 'orderDetails'])
            ->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by search (order_code or customer_name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $totalOrders    = Order::count();
        $pendingOrders  = Order::where('status', 'pending')->count();
        $approvedOrders = Order::where('status', 'approved')->count();
        $paidOrders     = Order::where('status', 'paid')->count();

        return view('admin.orders.index', compact('orders', 'totalOrders', 'pendingOrders', 'approvedOrders', 'paidOrders'));
    }

    /**
     * Detail pesanan tertentu (admin).
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'destination.category', 'orderDetails.ticket']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status pesanan (admin).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,approved,checked_out,paid,rejected'],
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui menjadi ' . $order->status_label . '.');
    }

    /**
     * Setujui pesanan (shortcut admin).
     */
    public function approve(Order $order): RedirectResponse
    {
        $order->update(['status' => 'approved']);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Pesanan ' . $order->order_code . ' berhasil disetujui. Pembeli sekarang dapat melakukan checkout.');
    }

    /**
     * Tolak pesanan (shortcut admin).
     */
    public function reject(Order $order): RedirectResponse
    {
        $order->update(['status' => 'rejected']);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Pesanan ' . $order->order_code . ' telah ditolak.');
    }
}
