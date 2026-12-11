<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('refund_status', 20)->nullable()->index()->after('payment_status');
            $table->decimal('refund_amount', 12, 2)->nullable()->after('refund_status');
            $table->string('refund_bank_name', 60)->nullable()->after('refund_amount');
            $table->string('refund_account_number', 50)->nullable()->after('refund_bank_name');
            $table->string('refund_account_holder', 100)->nullable()->after('refund_account_number');
            $table->text('refund_reason')->nullable()->after('refund_account_holder');
            $table->string('refund_proof')->nullable()->after('refund_reason');
            $table->text('refund_admin_note')->nullable()->after('refund_proof');
            $table->timestamp('refund_requested_at')->nullable()->after('refund_admin_note');
            $table->timestamp('refund_processed_at')->nullable()->after('refund_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'refund_status',
                'refund_amount',
                'refund_bank_name',
                'refund_account_number',
                'refund_account_holder',
                'refund_reason',
                'refund_proof',
                'refund_admin_note',
                'refund_requested_at',
                'refund_processed_at',
            ]);
        });
    }
};
