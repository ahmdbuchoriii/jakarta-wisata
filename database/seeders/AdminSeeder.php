<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin awal dari konfigurasi environment.
     * Jangan simpan password plaintext di sini.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@jakartawisata.com');

        // Cegah duplikat jika seeder dijalankan ulang
        if (!User::where('email', $adminEmail)->exists()) {
            User::create([
                'name'     => env('ADMIN_NAME', 'Admin Jakarta Wisata'),
                'email'    => $adminEmail,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@12345')),
                'phone'    => null,
                'role'     => 'admin',
            ]);
        }
    }
}
