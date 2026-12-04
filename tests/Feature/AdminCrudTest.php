<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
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

    private function getAdminUser(): User
    {
        return User::where('role', 'admin')->first();
    }

    /**
     * 1. Uji Tambah Kategori Baru & Auto Slug.
     */
    public function test_admin_can_create_new_category(): void
    {
        $admin = $this->getAdminUser();
        $name = 'Wisata Kuliner ' . uniqid();

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => $name,
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => $name,
        ]);
    }

    /**
     * 2. Uji Edit Kategori.
     */
    public function test_admin_can_edit_category(): void
    {
        $admin = $this->getAdminUser();
        $category = Category::create([
            'name' => 'Kategori Pra Edit ' . uniqid(),
            'slug' => 'kategori-pra-edit-' . uniqid(),
        ]);

        $newName = 'Kategori Pasca Edit ' . uniqid();

        $response = $this->actingAs($admin)->put('/admin/categories/' . $category->id, [
            'name' => $newName,
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id'   => $category->id,
            'name' => $newName,
        ]);
    }

    /**
     * 3 & 4. Uji Hapus Kategori: Tidak boleh jika masih digunakan, Boleh jika kosong.
     */
    public function test_admin_cannot_delete_category_in_use_but_can_delete_unused_category(): void
    {
        $admin = $this->getAdminUser();

        // Kategori yang memiliki destinasi (misal Wisata Sejarah)
        $usedCategory = Category::whereHas('destinations')->first();
        $this->assertNotNull($usedCategory);

        $responseUsed = $this->actingAs($admin)->delete('/admin/categories/' . $usedCategory->id);
        $responseUsed->assertRedirect('/admin/categories');
        $responseUsed->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);

        // Kategori yang tidak memiliki destinasi
        $unusedCategory = Category::create([
            'name' => 'Kategori Kosong Percobaan',
            'slug' => 'kategori-kosong-percobaan',
        ]);

        $responseUnused = $this->actingAs($admin)->delete('/admin/categories/' . $unusedCategory->id);
        $responseUnused->assertRedirect('/admin/categories');
        $responseUnused->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $unusedCategory->id]);
    }

    /**
     * 5 & 13. Uji Tambah Tempat Wisata dengan Gambar dan Validasi.
     */
    public function test_admin_can_create_destination_with_image_upload(): void
    {
        Storage::fake('public');
        $admin = $this->getAdminUser();
        $category = Category::first();

        $imageFile = UploadedFile::fake()->image('ancol_baru.jpg', 800, 600);

        $response = $this->actingAs($admin)->post('/admin/destinations', [
            'category_id'   => $category->id,
            'name'          => 'Pantai Indah Kapuk Two',
            'description'   => 'Destinasi wisata pesisir modern dengan pemandangan pantai dan kuliner.',
            'address'       => 'Jl. Pantai Indah Kapuk, Jakarta Utara',
            'opening_hours' => '06.00 – 22.00 WIB',
            'image'         => $imageFile,
            'status'        => 'active',
        ]);

        $response->assertRedirect('/admin/destinations');
        $response->assertSessionHas('success');

        $destination = Destination::where('name', 'Pantai Indah Kapuk Two')->first();
        $this->assertNotNull($destination);
        $this->assertNotNull($destination->image);
        Storage::disk('public')->assertExists($destination->image);
    }

    /**
     * 6. Uji Edit Tempat Wisata dan Ganti Gambar.
     */
    public function test_admin_can_edit_destination_and_replace_image(): void
    {
        Storage::fake('public');
        $admin = $this->getAdminUser();
        $destination = Destination::where('name', 'Pantai Indah Kapuk Two')->first();
        $this->assertNotNull($destination);

        $oldImage = $destination->image;

        $newImage = UploadedFile::fake()->image('pik_baru_updated.png', 1000, 700);

        $response = $this->actingAs($admin)->put('/admin/destinations/' . $destination->id, [
            'category_id'   => $destination->category_id,
            'name'          => 'Pantai Indah Kapuk 2 Waterfront',
            'description'   => 'Deskripsi yang sudah diperbarui dengan informasi lengkap.',
            'address'       => $destination->address,
            'opening_hours' => '07.00 – 21.00 WIB',
            'image'         => $newImage,
            'status'        => 'active',
        ]);

        $response->assertRedirect('/admin/destinations');
        $response->assertSessionHas('success');

        $destination->refresh();
        $this->assertEquals('Pantai Indah Kapuk 2 Waterfront', $destination->name);
        $this->assertNotEquals($oldImage, $destination->image);
        Storage::disk('public')->assertExists($destination->image);
        if ($oldImage) {
            Storage::disk('public')->assertMissing($oldImage);
        }
    }

    /**
     * 8 & 9. Uji Tambah Tiket Dewasa & Anak, serta Edit Harga dan Kuota.
     */
    public function test_admin_can_create_and_edit_tickets(): void
    {
        $admin = $this->getAdminUser();
        $destination = Destination::where('name', 'like', '%Pantai Indah Kapuk%')->first()
            ?? Destination::first();

        // 8. Tambah Tiket Dewasa
        $responseDewasa = $this->actingAs($admin)->post('/admin/tickets', [
            'destination_id' => $destination->id,
            'ticket_type'    => 'dewasa',
            'price'          => 35000,
            'quota'          => 750,
            'status'         => 'active',
        ]);

        $responseDewasa->assertRedirect('/admin/tickets');
        $responseDewasa->assertSessionHas('success');

        $ticket = Ticket::where('destination_id', $destination->id)
            ->where('ticket_type', 'dewasa')
            ->first();
        $this->assertNotNull($ticket);
        $this->assertEquals(35000, (int)$ticket->price);

        // Uji duplikasi jenis tiket yang sama pada destinasi yang sama (harus ditolak)
        $dupResponse = $this->actingAs($admin)->post('/admin/tickets', [
            'destination_id' => $destination->id,
            'ticket_type'    => 'dewasa',
            'price'          => 40000,
            'quota'          => 500,
            'status'         => 'active',
        ]);
        $dupResponse->assertSessionHasErrors(['ticket_type']);

        // 9. Edit Harga dan Kuota Tiket
        $editResponse = $this->actingAs($admin)->put('/admin/tickets/' . $ticket->id, [
            'destination_id' => $destination->id,
            'ticket_type'    => 'dewasa',
            'price'          => 45000,
            'quota'          => 1200,
            'status'         => 'active',
        ]);

        $editResponse->assertRedirect('/admin/tickets');
        $editResponse->assertSessionHas('success');

        $ticket->refresh();
        $this->assertEquals(45000, (int)$ticket->price);
        $this->assertEquals(1200, $ticket->quota);
    }

    /**
     * 10. Uji Hapus Tiket.
     */
    public function test_admin_can_delete_ticket(): void
    {
        $admin = $this->getAdminUser();
        $ticket = Ticket::where('price', 45000)->first();
        $this->assertNotNull($ticket);

        $response = $this->actingAs($admin)->delete('/admin/tickets/' . $ticket->id);
        $response->assertRedirect('/admin/tickets');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    /**
     * 7. Uji Hapus Tempat Wisata.
     */
    public function test_admin_can_delete_destination(): void
    {
        $admin = $this->getAdminUser();
        $destination = Destination::where('name', 'like', '%Pantai Indah Kapuk%')->first();
        $this->assertNotNull($destination);

        $response = $this->actingAs($admin)->delete('/admin/destinations/' . $destination->id);
        $response->assertRedirect('/admin/destinations');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('destinations', ['id' => $destination->id]);
    }

    /**
     * 11. Periksa Apakah Data Muncul di Website Publik dan Nonaktif Disembunyikan.
     */
    public function test_active_and_inactive_destinations_on_public_website(): void
    {
        $category = Category::first();

        // Wisata Aktif
        $activeDest = Destination::create([
            'category_id'   => $category->id,
            'name'          => 'Wisata Publik Terbuka Aktif',
            'slug'          => 'wisata-publik-terbuka-aktif',
            'description'   => 'Deskripsi wisata aktif publik.',
            'address'       => 'Jl. Thamrin No. 1, Jakarta Pusat',
            'status'        => 'active',
        ]);

        // Wisata Nonaktif
        $inactiveDest = Destination::create([
            'category_id'   => $category->id,
            'name'          => 'Wisata Ditutup Sementara Nonaktif',
            'slug'          => 'wisata-ditutup-sementara-nonaktif',
            'description'   => 'Deskripsi wisata nonaktif.',
            'address'       => 'Jl. Sudirman No. 2, Jakarta Selatan',
            'status'        => 'inactive',
        ]);

        // Cek halaman daftar wisata
        $response = $this->get('/wisata');
        $response->assertStatus(200);
        $response->assertSee('Wisata Publik Terbuka Aktif');
        $response->assertDontSee('Wisata Ditutup Sementara Nonaktif');

        // Cek halaman detail nonaktif menghasilkan 404
        $this->get('/wisata/' . $activeDest->slug)->assertStatus(200);
        $this->get('/wisata/' . $inactiveDest->slug)->assertStatus(404);

        // Bersihkan
        $activeDest->delete();
        $inactiveDest->delete();
    }

    /**
     * 12. Uji Akses Halaman CRUD Admin Menggunakan Akun Pembeli (403 Forbidden).
     */
    public function test_buyer_forbidden_from_all_crud_routes(): void
    {
        $buyer = User::factory()->create(['role' => 'user']);

        // Kategori
        $this->actingAs($buyer)->get('/admin/categories')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/categories/create')->assertStatus(403);
        $this->actingAs($buyer)->post('/admin/categories', ['name' => 'Ilegal'])->assertStatus(403);

        // Destinasi
        $this->actingAs($buyer)->get('/admin/destinations')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/destinations/create')->assertStatus(403);

        // Tiket
        $this->actingAs($buyer)->get('/admin/tickets')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/tickets/create')->assertStatus(403);

        $buyer->delete();
    }
}
