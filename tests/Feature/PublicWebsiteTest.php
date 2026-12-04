<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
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
    }

    /**
     * Uji halaman beranda dapat diakses oleh guest (200 OK) dan menampilkan konten dinamis.
     */
    public function test_homepage_can_be_accessed_by_guest(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Discover Jakarta');
        $response->assertSee('A City Full of Stories');
        $response->assertSee('Jelajahi Wisata');
        $response->assertSee('Temukan Destinasi Pilihan');
        $response->assertSee('Jelajahi Berdasarkan Kategori');
        $response->assertSee('More Than Just a City');
        $response->assertSee('Your Next Jakarta Story Starts Here');
    }

    /**
     * Uji halaman daftar wisata dapat diakses dan menampilkan data destinasi.
     */
    public function test_destinations_index_page_displays_destinations(): void
    {
        $response = $this->get('/wisata');

        $response->assertStatus(200);
        $response->assertSee('Destinasi Wisata Jakarta');
        $response->assertSee('Harga tiket mulai');
    }

    /**
     * Uji fitur pencarian berdasarkan nama wisata.
     */
    public function test_destinations_search_filter(): void
    {
        $response = $this->get('/wisata?search=Monas');

        $response->assertStatus(200);
        $response->assertSee('Monumen Nasional (Monas)');
    }

    /**
     * Uji fitur filter kategori wisata.
     */
    public function test_destinations_category_filter(): void
    {
        $response = $this->get('/wisata?category=wisata-sejarah');

        $response->assertStatus(200);
        $response->assertSee('wisata-sejarah');
    }

    /**
     * Uji empty state saat pencarian tidak menghasilkan data.
     */
    public function test_destinations_empty_state_on_no_match(): void
    {
        $response = $this->get('/wisata?search=DestinasiKhayalan999xyz');

        $response->assertStatus(200);
        $response->assertSee('Destinasi Tidak Ditemukan');
        $response->assertSee('Tampilkan Seluruh Wisata');
    }

    /**
     * Uji halaman detail wisata menampilkan informasi lengkap dan harga tiket.
     */
    public function test_destination_detail_page_displays_information(): void
    {
        $destination = Destination::where('status', 'active')->first();
        $this->assertNotNull($destination);

        $response = $this->get('/wisata/' . $destination->slug);

        $response->assertStatus(200);
        $response->assertSee($destination->name);
        $response->assertSee($destination->address);
        $response->assertSee('Informasi Harga Tiket');
        $response->assertSee('Kembali ke Daftar Wisata');
    }

    /**
     * Uji slug destinasi yang tidak valid menghasilkan response 404.
     */
    public function test_invalid_destination_slug_returns_404(): void
    {
        $response = $this->get('/wisata/slug-wisata-yang-tidak-ada-di-database');

        $response->assertStatus(404);
    }

    /**
     * Uji halaman login dan register dapat diakses publik.
     */
    public function test_auth_pages_accessible(): void
    {
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('Masuk ke Akun');

        $regRes = $this->get('/register');
        $regRes->assertStatus(200);
        $regRes->assertSee('Daftar Akun Baru');
        $regRes->assertSee('Nomor Telepon');
    }

    /**
     * Uji registrasi publik selalu menghasilkan role user dan menyimpan nomor telepon.
     */
    public function test_public_registration_creates_user_role(): void
    {
        $email = 'testbuyer_' . time() . '@example.com';

        $response = $this->post('/register', [
            'name'                  => 'Pembeli Uji',
            'email'                 => $email,
            'phone'                 => '081299998888',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role'                  => 'admin', // Form injection attempt
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals('user', $user->role);
        $this->assertEquals('081299998888', $user->phone);

        // Bersihkan data uji
        $user->delete();
    }
}
