<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_rental')->constrained('rental')->onDelete('cascade');
            $table->enum('metode_pembayaran', ['transfer','cash','ewallet']);
            $table->enum('status_pembayaran', ['menunggu','berhasil','gagal'])->default('menunggu');
            $table->decimal('total_bayar', 10, 2);
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
