<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('category_download', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('download_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['category_id', 'download_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_download');
    }
};
