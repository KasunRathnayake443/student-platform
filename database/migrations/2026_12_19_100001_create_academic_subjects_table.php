<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_grade_id')
                ->constrained('academic_grades')
                ->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['academic_grade_id', 'name']);
            $table->index(['academic_grade_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_subjects');
    }
};
