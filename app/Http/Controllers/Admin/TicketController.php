<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Tampilkan daftar tiket dengan filter destinasi, jenis, dan status.
     */
    public function index(Request $request): View
    {
        $destinationId = $request->input('destination_id');
        $ticketType = $request->input('ticket_type');
        $status = $request->input('status');

        $query = Ticket::with('destination');

        if (!empty($destinationId)) {
            $query->where('destination_id', $destinationId);
        }

        if (!empty($ticketType)) {
            $query->where('ticket_type', $ticketType);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();
        $destinations = Destination::orderBy('name')->get();

        return view('admin.tickets.index', compact(
            'tickets',
            'destinations',
            'destinationId',
            'ticketType',
            'status'
        ));
    }

    /**
     * Tampilkan form pembuatan tiket baru.
     */
    public function create(Request $request): View
    {
        $destinations = Destination::orderBy('name')->get();
        $preselectedDestinationId = $request->query('destination_id');

        return view('admin.tickets.create', compact('destinations', 'preselectedDestinationId'));
    }

    /**
     * Simpan tiket baru ke database dengan validasi duplikasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'ticket_type'    => ['required', 'in:dewasa,anak'],
            'price'          => ['required', 'numeric', 'min:0'],
            'quota'          => ['required', 'integer', 'min:0'],
            'status'         => ['required', 'in:active,inactive'],
        ], [
            'destination_id.required' => 'Tempat wisata wajib dipilih.',
            'destination_id.exists'   => 'Tempat wisata tidak valid.',
            'ticket_type.required'    => 'Jenis tiket wajib dipilih.',
            'ticket_type.in'          => 'Jenis tiket harus dewasa atau anak.',
            'price.required'          => 'Harga tiket wajib diisi.',
            'price.numeric'           => 'Harga tiket harus berupa angka.',
            'price.min'               => 'Harga tiket minimal Rp 0.',
            'quota.required'          => 'Kuota tiket wajib diisi.',
            'quota.integer'           => 'Kuota tiket harus berupa bilangan bulat.',
            'quota.min'               => 'Kuota tiket minimal 0.',
            'status.required'         => 'Status tiket wajib ditentukan.',
        ]);

        // Cegah duplikasi jenis tiket pada destinasi yang sama
        $exists = Ticket::where('destination_id', $request->destination_id)
            ->where('ticket_type', $request->ticket_type)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'ticket_type' => 'Tempat wisata ini sudah memiliki jenis tiket ' . ucfirst($request->ticket_type) . '. Silakan edit tiket yang sudah ada.'
            ]);
        }

        $ticket = Ticket::create([
            'destination_id' => $request->destination_id,
            'ticket_type'    => $request->ticket_type,
            'price'          => $request->price,
            'quota'          => $request->quota,
            'status'         => $request->status,
        ]);

        return redirect()->route('admin.tickets.index')
            ->with('success', "Tiket " . ucfirst($ticket->ticket_type) . " untuk " . ($ticket->destination?->name ?? 'destinasi') . " berhasil ditambahkan.");
    }

    /**
     * Tampilkan form untuk mengedit tiket.
     */
    public function edit(Ticket $ticket): View
    {
        $destinations = Destination::orderBy('name')->get();
        return view('admin.tickets.edit', compact('ticket', 'destinations'));
    }

    /**
     * Perbarui data tiket di database.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'ticket_type'    => ['required', 'in:dewasa,anak'],
            'price'          => ['required', 'numeric', 'min:0'],
            'quota'          => ['required', 'integer', 'min:0'],
            'status'         => ['required', 'in:active,inactive'],
        ], [
            'destination_id.required' => 'Tempat wisata wajib dipilih.',
            'destination_id.exists'   => 'Tempat wisata tidak valid.',
            'ticket_type.required'    => 'Jenis tiket wajib dipilih.',
            'ticket_type.in'          => 'Jenis tiket harus dewasa atau anak.',
            'price.required'          => 'Harga tiket wajib diisi.',
            'price.numeric'           => 'Harga tiket harus berupa angka.',
            'price.min'               => 'Harga tiket minimal Rp 0.',
            'quota.required'          => 'Kuota tiket wajib diisi.',
            'quota.integer'           => 'Kuota tiket harus berupa bilangan bulat.',
            'quota.min'               => 'Kuota tiket minimal 0.',
            'status.required'         => 'Status tiket wajib ditentukan.',
        ]);

        // Cek duplikasi dengan tiket lain pada destinasi yang sama
        $duplicate = Ticket::where('destination_id', $request->destination_id)
            ->where('ticket_type', $request->ticket_type)
            ->where('id', '!=', $ticket->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'ticket_type' => 'Tempat wisata ini sudah memiliki jenis tiket ' . ucfirst($request->ticket_type) . '.'
            ]);
        }

        $ticket->destination_id = $request->destination_id;
        $ticket->ticket_type    = $request->ticket_type;
        $ticket->price          = $request->price;
        $ticket->quota          = $request->quota;
        $ticket->status         = $request->status;
        $ticket->save();

        return redirect()->route('admin.tickets.index')
            ->with('success', "Tiket " . ucfirst($ticket->ticket_type) . " berhasil diperbarui.");
    }

    /**
     * Hapus tiket dari database jika belum memiliki transaksi.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        if ($ticket->orderDetails()->count() > 0) {
            return redirect()->route('admin.tickets.index')
                ->with('error', "Tiket ini tidak dapat dihapus karena sudah memiliki riwayat transaksi pemesanan.");
        }

        $type = ucfirst($ticket->ticket_type);
        $destName = $ticket->destination?->name ?? 'Destinasi';
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', "Tiket {$type} untuk {$destName} berhasil dihapus.");
    }
}
