<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'payment_screenshot_data')) {
                    $table->longText('payment_screenshot_data')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'payment_screenshot_name')) {
                    $table->string('payment_screenshot_name', 160)->nullable();
                }
            });
        }

        if (Schema::hasTable('donations')) {
            Schema::table('donations', function (Blueprint $table) {
                if (! Schema::hasColumn('donations', 'payment_screenshot_data')) {
                    $table->longText('payment_screenshot_data')->nullable();
                }
                if (! Schema::hasColumn('donations', 'payment_screenshot_name')) {
                    $table->string('payment_screenshot_name', 160)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $cols = array_filter([
                    Schema::hasColumn('bookings', 'payment_screenshot_data') ? 'payment_screenshot_data' : null,
                    Schema::hasColumn('bookings', 'payment_screenshot_name') ? 'payment_screenshot_name' : null,
                ]);
                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('donations')) {
            Schema::table('donations', function (Blueprint $table) {
                $cols = array_filter([
                    Schema::hasColumn('donations', 'payment_screenshot_data') ? 'payment_screenshot_data' : null,
                    Schema::hasColumn('donations', 'payment_screenshot_name') ? 'payment_screenshot_name' : null,
                ]);
                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
