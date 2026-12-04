<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('destination_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('destinations')
                  ->nullOnDelete();
            $table->string('customer_name', 100)->after('order_code');
            $table->string('customer_phone', 20)->after('customer_name');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['destination_id']);
            $table->dropColumn(['destination_id', 'customer_name', 'customer_phone']);
        });
    }
};
