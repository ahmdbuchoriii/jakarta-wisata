<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ETicketController extends Controller
{
    /**
     * Tampilkan e-tiket untuk pesanan yang sudah lunas.
     */
    public function show(Order $order): View|RedirectResponse
    {
        // 1. Pastikan pesanan milik pembeli yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke e-tiket ini.');
        }

        // 2. Hanya pesanan berstatus paid yang memiliki e-tiket aktif
        if ($order->status !== 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'E-tiket hanya tersedia setelah pembayaran Anda diverifikasi dan disetujui oleh admin.');
        }

        $order->load([
            'destination.category',
            'orderDetails.ticket',
            'orderDetails.eTickets',
            'payment.verifier',
        ]);

        // Pastikan e-tiket benar-benar ada
        $hasETickets = $order->orderDetails->flatMap->eTickets->isNotEmpty();
        if (!$hasETickets) {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'E-tiket sedang diproses. Silakan coba beberapa saat lagi.');
        }

        return view('eticket.show', compact('order'));
    }
}
