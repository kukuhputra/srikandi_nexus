<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Items
        Schema::create('master_items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('merk_ukuran')->nullable();
            $table->string('satuan')->default('Pcs');
            $table->timestamps();
        });

        // 2. SPPB Header
        Schema::create('sppb', function (Blueprint $table) {
            $table->id();
            $table->string('no_sppb')->unique();
            $table->enum('customer', ['LED', 'CFK', 'IED']);
            $table->date('tgl_sppb');
            $table->string('departement');
            $table->string('dokumen_fisik_nama')->nullable();
            $table->string('dokumen_fisik_mime')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        // Add BYTEA column for PostgreSQL document binary storage
        DB::statement('ALTER TABLE sppb ADD COLUMN dokumen_fisik_data BYTEA NULL');

        // 3. Detail SPPB
        Schema::create('detail_sppb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppb_id')->constrained('sppb')->onDelete('cascade');
            $table->integer('no_urut')->default(1);
            $table->string('kode_barang')->nullable();
            $table->string('nama_barang');
            $table->string('merk_ukuran')->nullable();
            $table->decimal('jumlah', 12, 2)->default(1);
            $table->string('satuan')->default('Pcs');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_sppb');
        Schema::dropIfExists('sppb');
        Schema::dropIfExists('master_items');
    }
};
