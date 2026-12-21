<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_subject_learning_class', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('learning_class_id')
                ->constrained('learning_classes')
                ->cascadeOnDelete();
            $table->foreignId('academic_subject_id')
                ->constrained('academic_subjects')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['learning_class_id', 'academic_subject_id'], 'class_academic_subject_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_subject_learning_class');
    }
};