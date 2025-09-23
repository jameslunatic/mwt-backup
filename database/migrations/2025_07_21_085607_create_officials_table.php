<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('name');
            $table->string('position');
            $table->enum('official_type', ['appointive', 'elective'])->default('appointive');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->date('start_of_term');
            $table->date('end_of_term');
            $table->enum('status', ['active', 'inactive', 'former'])->default('active');
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
