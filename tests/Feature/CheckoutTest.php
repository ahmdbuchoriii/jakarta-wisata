<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Tests\TestCase;

class CheckoutTest extends TestCase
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
            ['email' => 'buyer_checkout_test@jakartawisata.com'],
            [
                'name'     => 'Ahmad Pembeli',
                'password' => bcrypt('password123'),
                'phone'    => '081234567890',
                'role'     => 'user',
            ]
        );
    }

    private function getOtherBuyerUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'other_checkout_test@jakartawisata.com'],
            [
                'name'     => 'Rina Pembeli',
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

    private function createOrderForBuyer(User $buyer, string $status = 'pending'): Order
    {
        $destination = Destination::where('status', 'active')->first();
        if (!$destination) {
            $category = Category::first();
            $destination = Destination::create([
                'category_id' => $category->id,
                'name'        => 'Wisata Checkout ' . uniqid(),
                'slug'        => 'wisata-checkout-' . uniqid(),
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
     * 1. Pengunjung tamu (guest) diarahkan ke login saat mengakses halaman checkout.
     */
    public function test_guest_redirected_to_login_when_accessing_checkout(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'approved');

        $response = $this->get(route('checkout.show', $order->id));
        $response->assertRedirect(route('login'));
    }

    /**
     * 2. Pembeli tidak bisa mengakses checkout pesanan milik orang lain (403 Forbidden).
     */
    public function test_buyer_cannot_access_checkout_of_another_buyer(): void
    {
        $buyerA = $this->getBuyerUser();
        $buyerB = $this->getOtherBuyerUser();
        $orderA = $this->createOrderForBuyer($buyerA, 'approved');

        $response = $this->actingAs($buyerB)->get(route('checkout.show', $orderA->id));
        $response->assertStatus(403);
    }

    /**
     * 3. Pesanan yang belum disetujui (pending) tidak bisa checkout.
     */
    public function test_buyer_cannot_checkout_order_that_is_still_pending(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'pending');

        // Buka form checkout
        $response = $this->actingAs($buyer)->get(route('checkout.show', $order->id));
        $response->assertRedirect(route('orders.show', $order->id));
        $response->assertSessionHas('error');

        // Submit form checkout langsung
        $postResponse = $this->actingAs($buyer)->post(route('checkout.process', $order->id));
        $postResponse->assertRedirect(route('orders.show', $order->id));
        $postResponse->assertSessionHas('error');

        $order->refresh();
        $this->assertEquals('pending', $order->status);
    }

    /**
     * 4. Pesanan yang ditolak (rejected) tidak bisa checkout.
     */
    public function test_buyer_cannot_checkout_order_that_is_rejected(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'rejected');

        $response = $this->actingAs($buyer)->get(route('checkout.show', $order->id));
        $response->assertRedirect(route('orders.show', $order->id));
        $response->assertSessionHas('error');

        $postResponse = $this->actingAs($buyer)->post(route('checkout.process', $order->id));
        $postResponse->assertRedirect(route('orders.show', $order->id));
        $postResponse->assertSessionHas('error');

        $order->refresh();
        $this->assertEquals('rejected', $order->status);
    }

    /**
     * 5. Pembeli dapat membuka halaman checkout jika pesanan sudah disetujui admin.
     */
    public function test_buyer_can_view_checkout_page_when_order_is_approved(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'approved');

        $response = $this->actingAs($buyer)->get(route('checkout.show', $order->id));

        $response->assertStatus(200);
        $response->assertSee($order->order_code);
        $response->assertSee($order->customer_name);
        $response->assertSee($order->destination->name);
        $response->assertSee(number_format($order->total_price, 0, ',', '.'));
        $response->assertSee('Konfirmasi Checkout');
    }

    /**
     * 6. Konfirmasi checkout berhasil: status berubah menjadi checked_out dan timestamp terisi.
     */
    public function test_confirming_checkout_updates_status_to_checked_out(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'approved');

        $response = $this->actingAs($buyer)->post(route('checkout.process', $order->id));

        $response->assertRedirect(route('checkout.success', $order->id));
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('checked_out', $order->status);
        $this->assertNotNull($order->checked_out_at);
    }

    /**
     * 7. Mencegah checkout ganda jika pesanan sudah selesai di-checkout.
     */
    public function test_prevent_double_checkout(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'approved');

        // Checkout pertama
        $this->actingAs($buyer)->post(route('checkout.process', $order->id));

        $order->refresh();
        $this->assertEquals('checked_out', $order->status);
        $firstCheckoutTime = $order->checked_out_at;

        // Upaya checkout kedua
        $secondResponse = $this->actingAs($buyer)->post(route('checkout.process', $order->id));
        $secondResponse->assertRedirect(route('checkout.success', $order->id));
        $secondResponse->assertSessionHas('info');

        $order->refresh();
        $this->assertEquals($firstCheckoutTime->timestamp, $order->checked_out_at->timestamp);
    }

    /**
     * 8. Halaman sukses checkout menampilkan informasi dan tombol lanjut ke pembayaran.
     */
    public function test_buyer_can_view_checkout_success_page(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $response = $this->actingAs($buyer)->get(route('checkout.success', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Checkout Berhasil');
        $response->assertSee($order->order_code);
        $response->assertSee('Lanjutkan ke Pembayaran');
    }

    /**
     * 9. Halaman informasi pembayaran menampilkan pengumuman bahwa pembayaran diproses pada Phase 10.
     */
    public function test_buyer_can_view_payment_info_page_with_phase_10_notice(): void
    {
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'checked_out');

        $response = $this->actingAs($buyer)->get(route('checkout.payment-info', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Phase 10');
        $response->assertSee($order->order_code);
        $response->assertSee(number_format($order->total_price, 0, ',', '.'));
    }

    /**
     * 10. Admin dapat menyetujui pesanan sehingga pembeli dapat melanjutkan checkout.
     */
    public function test_admin_can_approve_order_for_checkout(): void
    {
        $admin = $this->getAdminUser();
        $buyer = $this->getBuyerUser();
        $order = $this->createOrderForBuyer($buyer, 'pending');

        // Admin menyetujui pesanan
        $response = $this->actingAs($admin)->patch(route('admin.orders.approve', $order->id));
        $response->assertRedirect(route('admin.orders.show', $order->id));
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('approved', $order->status);

        // Pembeli sekarang dapat mengakses halaman checkout
        $checkoutResponse = $this->actingAs($buyer)->get(route('checkout.show', $order->id));
        $checkoutResponse->assertStatus(200);
    }
}
