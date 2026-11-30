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
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('city', 80)->index();
            $table->text('address');
            $table->string('maps_url')->nullable();
            $table->time('open_time')->default('08:00:00');
            $table->time('close_time')->default('23:00:00');
            $table->json('facilities')->nullable();
            $table->text('description')->nullable();
            $table->text('reschedule_policy')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->boolean('allow_reschedule')->default(true);
            $table->unsignedInteger('reschedule_deadline_hours')->default(24);
            $table->boolean('allow_cancellation')->default(true);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
