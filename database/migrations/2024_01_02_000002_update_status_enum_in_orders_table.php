<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perbarui enum status tabel orders untuk menyertakan 'approved' dan 'checked_out'
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'approved', 'checked_out', 'paid', 'rejected') NOT NULL DEFAULT 'pending'");

        // 2. Tambahkan kolom checked_out_at jika belum ada
        if (!Schema::hasColumn('orders', 'checked_out_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('checked_out_at')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'checked_out_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('checked_out_at');
            });
        }

        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'paid', 'rejected') NOT NULL DEFAULT 'pending'");
    }
};
