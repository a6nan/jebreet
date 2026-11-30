<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('court_id')->constrained('courts')->cascadeOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 25);
            $table->string('customer_email', 150);
            $table->date('booking_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration_hours')->default(1);
            $table->decimal('subtotal_price', 12, 2);
            $table->string('voucher_code', 30)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->enum('payment_type', ['full', 'dp'])->default('full');
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->enum('payment_status', ['unpaid', 'dp_paid', 'paid', 'expired', 'failed'])->default('unpaid')->index();
            $table->enum('booking_status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending')->index();
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_proof')->nullable();
            $table->unsignedTinyInteger('reschedule_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
