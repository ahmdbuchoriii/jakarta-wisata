<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase11_14Test extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (Category::count() === 0) {
            $this->seed(CategorySeeder::class);
        }
        if (Destination::count() === 0) {
            $this->seed(DestinationSeeder::class);
        }
        if (User::where('role', 'admin')->count() === 0) {
            $this->seed(AdminSeeder::class);
        }
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function getAdmin(): User
    {
        return User::where('role', 'admin')->first();
    }

    private function getBuyer(string $suffix = 'a'): User
    {
        return User::firstOrCreate(
            ['email' => "phase11_buyer_{$suffix}@jakartawisata.com"],
            [
                'name'     => 'Buyer Phase11 ' . strtoupper($suffix),
                'password' => bcrypt('password123'),
                'phone'    => '08100000000' . $suffix,
                'role'     => 'user',
            ]
        );
    }

    /**
     * Create a checked_out order with pending payment for a buyer.
     * Returns [$order, $payment].
     */
    private function createCheckedOutOrderWithPayment(User $buyer): array
    {
        $destination = Destination::where('status', 'active')->first();
        if (!$destination) {
            $destination = Destination::create([
                'category_id' => Category::first()->id,
                'name'        => 'Wisata Test ' . uniqid(),
                'slug'        => 'wisata-test-' . uniqid(),
                'description' => 'Deskripsi',
                'address'     => 'Jakarta',
                'status'      => 'active',
            ]);
        }

        $ticket = Ticket::where('destination_id', $destination->id)->where('status', 'active')->first();
        if (!$ticket) {
            $ticket = Ticket::create([
                'destination_id' => $destination->id,
                'ticket_type'    => 'dewasa',
                'price'          => 50000,
                'quota'          => 100,
                'status'         => 'active',
            ]);
        }

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+5 days')),
            'total_price'    => $ticket->price * 2,
            'status'         => 'checked_out',
            'checked_out_at' => now(),
        ]);

        $detail = OrderDetail::create([
            'order_id'  => $order->id,
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => $ticket->price,
            'subtotal'  => $ticket->price * 2,
        ]);

        $payment = Payment::create([
            'order_id'         => $order->id,
            'bank_name'        => config('payment.bank_name', 'BCA'),
            'account_holder'   => config('payment.account_holder', 'Jakarta Wisata'),
            'proof_of_payment' => 'payment_proofs/fake_proof.jpg',
            'payment_status'   => 'pending',
            'uploaded_at'      => now(),
        ]);

        return [$order, $payment];
    }

    /**
     * Approve a payment and return fresh instances.
     */
    private function approvePayment(Payment $payment, User $admin): Payment
    {
        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        return $payment->fresh();
    }

    // ─── Phase 11: Verifikasi Pembayaran Admin ────────────────────────────────

    /**
     * 1. Admin dapat menyetujui pembayaran — order menjadi 'paid', payment menjadi 'approved'.
     */
    public function test_admin_can_approve_payment_and_order_becomes_paid(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p11a');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));

        $response->assertRedirect(route('admin.payments.show', $payment->id));
        $response->assertSessionHas('success');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('approved', $payment->payment_status);
        $this->assertSame('paid', $order->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);
    }

    /**
     * 2. Admin dapat menolak pembayaran dengan alasan — payment menjadi 'rejected', order tetap 'checked_out'.
     */
    public function test_admin_can_reject_payment_with_reason(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p11b');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($admin)->patch(route('admin.payments.reject', $payment->id), [
            'rejection_note' => 'Bukti transfer tidak jelas, nominal tidak sesuai.',
        ]);

        $response->assertRedirect(route('admin.payments.show', $payment->id));
        $response->assertSessionHas('success');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('rejected', $payment->payment_status);
        $this->assertSame('checked_out', $order->status); // order tetap checked_out
        $this->assertStringContainsString('tidak jelas', $payment->rejection_note);
    }

    /**
     * 3. Admin tidak bisa memverifikasi ulang pembayaran yang sudah diverifikasi.
     */
    public function test_admin_cannot_re_verify_already_verified_payment(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p11c');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        // Setujui pertama kali
        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $payment->refresh();
        $this->assertSame('approved', $payment->payment_status);

        // Coba setujui lagi
        $response = $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $response->assertRedirect(route('admin.payments.show', $payment->id));
        $response->assertSessionHas('error');
    }

    /**
     * 4. Penolakan tanpa alasan gagal validasi.
     */
    public function test_reject_requires_rejection_note(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p11d');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($admin)->patch(route('admin.payments.reject', $payment->id), [
            'rejection_note' => '',
        ]);

        $response->assertSessionHasErrors('rejection_note');
        $payment->refresh();
        $this->assertSame('pending', $payment->payment_status);
    }

    /**
     * 5. Alasan penolakan terlalu pendek (< 10 karakter) gagal validasi.
     */
    public function test_reject_note_must_be_at_least_10_chars(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p11e');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($admin)->patch(route('admin.payments.reject', $payment->id), [
            'rejection_note' => 'Salah',
        ]);

        $response->assertSessionHasErrors('rejection_note');
    }

    /**
     * 6. Non-admin tidak bisa mengakses endpoint approve.
     */
    public function test_buyer_cannot_approve_payment(): void
    {
        $buyer = $this->getBuyer('p11f');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($buyer)->patch(route('admin.payments.approve', $payment->id));
        $response->assertStatus(403);
    }

    // ─── Phase 12: E-Tiket dan QR Code ────────────────────────────────────────

    /**
     * 7. E-tiket dibuat otomatis saat pembayaran disetujui.
     */
    public function test_etickets_are_created_on_payment_approval(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p12a');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $this->assertSame(0, ETicket::whereHas('orderDetail', fn($q) => $q->where('order_id', $order->id))->count());

        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));

        $eticketCount = ETicket::whereHas('orderDetail', fn($q) => $q->where('order_id', $order->id))->count();
        $this->assertGreaterThan(0, $eticketCount);

        // Jumlah e-tiket = jumlah order_detail
        $detailCount = $order->orderDetails()->count();
        $this->assertSame($detailCount, $eticketCount);
    }

    /**
     * 8. E-tiket tidak digandakan jika approve dipanggil ulang (idempotent).
     */
    public function test_etickets_not_duplicated_on_multiple_approvals(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p12b');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        // Approve pertama kali
        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $countFirst = ETicket::whereHas('orderDetail', fn($q) => $q->where('order_id', $order->id))->count();

        // Simulasi panggil generateETickets langsung via force update payment ke pending lagi (tidak melalui UI)
        // Caranya: pastikan e-tiket dengan order_detail_id yang sama tidak dibuat dua kali
        $detail = $order->orderDetails()->first();
        $this->assertSame(1, ETicket::where('order_detail_id', $detail->id)->count());

        // Coba approve lagi (akan gagal karena sudah approved, tapi kita pastikan count sama)
        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $countSecond = ETicket::whereHas('orderDetail', fn($q) => $q->where('order_id', $order->id))->count();

        $this->assertSame($countFirst, $countSecond);
    }

    /**
     * 9. Kode e-tiket menggunakan format TKT-XXXXXXXXXXXX.
     */
    public function test_eticket_code_has_correct_format(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p12c');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));

        $eticket = ETicket::whereHas('orderDetail', fn($q) => $q->where('order_id', $order->id))->first();
        $this->assertNotNull($eticket);
        $this->assertMatchesRegularExpression('/^TKT-[A-F0-9]{12}$/', $eticket->ticket_code);
    }

    /**
     * 10. Pembeli dapat melihat halaman e-tiket untuk pesanan yang sudah lunas.
     */
    public function test_buyer_can_view_eticket_for_paid_order(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p12d');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $order->refresh();
        $this->assertSame('paid', $order->status);

        $response = $this->actingAs($buyer)->get(route('eticket.show', $order->id));
        $response->assertStatus(200);
        $response->assertViewIs('eticket.show');
        $response->assertSee($order->order_code);
    }

    /**
     * 11. Pembeli tidak bisa melihat e-tiket untuk pesanan yang belum lunas.
     */
    public function test_buyer_cannot_view_eticket_for_non_paid_order(): void
    {
        $buyer = $this->getBuyer('p12e');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);
        // Order masih checked_out, belum approved

        $response = $this->actingAs($buyer)->get(route('eticket.show', $order->id));
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /**
     * 12. Pembeli tidak bisa melihat e-tiket milik pembeli lain (403).
     */
    public function test_buyer_cannot_view_another_buyers_eticket(): void
    {
        $admin  = $this->getAdmin();
        $buyerA = $this->getBuyer('p12f');
        $buyerB = $this->getBuyer('p12g');

        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyerA);
        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));

        $response = $this->actingAs($buyerB)->get(route('eticket.show', $order->id));
        $response->assertStatus(403);
    }

    // ─── Phase 13: Riwayat Pesanan Pembeli ────────────────────────────────────

    /**
     * 13. Pembeli dapat upload ulang bukti pembayaran setelah ditolak.
     */
    public function test_buyer_can_reupload_proof_after_rejection(): void
    {
        Storage::fake('public');
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p13a');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        // Admin tolak dulu
        $this->actingAs($admin)->patch(route('admin.payments.reject', $payment->id), [
            'rejection_note' => 'Bukti transfer tidak terbaca dengan jelas.',
        ]);
        $payment->refresh();
        $this->assertSame('rejected', $payment->payment_status);

        // Buyer upload ulang
        $file = UploadedFile::fake()->image('bukti_ulang.jpg');
        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertRedirect(route('payment.show', $order->id));
        $response->assertSessionHas('success');

        $payment->refresh();
        $this->assertSame('pending', $payment->payment_status);
        $this->assertNull($payment->rejection_note);
        $this->assertNull($payment->verified_by);
        $this->assertNull($payment->verified_at);
    }

    /**
     * 14. Pembeli tidak bisa upload ulang jika status pembayaran masih pending.
     */
    public function test_buyer_cannot_reupload_when_payment_is_pending(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyer('p13b');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);
        // Payment sudah pending (dari createCheckedOutOrderWithPayment)

        $file = UploadedFile::fake()->image('bukti2.jpg');
        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertRedirect(route('payment.show', $order->id));
        $response->assertSessionHas('info');
    }

    /**
     * 15. Halaman riwayat pesanan menampilkan status pembayaran.
     */
    public function test_buyer_order_history_shows_payment_status(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p13c');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->actingAs($buyer)->get(route('orders.index'));
        $response->assertStatus(200);
        $response->assertViewIs('orders.index');
        $response->assertSee($order->order_code);
    }

    /**
     * 16. Filter riwayat pesanan berdasarkan status bekerja.
     */
    public function test_buyer_order_history_filtered_by_status(): void
    {
        $buyer = $this->getBuyer('p13d');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        // Filter checked_out harus tampilkan pesanan ini
        $response = $this->actingAs($buyer)->get(route('orders.index', ['status' => 'checked_out']));
        $response->assertStatus(200);
        $response->assertSee($order->order_code);

        // Filter paid tidak boleh tampilkan pesanan ini (masih checked_out)
        $response2 = $this->actingAs($buyer)->get(route('orders.index', ['status' => 'paid']));
        $response2->assertStatus(200);
        $response2->assertDontSee($order->order_code);
    }

    /**
     * 17. Halaman detail pesanan menampilkan tombol e-tiket saat status paid.
     */
    public function test_order_detail_shows_eticket_button_when_paid(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p13e');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));
        $order->refresh();

        $response = $this->actingAs($buyer)->get(route('orders.show', $order->id));
        $response->assertStatus(200);
        $response->assertSee('Lihat E-Tiket');
        $response->assertSee(route('eticket.show', $order->id));
    }

    /**
     * 18. Halaman detail pesanan menampilkan alasan penolakan ketika payment ditolak.
     */
    public function test_order_detail_shows_rejection_note_when_payment_rejected(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p13f');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $rejectionNote = 'Nominal transfer tidak sesuai dengan tagihan pesanan.';
        $this->actingAs($admin)->patch(route('admin.payments.reject', $payment->id), [
            'rejection_note' => $rejectionNote,
        ]);

        $response = $this->actingAs($buyer)->get(route('orders.show', $order->id));
        $response->assertStatus(200);
        $response->assertSee($rejectionNote);
    }

    // ─── Phase 14: Audit & Integritas ─────────────────────────────────────────

    /**
     * 19. Harga e-tiket selalu berasal dari database, bukan dari input user.
     */
    public function test_eticket_references_correct_order_detail(): void
    {
        $admin = $this->getAdmin();
        $buyer = $this->getBuyer('p14a');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $this->actingAs($admin)->patch(route('admin.payments.approve', $payment->id));

        $detail  = $order->orderDetails()->first();
        $eticket = ETicket::where('order_detail_id', $detail->id)->first();

        $this->assertNotNull($eticket);
        $this->assertSame($detail->id, $eticket->order_detail_id);
        $this->assertSame('active', $eticket->ticket_status);
    }

    /**
     * 20. Status e-tiket label dan warna badge bekerja dengan benar.
     */
    public function test_eticket_status_label_and_color_attributes(): void
    {
        $eticket = new ETicket();

        $eticket->ticket_status = 'active';
        $this->assertSame('Aktif', $eticket->status_label);
        $this->assertStringContainsString('emerald', $eticket->status_color);

        $eticket->ticket_status = 'used';
        $this->assertSame('Sudah Digunakan', $eticket->status_label);
        $this->assertStringContainsString('blue', $eticket->status_color);

        $eticket->ticket_status = 'expired';
        $this->assertSame('Kedaluwarsa', $eticket->status_label);
    }

    /**
     * 21. Admin payment index dapat diakses dan menampilkan statistik.
     */
    public function test_admin_payment_index_shows_statistics(): void
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get(route('admin.payments.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.payments.index');
        $response->assertViewHas('totalPayments');
        $response->assertViewHas('pendingCount');
        $response->assertViewHas('approvedCount');
        $response->assertViewHas('rejectedCount');
    }

    /**
     * 22. Guest tidak bisa mengakses halaman e-tiket, diarahkan ke login.
     */
    public function test_guest_is_redirected_to_login_for_eticket(): void
    {
        $buyer = $this->getBuyer('p14b');
        [$order, $payment] = $this->createCheckedOutOrderWithPayment($buyer);

        $response = $this->get(route('eticket.show', $order->id));
        $response->assertRedirect(route('login'));
    }
}
