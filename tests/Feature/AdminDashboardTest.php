<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    /**
     * Pengunjung yang belum login (guest) diarahkan ke halaman login jika membuka dashboard admin.
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Pengguna dengan role pembeli (user) ditolak aksesnya (403 Forbidden).
     */
    public function test_buyer_user_forbidden_from_admin_dashboard(): void
    {
        $buyer = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($buyer)->get('/admin/dashboard');

        $response->assertStatus(403);

        $buyer->delete();
    }

    /**
     * Admin yang login dapat mengakses dashboard admin (200 OK).
     */
    public function test_admin_can_access_dashboard_and_see_dynamic_stats(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee($admin->name);
        $response->assertSee('Mode Administrator Aktif');
        $response->assertSee('Kategori Wisata');
        $response->assertSee('Total Destinasi');
        $response->assertSee('Wisata Aktif');
        $response->assertSee('Jenis Tiket');
        $response->assertSee('Destinasi Wisata Terbaru');
        $response->assertSee('Akses Cepat Pengelolaan');
    }

    /**
     * Navigasi modul pengelolaan (kategori, destinasi, tiket) dapat diakses oleh admin tanpa error 404.
     */
    public function test_admin_navigation_routes_accessible(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Kategori
        $catRes = $this->actingAs($admin)->get('/admin/categories');
        $catRes->assertStatus(200);
        $catRes->assertSee('Kategori Wisata');

        // Destinasi
        $destRes = $this->actingAs($admin)->get('/admin/destinations');
        $destRes->assertStatus(200);
        $destRes->assertSee('Data Tempat Wisata');

        // Tiket
        $ticketRes = $this->actingAs($admin)->get('/admin/tickets');
        $ticketRes->assertStatus(200);
        $ticketRes->assertSee('Data Tiket Wisata');
    }

    /**
     * Pembeli ditolak dari rute modul admin.
     */
    public function test_buyer_forbidden_from_admin_modules(): void
    {
        $buyer = User::factory()->create(['role' => 'user']);

        $this->actingAs($buyer)->get('/admin/categories')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/destinations')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/tickets')->assertStatus(403);

        $buyer->delete();
    }

    /**
     * Pastikan halaman publik Phase 3 tetap berfungsi normal saat Phase 4 selesai.
     */
    public function test_public_pages_remain_functional(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/wisata')->assertStatus(200);
        
        $dest = Destination::where('status', 'active')->first();
        if ($dest) {
            $this->get('/wisata/' . $dest->slug)->assertStatus(200);
        }
    }
}
