<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('sport_type', 50)->index();
            $table->string('title', 120);
            $table->enum('match_type', ['sparring', 'open_play'])->default('open_play');
            $table->enum('skill_level', ['all', 'beginner', 'intermediate', 'competitive'])->default('all');
            $table->date('match_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('max_players');
            $table->decimal('cost_per_person', 12, 2)->default(0);
            $table->enum('status', ['open', 'full', 'completed', 'cancelled'])->default('open')->index();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};