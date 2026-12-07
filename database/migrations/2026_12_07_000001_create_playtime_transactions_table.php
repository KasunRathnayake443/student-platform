<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playtime_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            // Positive minutes add play time, negative minutes spend it.
            $table->integer('minutes');

            // quiz_reward | game_hold | game_refund
            $table->string('type', 40);

            $table->string('description')->nullable();

            // Used to make rewards and game charges idempotent.
            $table->string('source_type', 60)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'type']);
            $table->index(['student_id', 'created_at']);

            $table->unique(
                ['student_id', 'type', 'source_type', 'source_id'],
                'playtime_transactions_source_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playtime_transactions');
    }
};
