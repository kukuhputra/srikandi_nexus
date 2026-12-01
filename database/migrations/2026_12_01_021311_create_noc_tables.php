<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('noc_devices', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('ip_address');
            $table->string('site_group');
            $table->boolean('is_online')->default(true);
            $table->integer('latency_ms')->default(0);
            $table->timestamps();
        });

        Schema::create('incident_logs', function (Blueprint $table) {
            $table->id();
            $table->string('device_name');
            $table->string('event_type'); // DOWN / UP / WARNING
            $table->text('message');
            $table->timestamp('occurred_at');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('action');
            $table->text('details');
            $table->timestamp('logged_at');
            $table->timestamps();
        });

        Schema::create('device_history', function (Blueprint $table) {
            $table->id();
            $table->string('device_name');
            $table->integer('latency_ms');
            $table->boolean('is_online');
            $table->timestamp('checked_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_history');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('incident_logs');
        Schema::dropIfExists('noc_devices');
    }
};
