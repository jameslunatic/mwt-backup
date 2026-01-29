<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transparency_docs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('file')->nullable();
            $table->enum('category', ['transparency', 'citizencharter', 'safety', 'registration']);
            $table->enum('subcategory', [
                'financialreport', 'procurement', 'projects', 'ordinances', 'resolutions',
                'servicestandards', 'stepbystep', 'forms', 'policies',
                'businessregistration', 'requirements', 'feestaxes', 'procedures', 'renewal',
                'safetyprotocols', 'certification', 'inspection', 'training', 'compliance'
            ]);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('transparency_docs');
    }
};
