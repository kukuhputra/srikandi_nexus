<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificate_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('certificate_id');
            $table->string('ship_name');
            $table->string('cert_name');
            $table->string('cert_number');
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issuing_authority');
            $table->string('document_path')->nullable();
            $table->enum('cert_type', ['FULL', 'INTERIM', 'PERMANENT'])->default('FULL');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('certificate_id')->references('id')->on('ship_certificates')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_history');
    }
};