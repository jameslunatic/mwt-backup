<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure the site_settings table has the correct structure
        Schema::table('site_settings', function (Blueprint $table) {
            // Drop any incorrect columns if they exist
            if (Schema::hasColumn('site_settings', 'site_title')) {
                $table->dropColumn('site_title');
            }
            if (Schema::hasColumn('site_settings', 'site_description')) {
                $table->dropColumn('site_description');
            }
            if (Schema::hasColumn('site_settings', 'setting_key')) {
                $table->dropColumn('setting_key');
            }
            if (Schema::hasColumn('site_settings', 'setting_value')) {
                $table->dropColumn('setting_value');
            }
            
            // Ensure the correct columns exist
            if (!Schema::hasColumn('site_settings', 'key')) {
                $table->string('key')->unique()->after('id');
            }
            if (!Schema::hasColumn('site_settings', 'value')) {
                $table->text('value')->nullable()->after('key');
            }
        });
    }

    public function down(): void
    {
        // This migration is designed to fix schema issues, so down() is intentionally empty
    }
};
