<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_languages', function (Blueprint $table): void {
            $table->foreignId('academic_subject_id')
                ->nullable()
                ->after('id')
                ->constrained('academic_subjects')
                ->cascadeOnDelete();

            $table->dropUnique(['name']);
            $table->unique(['academic_subject_id', 'name']);
            $table->index(['academic_subject_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('academic_languages', function (Blueprint $table): void {
            $table->dropUnique(['academic_subject_id', 'name']);
            $table->dropIndex(['academic_subject_id', 'is_active']);
            $table->dropConstrainedForeignId('academic_subject_id');
            $table->unique(['name']);
        });
    }
};
