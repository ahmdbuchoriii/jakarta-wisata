<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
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

class PaymentTest extends TestCase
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

    private function getBuyerUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'buyer_payment_test@jakartawisata.com'],
            [
                'name'     => 'Ahmad Pembeli Bayar',
                'password' => bcrypt('password123'),
                'phone'    => '081234567890',
                'role'     => 'user',
            ]
        );
    }

    private function getOtherBuyerUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'other_payment_test@jakartawisata.com'],
            [
                'name'     => 'Siti Pembeli Lain',
                'password' => bcrypt('password123'),
                'phone'    => '089876543210',
                'role'     => 'user',
            ]
        );
    }

    private function getAdminUser(): User
    {
        return User::where('role', 'admin')->first();
    }

    private function createOrderForBuyer(User $buyer, string $status = 'checked_out'): Order
    {
        $destination = Destination::where('status', 'active')->first();
        if (!$destination) {
            $category = Category::first();
            $destination = Destination::create([
                'category_id' => $category->id,
                'name'        => 'Wisata Bayar ' . uniqid(),
                'slug'        => 'wisata-bayar-' . uniqid(),
                'description' => 'Deskripsi',
                'address'     => 'Jakarta',
                'status'      => 'active',
            ]);
        }

        $ticket = Ticket::where('destination_id', $destination->id)->first();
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
            'visit_date'     => date('Y-m-d', strtotime('+3 days')),
            'total_price'    => $ticket->price * 2,
            'status'         => $status,
            'checked_out_at' => $status === 'checked_out' ? now() : null,
        ]);

        OrderDetail::create([
            'order_id'  => $order->id,
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => $ticket->price,
            'subtotal'  => $ticket->price * 2,
        ]);

        return $order;
    }

    /**
     * 1. Tamu (guest) diarahkan ke login saat mengakses halaman pembayaran.
     */
    public function test_guest_is_redirected_to_login_for_payment_page(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $response = $this->get(route('payment.show', $order->id));
        $response->assertRedirect(route('login'));
    }

    /**
     * 2. Pembeli tidak bisa mengakses halaman pembayaran pesanan milik orang lain (403 Forbidden).
     */
    public function test_buyer_cannot_access_payment_page_of_another_buyer(): void
    {
        $buyerA = $this->getBuyerUser();
        $buyerB = $this->getOtherBuyerUser();
        $orderA = $this->createOrderForBuyer($buyerA, 'checked_out');

        $response = $this->actingAs($buyerB)->get(route('payment.show', $orderA->id));
        $response->assertStatus(403);
    }

    /**
     * 3. Pesanan yang belum checkout (misal: pending, approved, rejected) tidak bisa melakukan pembayaran.
     */
    public function test_buyer_cannot_pay_for_order_not_in_checked_out_status(): void
    {
        $buyer = $this->getBuyerUser();

        // Status pending
        $orderPending = $this->createOrderForBuyer($buyer, 'pending');
        $this->actingAs($buyer)->get(route('payment.show', $orderPending->id))
             ->assertRedirect(route('orders.show', $orderPending->id))
             ->assertSessionHas('error');

        // Status approved
        $orderApproved = $this->createOrderForBuyer($buyer, 'approved');
        $this->actingAs($buyer)->get(route('payment.show', $orderApproved->id))
             ->assertRedirect(route('orders.show', $orderApproved->id))
             ->assertSessionHas('error');

        // Status rejected
        $orderRejected = $this->createOrderForBuyer($buyer, 'rejected');
        $this->actingAs($buyer)->get(route('payment.show', $orderRejected->id))
             ->assertRedirect(route('orders.show', $orderRejected->id))
             ->assertSessionHas('error');
    }

    /**
     * 4. Pembeli dapat melihat halaman pembayaran untuk pesanan yang sudah checkout.
     */
    public function test_buyer_can_view_payment_page_for_checked_out_order(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $response = $this->actingAs($buyer)->get(route('payment.show', $order->id));

        $response->assertStatus(200);
        $response->assertViewIs('payment.show');
        $response->assertSee($order->order_code);
        $response->assertSee($order->destination->name);
        $response->assertSee(number_format($order->total_price, 0, ',', '.'));
        $response->assertSee(config('payment.bank_name'));
        $response->assertSee(config('payment.account_number'));
        $response->assertSee(config('payment.account_holder'));
        $response->assertSee('Upload Bukti Pembayaran');
    }

    /**
     * 5. Upload bukti pembayaran valid berhasil menyimpan data pembayaran dengan status pending.
     */
    public function test_valid_proof_upload_creates_payment_record_and_redirects_with_success(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $file = UploadedFile::fake()->image('bukti_transfer.jpg', 600, 600);

        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertRedirect(route('payment.show', $order->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('payments', [
            'order_id'       => $order->id,
            'payment_status' => 'pending',
        ]);

        $payment = Payment::where('order_id', $order->id)->first();
        $this->assertNotNull($payment->proof_of_payment);
        Storage::disk('public')->assertExists($payment->proof_of_payment);
    }

    /**
     * 6. Format file non-gambar (seperti PDF) ditolak oleh sistem.
     */
    public function test_invalid_file_type_is_rejected(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $file = UploadedFile::fake()->create('bukti.pdf', 500, 'application/pdf');

        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertSessionHasErrors('proof');
    }

    /**
     * 7. File yang melebihi batas 2MB (2048 KB) ditolak oleh sistem.
     */
    public function test_file_too_large_is_rejected(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $file = UploadedFile::fake()->image('bukti_besar.jpg')->size(3072); // 3 MB

        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertSessionHasErrors('proof');
    }

    /**
     * 8. Mencegah duplikasi upload jika bukti pembayaran sudah pernah dikirim.
     */
    public function test_duplicate_proof_upload_is_prevented(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        Payment::create([
            'order_id'         => $order->id,
            'bank_name'        => config('payment.bank_name'),
            'account_holder'   => config('payment.account_holder'),
            'proof_of_payment' => 'payment_proofs/existing.jpg',
            'payment_status'   => 'pending',
            'uploaded_at'      => now(),
        ]);

        $file = UploadedFile::fake()->image('bukti_kedua.jpg');

        $response = $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof' => $file,
        ]);

        $response->assertRedirect(route('payment.show', $order->id));
        $response->assertSessionHas('info');

        $this->assertSame(1, Payment::where('order_id', $order->id)->count());
    }

    /**
     * 9. Total pembayaran selalu diambil dari data pesanan di database, bukan dari input pembeli.
     */
    public function test_payment_amount_comes_from_database_not_user_input(): void
    {
        Storage::fake('public');
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $file = UploadedFile::fake()->image('bukti.jpg');

        $expectedTotal = (float)$order->total_price;

        $this->actingAs($buyer)->post(route('payment.upload', $order->id), [
            'proof'  => $file,
            'amount' => 1000, // manipulasi input harga dari client
        ]);

        $order->refresh();
        $payment = Payment::where('order_id', $order->id)->first();
        $this->assertNotNull($payment);
        // Tagihan order tetap sesuai DB aslinya, tidak berubah oleh manipulasi input
        $this->assertEquals($expectedTotal, (float)$order->total_price);
    }

    /**
     * 10. Admin dapat melihat daftar pembayaran.
     */
    public function test_admin_can_view_payment_list(): void
    {
        $admin = $this->getAdminUser();
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        Payment::create([
            'order_id'         => $order->id,
            'bank_name'        => config('payment.bank_name'),
            'account_holder'   => config('payment.account_holder'),
            'proof_of_payment' => 'payment_proofs/test_list.jpg',
            'payment_status'   => 'pending',
            'uploaded_at'      => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.payments.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.payments.index');
        $response->assertSee('Data Pembayaran');
        $response->assertSee($order->order_code);
    }

    /**
     * 11. Admin dapat melihat detail pembayaran beserta pratinjau bukti transfer.
     */
    public function test_admin_can_view_payment_detail_with_proof(): void
    {
        $admin = $this->getAdminUser();
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $payment = Payment::create([
            'order_id'         => $order->id,
            'bank_name'        => config('payment.bank_name'),
            'account_holder'   => config('payment.account_holder'),
            'proof_of_payment' => 'payment_proofs/sample_proof.jpg',
            'payment_status'   => 'pending',
            'uploaded_at'      => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.payments.show', $payment->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.payments.show');
        $response->assertSee($order->order_code);
        $response->assertSee('sample_proof.jpg');
    }

    /**
     * 12. Pengguna biasa (non-admin) ditolak saat mengakses daftar pembayaran admin (403).
     */
    public function test_non_admin_cannot_access_admin_payment_list(): void
    {
        $buyer = $this->getBuyerUser();

        $response = $this->actingAs($buyer)->get(route('admin.payments.index'));

        $response->assertStatus(403);
    }
}
