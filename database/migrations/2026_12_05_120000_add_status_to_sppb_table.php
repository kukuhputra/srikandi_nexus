<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sppb', function (Blueprint $table) {
            $table->string('status')->default('create'); // create, find, buy, send
        });
    }

    public function down(): void
    {
        Schema::table('sppb', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
