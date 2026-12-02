<?php

use App\Models\Event;
use App\Services\HallLayoutService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hall_seats')) {
            Schema::create('hall_seats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->foreignId('ticket_category_id')->constrained('ticket_categories')->cascadeOnDelete();
                $table->string('seat_code', 24);
                $table->string('seat_type', 16)->default('REGULAR');
                $table->string('row_label', 12);
                $table->unsignedSmallInteger('seat_number');
                $table->string('side', 10);
                $table->unsignedSmallInteger('display_order');
                $table->boolean('is_reserved')->default(false)->index();
                $table->timestamps();

                $table->unique(['event_id', 'seat_code']);
                $table->index(['event_id', 'ticket_category_id', 'is_reserved']);
            });
        }

        if (Schema::hasTable('booking_items') && !Schema::hasColumn('booking_items', 'seat_codes')) {
            Schema::table('booking_items', function (Blueprint $table) {
                $table->json('seat_codes')->nullable()->after('subtotal_paise');
            });
        }

        if (Schema::hasTable('inventory_holds') && !Schema::hasColumn('inventory_holds', 'seat_codes')) {
            Schema::table('inventory_holds', function (Blueprint $table) {
                $table->json('seat_codes')->nullable()->after('quantity');
            });
        }

        if (Schema::hasTable('tickets') && !Schema::hasColumn('tickets', 'seat_code')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->string('seat_code', 24)->nullable()->after('ticket_number')->index();
            });
        }

        if (Schema::hasTable('events') && Schema::hasTable('ticket_categories')) {
            $event = Event::where('slug', 'sagar-kinare-2026')->first();
            if ($event) {
                $now = now();
                $event->update(['total_capacity' => HallLayoutService::TOTAL_BOOKABLE_CAPACITY]);

                $tiers = [
                    [
                        'name' => 'Platinum',
                        'display_name' => 'Platinum (₹2,500)',
                        'description' => 'VIP Front Sofa & Row S',
                        'price_paise' => 250000,
                        'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Platinum'],
                        'display_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'name' => 'Gold',
                        'display_name' => 'Gold (₹2,000)',
                        'description' => 'Front-Central Seating (Rows O–R)',
                        'price_paise' => 200000,
                        'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Gold'],
                        'display_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'name' => 'Silver',
                        'display_name' => 'Silver (₹1,500)',
                        'description' => 'Central Seating (Rows K–N)',
                        'price_paise' => 150000,
                        'capacity' => HallLayoutService::CATEGORY_CAPACITIES['Silver'],
                        'display_order' => 3,
                        'is_active' => true,
                    ],
                    [
                        'name' => 'Bronze',
                        'display_name' => 'Bronze (₹1,000)',
                        'description' => 'Auditorium Seating (Rows A–J)',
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

                app(HallLayoutService::class)->syncHallSeats($event->fresh());
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tickets') && Schema::hasColumn('tickets', 'seat_code')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropColumn('seat_code');
            });
        }

        if (Schema::hasTable('inventory_holds') && Schema::hasColumn('inventory_holds', 'seat_codes')) {
            Schema::table('inventory_holds', function (Blueprint $table) {
                $table->dropColumn('seat_codes');
            });
        }

        if (Schema::hasTable('booking_items') && Schema::hasColumn('booking_items', 'seat_codes')) {
            Schema::table('booking_items', function (Blueprint $table) {
                $table->dropColumn('seat_codes');
            });
        }

        Schema::dropIfExists('hall_seats');
    }
};
