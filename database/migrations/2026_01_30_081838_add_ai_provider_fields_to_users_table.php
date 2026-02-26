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
            $table->string('ai_provider')->default('groq')->after('groq_api_key_encrypted');
            $table->string('openai_api_key')->nullable()->after('ai_provider');
            $table->text('openai_api_key_encrypted')->nullable()->after('openai_api_key');
            $table->string('anthropic_api_key')->nullable()->after('openai_api_key_encrypted');
            $table->text('anthropic_api_key_encrypted')->nullable()->after('anthropic_api_key');
            $table->string('selected_model')->nullable()->after('anthropic_api_key_encrypted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'ai_provider', 
                'openai_api_key', 
                'openai_api_key_encrypted', 
                'anthropic_api_key', 
                'anthropic_api_key_encrypted',
                'selected_model'
            ]);
        });
    }
};
