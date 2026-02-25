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
        Schema::create('about_municipality', function (Blueprint $table) {
            $table->id();
            $table->longText('description');
            $table->string('image')->nullable();
            $table->string('motto');
            // $table->text('mission');
            // $table->text('vision'); ---> got from SiteSettings
            $table->json('municipality_gallery')->nullable(); //name, excerpt, category, image
            // $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();
        });

        Schema::create('about_origin', function (Blueprint $table) {
            $table->id();
            $table->json('primary_image'); //title, excerpt, image
            $table->json('origins'); //time_period_name, year_span, image, image_excerpt, description
            $table->json('historical_foundation'); //year, description
            $table->json('patron_saint'); //description, image, image_excerpt
            $table->json('religious_info'); //religious_observances, spiritual_significance
            $table->json('traditions_customs'); //description, image, image_excerpt
            $table->json('modern_celebrations'); //description, community_involvement
            $table->json('fiesta_gallery'); //title, image, image_excerpt, category
            $table->timestamps();
        });

        Schema::create('about_history', function (Blueprint $table) {
            $table->id();
            $table->json('primary_image'); //title, excerpt, image
            $table->json('early_beginnings'); //time_period, description, image, image_excerpt
            $table->json('historical_milestone'); // year, description
            $table->json('spanish_period'); //time_period, description, image, image_excerpt, key_developments(array), cultural_impact
            $table->json('american_period'); //time_period, description, image, image_excerpt, key_developments(array), cultural_impact
            $table->json('post_independence'); //time_period, description, highlight{year, feat, excerpt}
            $table->json('modern_developments'); //time_period, description, image, image_excerpt, highlight{year, feat}
            $table->json('heritage_traditions'); //highlights{image, title, description}, heritage_description
            $table->json('historical_timeline'); //year, event
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_municipality');
        Schema::dropIfExists('about_origin');
        Schema::dropIfExists('about_history');
    }
};
