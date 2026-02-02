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
                'financial_report', 'procurement', 'projects', 'ordinances', 'resolutions',
                'service_standards', 'step-by-step_guide', 'forms', 'policies',
                'business_registration', 'requirements', 'fees_taxes', 'procedures', 'renewal',
                'safety_protocols', 'certification', 'inspection', 'training', 'compliance'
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
