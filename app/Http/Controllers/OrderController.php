<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Tampilkan form pemesanan tiket.
     */
    public function create(string $slug): View|RedirectResponse
    {
        $destination = Destination::where('slug', $slug)
            ->where('status', 'active')
            ->with(['category', 'activeTickets'])
            ->firstOrFail();

        // Pastikan ada tiket aktif yang bisa dipesan
        if ($destination->activeTickets->isEmpty()) {
            return redirect()->route('destinations.show', $slug)
                ->with('info', 'Belum ada tiket yang tersedia untuk destinasi ini.');
        }

        return view('orders.create', compact('destination'));
    }

    /**
     * Simpan pesanan ke database.
     */
    public function store(Request $request, string $slug): RedirectResponse
    {
        $destination = Destination::where('slug', $slug)
            ->where('status', 'active')
            ->with('activeTickets')
            ->firstOrFail();

        // Validasi input dasar
        $validated = $request->validate([
            'customer_name'  => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'visit_date'     => ['required', 'date', 'after:today'],
            'qty'            => ['required', 'array'],
            'qty.*'          => ['integer', 'min:0'],
        ], [
            'customer_name.required'  => 'Nama pemesan harus diisi.',
            'customer_phone.required' => 'Nomor telepon harus diisi.',
            'visit_date.required'     => 'Tanggal kunjungan harus dipilih.',
            'visit_date.after'        => 'Tanggal kunjungan harus setelah hari ini.',
        ]);

        // Ambil tiket yang ada dalam pesanan (qty > 0)
        $ticketIds = array_keys(array_filter($validated['qty'], fn($q) => (int)$q > 0));

        if (empty($ticketIds)) {
            throw ValidationException::withMessages([
                'qty' => 'Pilih minimal satu tiket dengan jumlah lebih dari 0.',
            ]);
        }

        // Load tiket-tiket yang dipesan dari DB (harga dari DB, bukan input)
        $tickets = $destination->activeTickets->whereIn('id', $ticketIds)->keyBy('id');

        // Validasi kuota
        foreach ($ticketIds as $ticketId) {
            if (!$tickets->has($ticketId)) {
                throw ValidationException::withMessages([
                    'qty' => 'Tiket tidak valid atau tidak aktif.',
                ]);
            }

            $qty    = (int)$validated['qty'][$ticketId];
            $ticket = $tickets->get($ticketId);

            if ($qty > $ticket->quota) {
                throw ValidationException::withMessages([
                    'qty' => "Kuota tiket \"{$ticket->ticket_type}\" tidak mencukupi. Tersisa: {$ticket->quota}.",
                ]);
            }
        }

        // Simpan pesanan dalam DB transaction
        $order = DB::transaction(function () use ($destination, $validated, $tickets, $ticketIds) {
            $totalPrice = 0;

            // Buat order dahulu dengan total_price = 0 (akan diupdate)
            $order = Order::create([
                'user_id'        => Auth::id(),
                'destination_id' => $destination->id,
                'order_code'     => Order::generateOrderCode(),
                'customer_name'  => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'visit_date'     => $validated['visit_date'],
                'total_price'    => 0,
                'status'         => 'pending',
            ]);

            // Buat detail pesanan & kurangi kuota
            foreach ($ticketIds as $ticketId) {
                $ticket  = $tickets->get($ticketId);
                $qty     = (int)$validated['qty'][$ticketId];
                $price   = (float)$ticket->price;
                $subtotal = $price * $qty;

                OrderDetail::create([
                    'order_id'  => $order->id,
                    'ticket_id' => $ticket->id,
                    'quantity'  => $qty,
                    'price'     => $price,
                    'subtotal'  => $subtotal,
                ]);

                // Kurangi kuota
                $ticket->decrement('quota', $qty);

                $totalPrice += $subtotal;
            }

            // Update total_price setelah semua detail tersimpan
            $order->update(['total_price' => $totalPrice]);

            return $order;
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Tampilkan detail pesanan milik pembeli yang login.
     */
    public function show(Order $order): View|RedirectResponse
    {
        // Pastikan hanya pemilik pesanan yang bisa melihat
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order->load(['destination', 'orderDetails.ticket', 'orderDetails.eTickets', 'payment']);

        return view('orders.show', compact('order'));
    }

    /**
     * Daftar semua pesanan milik user yang login.
     */
    public function index(Request $request): View
    {
        $query = Order::where('user_id', Auth::id())
            ->with(['destination', 'orderDetails', 'payment'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }
}
