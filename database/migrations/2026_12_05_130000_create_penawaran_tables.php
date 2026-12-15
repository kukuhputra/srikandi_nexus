<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penawaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppb_id')->constrained('sppb')->onDelete('cascade');
            $table->date('tanggal_penawaran');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_penawaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penawaran_id')->constrained('penawaran')->onDelete('cascade');
            $table->foreignId('detail_sppb_id')->nullable()->constrained('detail_sppb')->onDelete('set null');
            $table->string('nama_supplier'); // Nama Toko / Supplier
            $table->string('nama_barang');
            $table->string('merk_ukuran')->nullable();
            $table->integer('jumlah')->default(1);
            $table->string('satuan')->default('Pcs');
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penawaran');
        Schema::dropIfExists('penawaran');
    }
};
