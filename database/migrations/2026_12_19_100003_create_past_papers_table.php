<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('past_papers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_subject_id')
                ->constrained('academic_subjects')
                ->cascadeOnDelete();
            $table->foreignId('academic_language_id')
                ->constrained('academic_languages')
                ->cascadeOnDelete();
            $table->string('title');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('exam_type')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['academic_subject_id', 'academic_language_id']);
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('past_papers');
    }
};
