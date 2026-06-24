<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_plans', function (Blueprint $table) {
            // Drop the old polymorphic columns
            $table->dropIndex(['feeable_type', 'feeable_id']); // drop the morph index first
            $table->dropColumn(['feeable_type', 'feeable_id']);

            // Add the new explicit columns
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete()->after('id');
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete()->after('department_id');
        });
    }

    public function down(): void
    {
        Schema::table('fee_plans', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Department::class);
            $table->dropForeignIdFor(\App\Models\Service::class);
            $table->dropColumn(['department_id', 'service_id']);
            $table->morphs('feeable');
        });
    }
};