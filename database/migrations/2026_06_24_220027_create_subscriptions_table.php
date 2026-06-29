<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('service_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // The plan they first paid with — determines billing cycle
            $table->foreignId('fee_plan_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Billing cycle copied from the plan name at subscription creation
            // Values: Monthly, Quarterly, Half Yearly, Annually
            $table->string('billing_cycle');

            $table->date('start_date');
            $table->date('next_due_date');

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // One active subscription per dept+service
            $table->unique(['department_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};