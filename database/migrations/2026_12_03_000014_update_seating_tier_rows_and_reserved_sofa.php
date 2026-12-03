<?php

use App\Models\Event;
use App\Services\HallLayoutService;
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

        $event = Event::where('slug', 'sagar-kinare-2026')->first();
        if (!$event) {
            return;
        }

        $now = now();
        $event->update(['total_capacity' => HallLayoutService::TOTAL_BOOKABLE_CAPACITY]);

        $tiers = [
            [
                'name' => 'Platinum',
                'display_name' => 'Platinum (₹2,500)',
                'description' => 'Rows N–S (Front Sofa Booked)',
                'price_paise' => 250000,
                'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Platinum'],
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Gold',
                'display_name' => 'Gold (₹2,000)',
                'description' => 'Front-Central Seating (Rows J–M)',
                'price_paise' => 200000,
                'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Gold'],
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Silver',
                'display_name' => 'Silver (₹1,500)',
                'description' => 'Central Seating (Rows E–I)',
                'price_paise' => 150000,
                'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Silver'],
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Bronze',
                'display_name' => 'Bronze (₹1,000)',
                'description' => 'Auditorium Seating (Rows A–D)',
                'price_paise' => 100000,
                'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Bronze'],
                'display_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($tiers as $attrs) {
            DB::table('ticket_categories')
                ->where('event_id', $event->id)
                ->where('name', $attrs['name'])
                ->update(array_merge($attrs, ['updated_at' => $now]));
        }

        if (Schema::hasTable('hall_seats')) {
            app(HallLayoutService::class)->syncHallSeats($event->fresh());
        }
    }

    public function down(): void
    {
        // Reversible via re-seeding
    }
};
