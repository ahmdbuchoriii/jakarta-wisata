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

class OrderTest extends TestCase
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
            ['email' => 'buyer_test@jakartawisata.com'],
            [
                'name'     => 'Budi Pembeli',
                'password' => bcrypt('password123'),
                'phone'    => '081234567890',
                'role'     => 'user',
            ]
        );
    }

    private function getOtherBuyerUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'other_buyer@jakartawisata.com'],
            [
                'name'     => 'Siti Pembeli',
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

    private function getActiveDestinationWithTicket(): array
    {
        $destination = Destination::where('status', 'active')->first();
        if (!$destination) {
            $category = Category::first();
            $destination = Destination::create([
                'category_id' => $category->id,
                'name' => 'Monas Wisata Test ' . uniqid(),
                'slug' => 'monas-test-' . uniqid(),
                'description' => 'Deskripsi Monas Test',
                'address' => 'Jl. Medan Merdeka Barat',
                'status' => 'active',
            ]);
        }

        $ticket = Ticket::where('destination_id', $destination->id)
            ->where('status', 'active')
            ->where('quota', '>', 5)
            ->first();

        if (!$ticket) {
            $ticket = Ticket::create([
                'destination_id' => $destination->id,
                'ticket_type'    => 'dewasa',
                'price'          => 25000,
                'quota'          => 100,
                'status'         => 'active',
            ]);
        }

        return [$destination, $ticket];
    }

    /**
     * 1. Guest diarahkan ke halaman login jika membuka form pemesanan.
     */
    public function test_guest_redirected_to_login_when_accessing_order_form(): void
    {
        [$destination] = $this->getActiveDestinationWithTicket();

        $response = $this->get(route('orders.create', $destination->slug));

        $response->assertRedirect(route('login'));
    }

    /**
     * 2. Pembeli yang terotentikasi dapat mengakses halaman form pemesanan.
     */
    public function test_authenticated_buyer_can_view_order_form(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination] = $this->getActiveDestinationWithTicket();

        $response = $this->actingAs($buyer)->get(route('orders.create', $destination->slug));

        $response->assertStatus(200);
        $response->assertSee($destination->name);
        $response->assertSee('Formulir Pemesanan Tiket');
    }

    /**
     * 3. Tidak dapat memesan destinasi yang statusnya nonaktif (404).
     */
    public function test_cannot_order_from_inactive_destination(): void
    {
        $buyer = $this->getBuyerUser();
        $category = Category::first();

        $inactiveDestination = Destination::create([
            'category_id' => $category->id,
            'name'        => 'Wisata Nonaktif ' . uniqid(),
            'slug'        => 'wisata-nonaktif-' . uniqid(),
            'description' => 'Deskripsi',
            'address'     => 'Jakarta',
            'status'      => 'inactive',
        ]);

        $response = $this->actingAs($buyer)->get(route('orders.create', $inactiveDestination->slug));

        $response->assertStatus(404);
    }

    /**
     * 4. Validasi gagal jika semua kuantitas tiket bernilai 0.
     */
    public function test_order_validation_fails_when_all_quantities_zero(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $response = $this->actingAs($buyer)->post(route('orders.store', $destination->slug), [
            'customer_name'  => 'Budi Pemesan',
            'customer_phone' => '081234567890',
            'visit_date'     => date('Y-m-d', strtotime('+2 days')),
            'qty'            => [
                $ticket->id => 0,
            ],
        ]);

        $response->assertSessionHasErrors(['qty']);
    }

    /**
     * 5. Validasi gagal jika tanggal kunjungan hari ini atau masa lalu.
     */
    public function test_order_validation_fails_when_visit_date_is_invalid(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        // Hari ini
        $response = $this->actingAs($buyer)->post(route('orders.store', $destination->slug), [
            'customer_name'  => 'Budi Pemesan',
            'customer_phone' => '081234567890',
            'visit_date'     => date('Y-m-d'),
            'qty'            => [
                $ticket->id => 1,
            ],
        ]);

        $response->assertSessionHasErrors(['visit_date']);
    }

    /**
     * 6. Validasi gagal jika jumlah tiket melebihi kuota yang tersedia.
     */
    public function test_order_validation_fails_when_quantity_exceeds_quota(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $response = $this->actingAs($buyer)->post(route('orders.store', $destination->slug), [
            'customer_name'  => 'Budi Pemesan',
            'customer_phone' => '081234567890',
            'visit_date'     => date('Y-m-d', strtotime('+2 days')),
            'qty'            => [
                $ticket->id => $ticket->quota + 999,
            ],
        ]);

        $response->assertSessionHasErrors(['qty']);
    }

    /**
     * 7. Pemesanan sukses: mengurangi kuota tiket, simpan order & detail, redirect ke detail.
     */
    public function test_successful_order_decrements_quota_and_saves_order(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $initialQuota = $ticket->quota;
        $orderQty = 2;

        $response = $this->actingAs($buyer)->post(route('orders.store', $destination->slug), [
            'customer_name'  => 'Budi Pemesan Sukses',
            'customer_phone' => '081299988877',
            'visit_date'     => date('Y-m-d', strtotime('+3 days')),
            'qty'            => [
                $ticket->id => $orderQty,
            ],
        ]);

        // Kuota harus berkurang
        $ticket->refresh();
        $this->assertEquals($initialQuota - $orderQty, $ticket->quota);

        // Order tersimpan di database
        $order = Order::where('customer_name', 'Budi Pemesan Sukses')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('pending', $order->status);
        $this->assertStringStartsWith('JKT-', $order->order_code);
        $this->assertEquals($ticket->price * $orderQty, $order->total_price);

        // OrderDetail tersimpan
        $detail = OrderDetail::where('order_id', $order->id)->where('ticket_id', $ticket->id)->first();
        $this->assertNotNull($detail);
        $this->assertEquals($orderQty, $detail->quantity);
        $this->assertEquals($ticket->price, $detail->price);

        $response->assertRedirect(route('orders.show', $order->id));
        $response->assertSessionHas('success');
    }

    /**
     * 8. Pembeli dapat melihat detail pesanannya sendiri.
     */
    public function test_buyer_can_view_own_order(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+5 days')),
            'total_price'    => $ticket->price * 2,
            'status'         => 'pending',
        ]);

        OrderDetail::create([
            'order_id'  => $order->id,
            'ticket_id' => $ticket->id,
            'quantity'  => 2,
            'price'     => $ticket->price,
            'subtotal'  => $ticket->price * 2,
        ]);

        $response = $this->actingAs($buyer)->get(route('orders.show', $order->id));

        $response->assertStatus(200);
        $response->assertSee($order->order_code);
        $response->assertSee('Menunggu Persetujuan');
    }

    /**
     * 9. Pembeli lain dilarang melihat pesanan orang lain (403 Forbidden).
     */
    public function test_buyer_cannot_view_another_buyers_order(): void
    {
        $buyer = $this->getBuyerUser();
        $otherBuyer = $this->getOtherBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+5 days')),
            'total_price'    => $ticket->price,
            'status'         => 'pending',
        ]);

        $response = $this->actingAs($otherBuyer)->get(route('orders.show', $order->id));

        $response->assertStatus(403);
    }

    /**
     * 10. Pembeli dapat melihat riwayat semua pesanannya.
     */
    public function test_buyer_can_view_their_orders_list(): void
    {
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+4 days')),
            'total_price'    => $ticket->price,
            'status'         => 'pending',
        ]);

        $response = $this->actingAs($buyer)->get(route('orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pemesanan Tiket');
        $response->assertSee($order->order_code);
    }

    /**
     * 11. Admin dapat melihat daftar pesanan dan detail pesanan.
     */
    public function test_admin_can_view_orders_index_and_detail(): void
    {
        $admin = $this->getAdminUser();
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+4 days')),
            'total_price'    => $ticket->price,
            'status'         => 'pending',
        ]);

        // Admin lihat daftar pesanan
        $indexResponse = $this->actingAs($admin)->get(route('admin.orders.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Data Pesanan Tiket');
        $indexResponse->assertSee($order->order_code);

        // Admin lihat detail pesanan
        $showResponse = $this->actingAs($admin)->get(route('admin.orders.show', $order->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($order->order_code);
        $showResponse->assertSee('Kelola Status Pesanan');
    }

    /**
     * 12. Admin dapat memperbarui status pesanan menjadi lunas.
     */
    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->getAdminUser();
        $buyer = $this->getBuyerUser();
        [$destination, $ticket] = $this->getActiveDestinationWithTicket();

        $order = Order::create([
            'user_id'        => $buyer->id,
            'destination_id' => $destination->id,
            'order_code'     => Order::generateOrderCode(),
            'customer_name'  => $buyer->name,
            'customer_phone' => $buyer->phone,
            'visit_date'     => date('Y-m-d', strtotime('+4 days')),
            'total_price'    => $ticket->price,
            'status'         => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order->id), [
            'status' => 'paid',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order->id));
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('paid', $order->status);
    }
}
