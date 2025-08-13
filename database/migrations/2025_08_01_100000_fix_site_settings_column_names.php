<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if the key column exists, if not add it
        if (!Schema::hasColumn('site_settings', 'key')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('key')->unique()->after('id');
            });
        }
        
        // Check if the value column exists, if not add it
        if (!Schema::hasColumn('site_settings', 'value')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->text('value')->nullable()->after('key');
            });
        }
        
        // Remove any incorrect columns if they exist
        if (Schema::hasColumn('site_settings', 'setting_key')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('setting_key');
            });
        }
    }

    public function down(): void
    {
        // This migration is designed to fix schema issues, so down() is intentionally empty
    }
};
