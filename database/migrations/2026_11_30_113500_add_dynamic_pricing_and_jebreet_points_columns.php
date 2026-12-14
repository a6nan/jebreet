<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courts', function (Blueprint $table) {
            if (! Schema::hasColumn('courts', 'happy_hour_discount_percent')) {
                $table->unsignedTinyInteger('happy_hour_discount_percent')->default(0)->after('weekend_price_per_hour');
            }
            if (! Schema::hasColumn('courts', 'peak_hour_surcharge_percent')) {
                $table->unsignedTinyInteger('peak_hour_surcharge_percent')->default(0)->after('happy_hour_discount_percent');
            }
        });

        if (! Schema::hasColumn('users', 'points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('points')->default(0)->after('is_active');
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'points_used')) {
                $table->unsignedInteger('points_used')->default(0)->after('discount_amount');
            }
            if (! Schema::hasColumn('bookings', 'points_discount')) {
                $table->decimal('points_discount', 12, 2)->default(0)->after('points_used');
            }
            if (! Schema::hasColumn('bookings', 'points_earned')) {
                $table->unsignedInteger('points_earned')->default(0)->after('points_discount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('bookings', 'points_used') ? 'points_used' : null,
                Schema::hasColumn('bookings', 'points_discount') ? 'points_discount' : null,
                Schema::hasColumn('bookings', 'points_earned') ? 'points_earned' : null,
            ]));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        if (Schema::hasColumn('users', 'points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('points');
            });
        }

        Schema::table('courts', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('courts', 'happy_hour_discount_percent') ? 'happy_hour_discount_percent' : null,
                Schema::hasColumn('courts', 'peak_hour_surcharge_percent') ? 'peak_hour_surcharge_percent' : null,
            ]));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
