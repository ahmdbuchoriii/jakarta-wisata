<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Admin dengan data statistik dan destinasi terbaru.
     */
    public function index(): View
    {
        // 1. Total kategori wisata
        $totalCategories = Category::count();

        // 2. Total tempat wisata
        $totalDestinations = Destination::count();

        // 3. Total jenis tiket
        $totalTickets = Ticket::count();

        // 4. Total tempat wisata aktif
        $totalActiveDestinations = Destination::where('status', 'active')->count();

        // 5. Total pesanan
        $totalOrders = Order::count();

        // 6. Pembayaran
        $totalPayments   = Payment::count();
        $pendingPayments = Payment::where('payment_status', 'pending')->count();

        // Data wisata terbaru yang ditambahkan (5 data terakhir)
        $recentDestinations = Destination::with(['category', 'tickets'])
            ->latest()
            ->take(5)
            ->get();

        // Format tanggal hari ini dalam Bahasa Indonesia
        $hari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $now = now();
        $currentDate = ($hari[$now->format('l')] ?? $now->format('l')) . ', ' .
                       $now->format('j') . ' ' .
                       ($bulan[(int)$now->format('n')] ?? $now->format('F')) . ' ' .
                       $now->format('Y');

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalDestinations',
            'totalTickets',
            'totalActiveDestinations',
            'totalOrders',
            'totalPayments',
            'pendingPayments',
            'recentDestinations',
            'currentDate'
        ));
    }
}
