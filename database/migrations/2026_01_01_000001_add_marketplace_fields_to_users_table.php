<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'seller', 'buyer'])->default('buyer')->after('email');
            $table->string('store_name')->nullable();          // nama usaha (khusus UMKM)
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('destination_id')->nullable();   // ID lokasi RajaOngkir
            $table->string('destination_label')->nullable();            // "Kecamatan, Kota, Provinsi"
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'store_name', 'phone', 'address', 'destination_id', 'destination_label', 'is_active']);
        });
    }
};
