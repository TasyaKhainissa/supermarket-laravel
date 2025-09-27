<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // kode kupon, misal: DISKON10
            $table->enum('type', ['percent', 'fixed']); // tipe diskon: persen / potongan langsung
            $table->decimal('value', 12, 2); // nilai diskon
            $table->decimal('min_order', 12, 2)->default(0); // minimal belanja
            $table->integer('max_usage')->nullable(); // maksimal berapa kali kupon bisa dipakai
            $table->integer('used')->default(0); // sudah dipakai berapa kali
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
