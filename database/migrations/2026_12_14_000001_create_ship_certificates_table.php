<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ship_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('ship_name');
            $table->string('cert_name');
            $table->string('cert_number')->unique();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issuing_authority');
            $table->string('document_path')->nullable();
            $table->enum('cert_type', ['FULL', 'INTERIM', 'PERMANENT'])->default('FULL');
            $table->date('endorse_1_date')->nullable();
            $table->date('endorse_2_date')->nullable();
            $table->date('endorse_3_date')->nullable();
            $table->date('endorse_4_date')->nullable();
            $table->enum('status', ['ACTIVE', 'EXPIRED', 'EXPIRING SOON', 'PERMANENT'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_certificates');
    }
};