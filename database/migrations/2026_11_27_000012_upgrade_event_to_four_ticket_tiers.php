<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('events') || !Schema::hasTable('ticket_categories')) {
            return;
        }

        $event = DB::table('events')->where('slug', 'sagar-kinare-2026')->first();
        if (!$event) {
            return;
        }

        $tiers = [
            [
                'name' => 'Platinum',
                'display_name' => 'Platinum (₹2,500)',
                'description' => 'VIP front-row seating',
                'price_paise' => 250000,
                'capacity' => 50,
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Gold',
                'display_name' => 'Gold (₹2,000)',
                'description' => 'Premium front-central seating',
                'price_paise' => 200000,
                'capacity' => 100,
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Silver',
                'display_name' => 'Silver (₹1,500)',
                'description' => 'Central seating',
                'price_paise' => 150000,
                'capacity' => 100,
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Bronze',
                'display_name' => 'Bronze (₹1,000)',
                'description' => 'General seating',
                'price_paise' => 100000,
                'capacity' => 200,
                'display_order' => 4,
                'is_active' => true,
            ],
        ];

        $now = now();
        foreach ($tiers as $attrs) {
            $exists = DB::table('ticket_categories')
                ->where('event_id', $event->id)
                ->where('name', $attrs['name'])
                ->first();

            if ($exists) {
                DB::table('ticket_categories')
                    ->where('id', $exists->id)
                    ->update(array_merge($attrs, ['updated_at' => $now]));
            } else {
                DB::table('ticket_categories')->insert(array_merge($attrs, [
                    'event_id' => $event->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        // Reversible only if no Platinum tickets exist
    }
};
