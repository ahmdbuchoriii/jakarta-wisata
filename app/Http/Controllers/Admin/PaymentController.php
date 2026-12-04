<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Daftar semua pembayaran yang masuk.
     */
    public function index(Request $request): View
    {
        $query = Payment::with(['order.user', 'order.destination'])
            ->latest('uploaded_at');

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $payments = $query->paginate(15)->withQueryString();

        $totalPayments = Payment::count();
        $pendingCount  = Payment::where('payment_status', 'pending')->count();
        $approvedCount = Payment::where('payment_status', 'approved')->count();
        $rejectedCount = Payment::where('payment_status', 'rejected')->count();

        return view('admin.payments.index', compact(
            'payments', 'totalPayments', 'pendingCount', 'approvedCount', 'rejectedCount'
        ));
    }

    /**
     * Detail satu pembayaran beserta pratinjau bukti.
     */
    public function show(Payment $payment): View
    {
        $payment->load([
            'order.user',
            'order.destination',
            'order.orderDetails.ticket',
            'order.orderDetails.eTickets',
            'verifier',
        ]);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Setujui pembayaran dan ubah status pesanan menjadi paid.
     */
    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->payment_status !== 'pending') {
            return redirect()->route('admin.payments.show', $payment->id)
                ->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya dan tidak dapat diproses ulang.');
        }

        if (!$payment->proof_of_payment) {
            return redirect()->route('admin.payments.show', $payment->id)
                ->with('error', 'Tidak dapat menyetujui pembayaran yang belum memiliki bukti transfer.');
        }

        DB::transaction(function () use ($payment) {
            // 1. Perbarui status pembayaran
            $payment->update([
                'payment_status' => 'approved',
                'verified_by'    => Auth::id(),
                'verified_at'    => now(),
                'rejection_note' => null,
            ]);

            // 2. Perbarui status pesanan menjadi paid
            $payment->order->update(['status' => 'paid']);

            // 3. Buat e-tiket secara otomatis
            $this->generateETickets($payment->order);
        });

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Pembayaran berhasil disetujui. E-tiket telah dibuat secara otomatis untuk pembeli.');
    }

    /**
     * Tolak pembayaran dan berikan alasan penolakan.
     */
    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'rejection_note' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'rejection_note.required' => 'Alasan penolakan wajib diisi.',
            'rejection_note.min'      => 'Alasan penolakan minimal 10 karakter.',
            'rejection_note.max'      => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        if ($payment->payment_status !== 'pending') {
            return redirect()->route('admin.payments.show', $payment->id)
                ->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya dan tidak dapat diproses ulang.');
        }

        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'payment_status' => 'rejected',
                'rejection_note' => $request->rejection_note,
                'verified_by'    => Auth::id(),
                'verified_at'    => now(),
            ]);
            // Status pesanan tetap checked_out agar pembeli dapat upload ulang
        });

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Pembayaran telah ditolak. Pembeli akan menerima notifikasi alasan penolakan.');
    }

    /**
     * Generate e-tiket untuk setiap detail pesanan (idempotent).
     */
    private function generateETickets(Order $order): void
    {
        $order->loadMissing('orderDetails');

        foreach ($order->orderDetails as $detail) {
            // Hindari duplikasi — skip jika e-tiket sudah ada untuk order_detail ini
            if (ETicket::where('order_detail_id', $detail->id)->exists()) {
                continue;
            }

            // Buat kode tiket yang unik dan tidak mudah ditebak
            $rawCode  = $detail->id . '|' . $order->order_code . '|' . config('app.key');
            $hashPart = strtoupper(substr(hash('sha256', $rawCode), 0, 12));
            $ticketCode = 'TKT-' . $hashPart;

            ETicket::create([
                'order_detail_id' => $detail->id,
                'ticket_code'     => $ticketCode,
                'ticket_status'   => 'active',
            ]);
        }
    }
}
