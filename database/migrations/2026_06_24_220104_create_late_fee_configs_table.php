<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('late_fee_configs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_id')
                  ->unique()
                  ->constrained()
                  ->cascadeOnDelete();

            // Days after next_due_date before any penalty starts
            $table->unsignedSmallInteger('grace_period_days')->default(0);

            // One-time flat charge once grace period is passed
            $table->decimal('flat_penalty', 10, 2)->default(0);

            // Per-day charge from day 2 of being overdue onwards
            $table->decimal('daily_rate', 10, 2)->default(0);

            // Hard cap on total late fee — 0 means no cap
            $table->decimal('max_late_fee', 10, 2)->default(0);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('late_fee_configs');
    }
};