<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->string('title');
            $table->string('display_title'); //shows up in TopBar
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->longText('description');
            $table->text('mission');
            $table->text('vision');
            $table->json('services_offered')->nullable(); //icon, service name, description
            $table->json('organization')->nullable(); //name, position
            $table->timestamp('published_at')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
