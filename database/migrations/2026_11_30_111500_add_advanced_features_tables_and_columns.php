<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sport_categories')) {
            Schema::create('sport_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80);
                $table->string('slug', 100)->unique();
                $table->string('icon', 100)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('role');
            });
        }

        if (! Schema::hasColumn('venues', 'gallery')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->json('gallery')->nullable()->after('image');
            });
        }

        if (! Schema::hasTable('court_blocks')) {
            Schema::create('court_blocks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('court_id')->constrained('courts')->cascadeOnDelete();
                $table->date('block_date')->index();
                $table->time('start_time');
                $table->time('end_time');
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('bookings', 'midtrans_order_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('midtrans_order_id', 50)->nullable()->after('booking_code');
            });
        }

        if (! Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('title', 150);
                $table->text('message');
                $table->string('link')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');

        if (Schema::hasColumn('bookings', 'midtrans_order_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('midtrans_order_id');
            });
        }

        Schema::dropIfExists('court_blocks');

        if (Schema::hasColumn('venues', 'gallery')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->dropColumn('gallery');
            });
        }

        if (Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        Schema::dropIfExists('sport_categories');
    }
};
