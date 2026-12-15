<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('crew_members')) {
            Schema::create('crew_members', function (Blueprint $table) {
                $table->id();
                $table->string('seafarer_code')->nullable();
                $table->string('date_sign_on')->nullable();
                $table->string('vaksin')->nullable();
                $table->string('division')->nullable();
                $table->string('name')->nullable();
                $table->string('sex')->nullable();
                $table->string('nik_passport')->nullable();
                $table->string('date_of_birth')->nullable();
                $table->string('nationality')->nullable();
                $table->string('seaman_book')->nullable();
                $table->string('date_expired')->nullable();
                $table->string('duties_on_board')->nullable();
                $table->string('pkl_no')->nullable();
                $table->string('certificate')->nullable();
                $table->string('cert_no')->nullable();
                $table->string('cert_date_expired')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('bank_branch')->nullable();
                $table->string('bank_account_no')->nullable();
                $table->string('bank_account_holder')->nullable();
                $table->string('status')->default('On Board');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('crew_history')) {
            Schema::create('crew_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('crew_id')->nullable();
                $table->string('seafarer_code')->nullable();
                $table->string('name')->nullable();
                $table->string('duties_on_board')->nullable();
                $table->string('action_type')->nullable();
                $table->string('action_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('crew_salaries')) {
            Schema::create('crew_salaries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('crew_id');
                $table->string('period');
                $table->decimal('basic_salary', 15, 2)->default(0);
                $table->decimal('allowance', 15, 2)->default(0);
                $table->decimal('deduction', 15, 2)->default(0);
                $table->integer('working_days')->default(30);
                $table->string('working_period')->nullable();
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('net_salary', 15, 2)->default(0);
                $table->decimal('cash_amount', 15, 2)->default(0);
                $table->decimal('transfer_amount', 15, 2)->default(0);
                $table->string('status')->default('Unpaid');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('period_operational_costs')) {
            Schema::create('period_operational_costs', function (Blueprint $table) {
                $table->id();
                $table->string('period')->unique();
                $table->integer('crew_count')->default(25);
                $table->decimal('uang_makan', 15, 2)->default(0);
                $table->decimal('um_tambahan', 15, 2)->default(0);
                $table->decimal('transport_belanja', 15, 2)->default(0);
                $table->decimal('petty_cash', 15, 2)->default(0);
                $table->decimal('lain_lain', 15, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('period_operational_costs');
        Schema::dropIfExists('crew_salaries');
        Schema::dropIfExists('crew_history');
        Schema::dropIfExists('crew_members');
    }
};
