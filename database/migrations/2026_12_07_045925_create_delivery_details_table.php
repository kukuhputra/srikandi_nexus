<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained('deliveries')->onDelete('cascade');
            $table->foreignId('sppb_id')->constrained('sppb')->onDelete('cascade');
            $table->foreignId('detail_sppb_id')->constrained('detail_sppb')->onDelete('cascade');
            $table->string('nama_barang');
            $table->string('merk_ukuran')->nullable();
            $table->decimal('jumlah_kirim', 10, 2);
            $table->string('satuan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_details');
    }
};
