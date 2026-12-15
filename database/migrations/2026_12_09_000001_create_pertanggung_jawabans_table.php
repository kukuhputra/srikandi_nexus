<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanggung_jawabans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_laporan')->unique();
            $table->date('tanggal');
            $table->string('kegiatan');
            $table->text('keterangan')->nullable();
            $table->string('status')->default('OPEN'); // OPEN, CLOSED
            $table->timestamps();
        });

        Schema::create('pertanggung_jawaban_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertanggung_jawaban_id')->constrained('pertanggung_jawabans')->onDelete('cascade');
            $table->date('tanggal');
            $table->text('uraian');
            $table->string('kategori')->nullable();
            $table->decimal('jumlah', 15, 2)->default(0);
            $table->timestamps();
        });

        // Add BYTEA column for photo receipt using raw SQL since Laravel Schema builder doesn't have native bytea method
        DB::statement('ALTER TABLE pertanggung_jawaban_transactions ADD COLUMN nota_foto BYTEA NULL;');
        DB::statement('ALTER TABLE pertanggung_jawaban_transactions ADD COLUMN nota_mime VARCHAR(100) NULL;');
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanggung_jawaban_transactions');
        Schema::dropIfExists('pertanggung_jawabans');
    }
};
