<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman checkout untuk pesanan yang sudah disetujui admin.
     */
    public function show(Order $order): View|RedirectResponse
    {
        // 1. Pastikan pesanan milik pembeli yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        // 2. Cegah checkout ganda jika sudah checked_out atau paid
        if ($order->status === 'checked_out') {
            return redirect()->route('checkout.success', $order->id)
                ->with('info', 'Pesanan ini sudah berhasil di-checkout sebelumnya.');
        }

        if ($order->status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Pesanan ini sudah berstatus Lunas.');
        }

        // 3. Pastikan pesanan tidak dalam status ditolak
        if ($order->status === 'rejected') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan ini telah ditolak oleh administrator dan tidak dapat dilanjutkan ke tahap checkout.');
        }

        // 4. Pastikan pesanan sudah disetujui admin (bukan pending)
        if ($order->status === 'pending') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan Anda belum disetujui oleh Administrator. Silakan tunggu konfirmasi persetujuan admin sebelum melakukan checkout.');
        }

        // 5. Pastikan status adalah 'approved'
        if ($order->status !== 'approved') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Status pesanan tidak memenuhi syarat untuk checkout.');
        }

        $order->load(['destination.category', 'orderDetails.ticket']);

        return view('checkout.show', compact('order'));
    }

    /**
     * Proses konfirmasi checkout dari pembeli.
     */
    public function process(Request $request, Order $order): RedirectResponse
    {
        // 1. Pastikan pesanan milik pembeli yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        // 2. Cegah checkout ganda jika pesanan sudah checked_out atau paid
        if ($order->status === 'checked_out') {
            return redirect()->route('checkout.success', $order->id)
                ->with('info', 'Pesanan ini sudah berhasil di-checkout sebelumnya.');
        }

        if ($order->status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Pesanan ini sudah berstatus Lunas.');
        }

        // 3. Pastikan pesanan yang ditolak tidak bisa checkout
        if ($order->status === 'rejected') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan telah ditolak dan tidak dapat di-checkout.');
        }

        // 4. Pastikan pesanan yang belum disetujui tidak bisa checkout
        if ($order->status !== 'approved') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan belum disetujui oleh admin atau status tidak valid untuk checkout.');
        }

        // 5. Validasi integritas harga: Total harga dihitung langsung dari data pesanan di database
        $recalculatedTotal = 0;
        foreach ($order->orderDetails as $detail) {
            $recalculatedTotal += ((float)$detail->price * (int)$detail->quantity);
        }

        if (abs($recalculatedTotal - (float)$order->total_price) > 0.01) {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Terjadi ketidaksesuaian data total harga. Silakan hubungi admin.');
        }

        // 6. Simpan status checkout ke database dalam transaksi aman
        DB::transaction(function () use ($order) {
            $order->update([
                'status'         => 'checked_out',
                'checked_out_at' => now(),
            ]);
        });

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Checkout berhasil dikonfirmasi! Pesanan Anda siap untuk tahap pembayaran.');
    }

    /**
     * Halaman bukti/konfirmasi checkout berhasil.
     */
    public function success(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        // Pastikan pesanan memang sudah di-checkout atau paid
        if (!in_array($order->status, ['checked_out', 'paid'])) {
            return redirect()->route('orders.show', $order->id);
        }

        $order->load(['destination.category', 'orderDetails.ticket']);

        return view('checkout.success', compact('order'));
    }

    /**
     * Halaman informasi bahwa pembayaran akan diproses pada Phase 10.
     */
    public function paymentInfo(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        if (!in_array($order->status, ['checked_out', 'paid'])) {
            return redirect()->route('orders.show', $order->id);
        }

        $order->load(['destination.category', 'orderDetails.ticket']);

        return view('checkout.payment_info', compact('order'));
    }
}
