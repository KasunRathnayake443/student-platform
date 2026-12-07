<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arcade_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->string('game_key', 40);

            // in_progress | finished | abandoned
            $table->string('status', 20)->default('in_progress');

            $table->unsignedInteger('score')->default(0);

            // Per-round scores, kept for gift / reward features later.
            $table->json('rounds')->nullable();

            $table->unsignedInteger('reserved_minutes')->default(1);
            $table->unsignedInteger('used_minutes')->default(0);

            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'game_key']);
            $table->index(['student_id', 'status']);
            $table->index(['student_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arcade_sessions');
    }
};
