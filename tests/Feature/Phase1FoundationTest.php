<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventSetting;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase1FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_16_system_tables_exist(): void
    {
        $tables = [
            'users',
            'password_reset_tokens',
            'sessions',
            'cache',
            'jobs',
            'events',
            'ticket_categories',
            'hall_seats',
            'contacts',
            'bookings',
            'booking_items',
            'inventory_holds',
            'payment_attempts',
            'gateway_webhook_events',
            'tickets',
            'checkins',
            'ticket_allocations',
            'refunds',
            'audit_logs',
            'event_settings',
            'email_deliveries',
            'donations',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table {$table} to exist.");
        }
    }

    public function test_default_event_and_capacity_allocations(): void
    {
        $event = Event::where('slug', 'sagar-kinare-2026')->first();
        $this->assertNotNull($event);
        $this->assertEquals(434, $event->total_capacity);
        $this->assertFalse($event->is_published);
        $this->assertFalse($event->live_payments_enabled);

        $categories = $event->categories;
        $this->assertCount(4, $categories);

        $platinum = $categories->firstWhere('name', 'Platinum');
        $gold = $categories->firstWhere('name', 'Gold');
        $silver = $categories->firstWhere('name', 'Silver');
        $bronze = $categories->firstWhere('name', 'Bronze');

        $this->assertEquals(250000, $platinum->price_paise);
        $this->assertEquals(132, $platinum->capacity);

        $this->assertEquals(200000, $gold->price_paise);
        $this->assertEquals(96, $gold->capacity);

        $this->assertEquals(150000, $silver->price_paise);
        $this->assertEquals(120, $silver->capacity);

        $this->assertEquals(100000, $bronze->price_paise);
        $this->assertEquals(86, $bronze->capacity);

        // Sum of bookable tier capacities MUST equal 434 (460 physical seats minus 26 booked Sofa + Row S reserved)
        $this->assertEquals(434, $categories->sum('capacity'));
    }

    public function test_rbac_users_and_role_permissions(): void
    {
        $superAdmin = User::where('email', 'superadmin@joygivers.org')->first();
        $manager = User::where('email', 'manager@joygivers.org')->first();
        $finance = User::where('email', 'finance@joygivers.org')->first();
        $gateStaff = User::where('email', 'gate@joygivers.org')->first();

        $this->assertNotNull($superAdmin);
        $this->assertNotNull($manager);
        $this->assertNotNull($finance);
        $this->assertNotNull($gateStaff);

        $this->assertTrue(Hash::check('Password123!', $superAdmin->password));

        // Test permissions
        $this->assertTrue($superAdmin->canAccessAdmin());
        $this->assertTrue($superAdmin->canScan());
        $this->assertTrue($superAdmin->canManageFinancials());

        $this->assertTrue($manager->canAccessAdmin());
        $this->assertTrue($manager->canScan());
        $this->assertFalse($manager->canManageFinancials());

        $this->assertTrue($finance->canAccessAdmin());
        $this->assertFalse($finance->canScan());
        $this->assertTrue($finance->canManageFinancials());

        $this->assertFalse($gateStaff->canAccessAdmin());
        $this->assertTrue($gateStaff->canScan());
        $this->assertFalse($gateStaff->canManageFinancials());
    }

    public function test_event_settings_seeded(): void
    {
        $this->assertEquals('30', EventSetting::get('hold_duration_minutes'));
        $this->assertEquals('Joygivers2022@gmail.com', EventSetting::get('support_email'));
        $this->assertEquals('+91 98951 26810', EventSetting::get('support_phone'));
        $this->assertEquals('150000000', EventSetting::get('donation_target_paise'));
        $this->assertEquals('test', EventSetting::get('razorpay_mode'));
    }
}
