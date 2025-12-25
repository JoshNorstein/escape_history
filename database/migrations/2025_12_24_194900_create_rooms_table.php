<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('city_id')
                ->constrained('cities')
                ->restrictOnDelete();

            $table->string('name');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->integer('min_players')->nullable();
            $table->integer('max_players')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->decimal('min_price', 8, 2)->nullable();
            $table->decimal('max_price', 8, 2)->nullable();
            $table->string('audience_age')->nullable();
            $table->boolean('is_combat_mode')->default(false);
            $table->integer('rank')->default(0);
            $table->string('image_url')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'city_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
