<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image'); // Multiple images array
            $table->json('thumbnails')->nullable()->after('images'); // Generated thumbnails
            $table->string('category')->nullable()->after('thumbnails'); // Image category
            $table->json('tags')->nullable()->after('category'); // Image tags array
            
            // Add indexes for better performance
            $table->index('category');
            $table->index('status');
            $table->index('published_at');
        });
    }
    
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['images', 'thumbnails', 'category', 'tags']);
            $table->dropIndex(['category', 'status', 'published_at']);
        });
    }
};
