<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            $table->date('played_at');

            $table->boolean('completed')->default(false);

            $table->string('theme')->nullable();
            $table->string('difficulty')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->integer('min_players')->nullable();
            $table->integer('max_players')->nullable();

            $table->integer('time_left_minutes')->nullable();
            $table->integer('hints_used')->nullable();

            $table->unsignedTinyInteger('rating')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
