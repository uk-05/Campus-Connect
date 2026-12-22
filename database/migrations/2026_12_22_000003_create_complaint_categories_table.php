<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('category_name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['department_id', 'category_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_categories');
    }
};
