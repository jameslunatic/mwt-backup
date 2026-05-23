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
        Schema::create('barangays', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('user_id')->constrained('users');
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->integer('population')->nullable();
            $table->string('land_area')->nullable();
            //$table->string('coordinates')->nullable();

            $table->text('map_embed')->nullable();
            $table->string('image_path')->nullable();

            // JSON Columns to store structured data for officers (name and profile_picture)
            $table->json('brgy_captain')->nullable();
            $table->json('sk_chairman')->nullable();
            $table->json('brgy_councilors')->nullable();
            $table->json('sk_councilors')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangays');
    }
};
