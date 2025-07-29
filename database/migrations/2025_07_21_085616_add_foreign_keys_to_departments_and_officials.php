<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
        });
        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_id')->references('id')->on('officials')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_id']);
        });
    }
};
