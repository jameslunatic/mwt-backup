<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            // Drop existing columns
            $table->dropColumn(['title', 'alt', 'type', 'file']);
            
            // Add new columns for photo uploads
            $table->string('filename')->after('id');
            $table->string('original_name')->after('filename');
            $table->string('file_path')->after('original_name');
            $table->bigInteger('file_size')->unsigned()->after('file_path');
            $table->string('mime_type')->after('file_size');
            $table->string('alt_text')->nullable()->after('mime_type');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            // Revert changes
            $table->dropColumn(['filename', 'original_name', 'file_path', 'file_size', 'mime_type', 'alt_text']);
            
            // Restore original columns
            $table->string('title')->after('id');
            $table->string('alt')->nullable()->after('title');
            $table->string('type')->after('alt');
            $table->string('file')->after('type');
        });
    }
};
