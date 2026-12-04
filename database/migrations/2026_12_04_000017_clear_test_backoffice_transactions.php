<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One-time pre-launch reset: clear all test bookings, tickets, donations,
     * contacts, payment attempts, holds, and audit logs while preserving
     * staff users, event configuration, categories, and seat layout.
     */
    public function up(): void
    {
        $tablesToClear = [
            'checkins',
            'tickets',
            'refunds',
            'email_deliveries',
            'payment_attempts',
            'gateway_webhook_events',
            'inventory_holds',
            'booking_items',
            'ticket_allocations',
            'donations',
            'bookings',
            'contacts',
            'audit_logs',
        ];

        foreach ($tablesToClear as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->delete();
            }
        }
    }

    public function down(): void
    {
        // Transactional purge cannot be automatically restored
    }
};
