<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('subscription_start_date')->nullable()->after('credits');
            $table->timestamp('subscription_end_date')->nullable()->after('subscription_start_date');
            $table->string('subscription_status', 20)->default('inactif')->after('subscription_end_date');
            $table->index(['subscription_status', 'subscription_end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['subscription_status', 'subscription_end_date']);
            $table->dropColumn(['subscription_start_date', 'subscription_end_date', 'subscription_status']);
        });
    }
};
