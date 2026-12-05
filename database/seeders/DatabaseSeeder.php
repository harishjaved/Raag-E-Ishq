<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventSetting;
use App\Models\TicketCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed RBAC Users (never expose default password in UI; configurable via env)
        $defaultPassword = Hash::make((string) env('SEED_STAFF_PASSWORD', 'Password123!'));

        User::updateOrCreate(
            ['email' => 'superadmin@joygivers.org'],
            [
                'name' => 'Joygivers Super Admin',
                'password' => $defaultPassword,
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@joygivers.org'],
            [
                'name' => 'Joygivers Event Manager',
                'password' => $defaultPassword,
                'role' => User::ROLE_EVENT_MANAGER,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'finance@joygivers.org'],
            [
                'name' => 'Joygivers Finance Officer',
                'password' => $defaultPassword,
                'role' => User::ROLE_FINANCE,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'gate@joygivers.org'],
            [
                'name' => 'Joygivers Gate Scanner',
                'password' => $defaultPassword,
                'role' => User::ROLE_GATE_STAFF,
                'is_active' => true,
            ]
        );

        // 2. Seed Default Event (460 physical seats; 26 locked Sofa/Row S excluded = 434 bookable)
        $event = Event::updateOrCreate(
            ['slug' => 'sagar-kinare-2026'],
            [
                'name' => 'Raag-E-Ishq',
                'description' => 'An evening celebrating timeless Hindi melodies with a live orchestra, in aid of supporting education.',
                'venue_name' => 'Chavara Hall',
                'venue_address' => 'Chavara Cultural Centre, Near South Railway Station, Kochi, Kerala',
                'event_start_at' => Carbon::create(2027, 1, 17, 19, 0, 0),
                'event_end_at' => Carbon::create(2027, 1, 17, 22, 0, 0),
                'total_capacity' => \App\Services\HallLayoutService::TOTAL_BOOKABLE_CAPACITY,
                'is_published' => false,
                'live_payments_enabled' => false,
                'hold_duration_minutes' => 30,
            ]
        );

        // 3. Upgrade any legacy Tier 1/2/3 category names and ensure 4 tiers: Platinum / Gold / Silver / Bronze (total bookable = 434)
        $legacyMap = [
            'Tier 1' => 'Platinum',
            'Tier 2' => 'Silver',
            'Tier 3' => 'Bronze',
        ];
        foreach ($legacyMap as $legacyName => $modernName) {
            $legacy = TicketCategory::where('event_id', $event->id)->where('name', $legacyName)->first();
            $modern = TicketCategory::where('event_id', $event->id)->where('name', $modernName)->first();
            if ($legacy && !$modern) {
                $legacy->update(['name' => $modernName]);
            }
        }

        $categoryDefinitions = [
            [
                'name' => 'Platinum',
                'display_name' => 'Platinum (₹2,500)',
                'description' => 'Rows N–S (Front Sofa Booked)',
                'price_paise' => 250000,
                'capacity' => \App\Services\HallLayoutService::CATEGORY_CAPACITIES['Platinum'],
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Gold',
                'display_name' => 'Gold (₹2,000)',
                'description' => 'Front-Central Seating (Rows J–M)',
                'price_paise' => 200000,
                'capacity' => \App\Services\HallLayoutService::CATEGORY_CAPACITIES['Gold'],
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Silver',
                'display_name' => 'Silver (₹1,500)',
                'description' => 'Central Seating (Rows E–I)',
                'price_paise' => 150000,
                'capacity' => \App\Services\HallLayoutService::CATEGORY_CAPACITIES['Silver'],
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Bronze',
                'display_name' => 'Bronze (₹1,000)',
                'description' => 'Auditorium Seating (Rows A–D)',
                'price_paise' => 100000,
                'capacity' => \App\Services\HallLayoutService::CATEGORY_CAPACITIES['Bronze'],
                'display_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($categoryDefinitions as $attrs) {
            TicketCategory::updateOrCreate(
                ['event_id' => $event->id, 'name' => $attrs['name']],
                $attrs
            );
        }

        app(\App\Services\HallLayoutService::class)->syncHallSeats($event->fresh());

        // 4. Seed Event Settings (30-minute hold countdown window)
        EventSetting::set('hold_duration_minutes', '30', 'Temporary seat hold window in minutes while awaiting payment');
        EventSetting::set('support_email', 'Joygivers2022@gmail.com', 'Support contact for ticket enquiries');
        EventSetting::set('support_phone', '+91 98951 26810', 'Support phone line');
        EventSetting::set('donation_target_paise', '150000000', 'Fundraising target in paise (₹15,00,000 / 15 Lakh)');
        EventSetting::set('razorpay_mode', 'test', 'Gateway mode: test or live');
        EventSetting::set('ticket_hmac_secret', 'sagar_kinare_hmac_production_key_nonce_secret_2026', 'HMAC admission QR signing secret');
    }
}
