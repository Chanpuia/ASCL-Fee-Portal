<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_submissions', function (Blueprint $table) {
            // Due date at the time of payment — used to calculate overdue days
            $table->date('due_date')->nullable()->after('fee_plan_id');

            // Snapshot of amounts at submission time
            $table->decimal('base_amount', 10, 2)->default(0)->after('due_date');
            $table->decimal('late_fee_amount', 10, 2)->default(0)->after('base_amount');
            $table->decimal('total_amount', 10, 2)->default(0)->after('late_fee_amount');

            // 0 = paid on time or within grace period
            $table->unsignedSmallInteger('days_overdue')->default(0)->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('payment_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'due_date',
                'base_amount',
                'late_fee_amount',
                'total_amount',
                'days_overdue',
            ]);
        });
    }
};