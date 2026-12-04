<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman pembayaran transfer bank untuk pesanan yang sudah di-checkout.
     */
    public function show(Order $order): View|RedirectResponse
    {
        // 1. Pastikan pesanan milik pembeli yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // 2. Hanya pesanan berstatus checked_out atau paid yang boleh masuk
        if ($order->status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Pesanan ini sudah berstatus Lunas. Pembayaran selesai.');
        }

        if ($order->status !== 'checked_out') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan harus sudah melewati tahap checkout sebelum melakukan pembayaran.');
        }

        // 3. Cek apakah bukti sudah pernah diunggah
        $payment = $order->payment;
        // already uploaded = has proof AND status is pending or approved (not rejected)
        $alreadyUploaded = $payment && $payment->hasProof() && $payment->payment_status !== 'rejected';

        $order->load(['destination.category', 'orderDetails.ticket']);

        return view('payment.show', [
            'order'          => $order,
            'payment'        => $payment,
            'alreadyUploaded'=> $alreadyUploaded,
            'bankName'       => config('payment.bank_name'),
            'bankAccount'    => config('payment.account_number'),
            'bankHolder'     => config('payment.account_holder'),
        ]);
    }

    /**
     * Proses upload bukti pembayaran dari pembeli.
     */
    public function upload(Request $request, Order $order): RedirectResponse
    {
        // 1. Pastikan pesanan milik pembeli yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // 2. Status harus checked_out
        if ($order->status !== 'checked_out') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pesanan tidak memenuhi syarat untuk pembayaran.');
        }

        // 3. Cegah duplikasi upload (allow re-upload jika rejected)
        $payment = $order->payment;
        if ($payment && $payment->hasProof() && in_array($payment->payment_status, ['pending', 'approved'])) {
            return redirect()->route('payment.show', $order->id)
                ->with('info', 'Bukti pembayaran Anda sudah pernah diunggah sebelumnya dan sedang dalam proses verifikasi admin.');
        }

        // 4. Validasi file bukti pembayaran
        $request->validate([
            'proof' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.image'    => 'File harus berupa gambar.',
            'proof.mimes'    => 'Format yang diizinkan: JPG, JPEG, PNG, atau WEBP.',
            'proof.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        // 5. Simpan file dengan nama unik
        $ext      = $request->file('proof')->getClientOriginalExtension();
        $filename = 'payment_' . $order->id . '_' . uniqid() . '.' . $ext;
        $path     = $request->file('proof')->storeAs('payment_proofs', $filename, 'public');

        // 6. Simpan / perbarui record pembayaran (amount dari DB, bukan dari input)
        //    Jika rejected, reset ke pending dengan bukti baru
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'bank_name'        => config('payment.bank_name'),
                'account_holder'   => config('payment.account_holder'),
                'proof_of_payment' => $path,
                'payment_status'   => 'pending',
                'rejection_note'   => null,
                'uploaded_at'      => now(),
                'verified_by'      => null,
                'verified_at'      => null,
            ]
        );

        return redirect()->route('payment.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Silakan tunggu verifikasi dari admin.');
    }
}
