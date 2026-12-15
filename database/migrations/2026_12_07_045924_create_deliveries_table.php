<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('no_delivery')->unique();
            $table->date('tanggal_kirim');
            $table->string('customer');
            $table->text('keterangan')->nullable();
            $table->string('status')->default('sent'); // sent, delivered
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
