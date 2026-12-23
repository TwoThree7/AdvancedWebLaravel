<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('email');
            $table->string('password');
            $table->unsignedSmallInteger('avatar');
            $table->timestamps();
        });
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_id')->constrained('players');
            $table->foreignId('away_id')->constrained('players');
            $table->unsignedSmallInteger('type');
            $table->unsignedTinyInteger('legs_to_win');
            $table->unsignedTinyInteger('home_legs')->default(0);
            $table->unsignedTinyInteger('away_legs')->default(0);
            $table->foreignId('winner_id')->nullable()->constrained('players');
            $table->timestamps();
        });

        Schema::create('legs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->unsignedTinyInteger('leg_number');
            $table->foreignId('winner_id')->nullable()->constrained('players');
            $table->timestamps();
            $table->unique(['match_id', 'leg_number']);
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leg_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained();
            $table->unsignedSmallInteger('score');
            $table->unsignedTinyInteger('darts_thrown')->default(3);
            $table->unsignedTinyInteger('darts_at_double')->default(0);
            $table->boolean('is_bust')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('legs');
        Schema::dropIfExists('matches');
    }
};
