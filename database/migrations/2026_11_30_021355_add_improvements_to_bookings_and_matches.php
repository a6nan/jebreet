<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->json('addons')->nullable()->after('subtotal_price');
            $table->decimal('addons_total', 12, 2)->default(0)->after('addons');
            $table->timestamp('payment_expires_at')->nullable()->after('payment_status');
            $table->string('duitku_reference', 100)->nullable()->after('payment_proof');
            $table->text('payment_url')->nullable()->after('duitku_reference');
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->foreignId('venue_id')->nullable()->after('booking_id')->constrained('venues')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['addons', 'addons_total', 'payment_expires_at', 'duitku_reference', 'payment_url']);
        });
        Schema::table('matches', function (Blueprint $table) {
            $table->dropConstrainedForeignId('venue_id');
        });
    }
};
