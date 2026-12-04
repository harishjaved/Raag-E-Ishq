<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Donation;
use App\Models\Event;
use App\Models\InventoryHold;
use App\Models\PaymentAttempt;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WhatsAppScreenshotAndBugFixTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;
    protected TicketCategory $platinum;
    protected TicketCategory $gold;
    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->event = Event::where('slug', 'sagar-kinare-2026')->firstOrFail();
        $this->platinum = $this->event->categories()->where('name', 'Platinum')->firstOrFail();
        $this->gold = $this->event->categories()->where('name', 'Gold')->firstOrFail();
        $this->superAdmin = User::where('email', 'superadmin@joygivers.org')->firstOrFail();
    }

    public function test_payment_page_includes_whatsapp_screenshot_link_and_accepts_image_upload(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Aarav Nair',
            'email' => 'aarav@example.com',
            'phone' => '9876543211',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 2, 'seat_codes' => ['M1', 'M2']],
            ],
        ]);

        $page = $this->get(route('booking.payment', $booking->booking_reference));
        $page->assertOk();
        $page->assertSee('Send Payment Screenshot on WhatsApp');
        $page->assertSee('https://wa.me/917736606506?text=', false);
        $page->assertSee('payment_screenshot');

        $fakePng = UploadedFile::fake()->image('gpay-receipt.png', 1400, 900);
        $submit = $this->post(route('booking.submit-payment', $booking->booking_reference), [
            'payment_screenshot' => $fakePng,
            'payment_screenshot_reference' => 'Sent via GPay screenshot upload',
        ]);
        $submit->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_PAYMENT_SUBMITTED, $booking->status);
        $this->assertNotEmpty($booking->utr_reference);
        $this->assertStringStartsWith('SCREENSHOT-', $booking->utr_reference);
        $this->assertStringStartsWith('data:image/jpeg;base64,', (string) $booking->payment_screenshot_data);
        $this->assertSame('gpay-receipt.png', $booking->payment_screenshot_name);
        $this->assertArrayNotHasKey('payment_screenshot_data', $booking->toArray());

        // Admin views show & lightbox trigger
        $adminIndex = $this->actingAs($this->superAdmin)->get(route('admin.bookings'));
        $adminIndex->assertOk();
        $adminIndex->assertSee('View Screenshot');
        $adminIndex->assertSee('screenshot_lightbox_modal');

        $adminShow = $this->actingAs($this->superAdmin)->get(route('admin.bookings.show', $booking->id));
        $adminShow->assertOk();
        $adminShow->assertSee('View Payment Screenshot');
    }

    public function test_donation_supports_whatsapp_screenshot_link_and_image_upload(): void
    {
        $createRes = $this->postJson(route('donate.store'), [
            'full_name' => 'Maya Jacob',
            'email' => 'maya@example.com',
            'phone' => '9895123456',
            'amount_rupees' => 5000,
        ]);
        $createRes->assertStatus(201);
        $createRes->assertJsonPath('status', 'success');
        $ref = $createRes->json('donation_reference');
        $this->assertStringContainsString('https://wa.me/917736606506?text=', (string) $createRes->json('whatsapp_screenshot_url'));

        $show = $this->get(route('donation.show', $ref));
        $show->assertOk();
        $show->assertSee('Send Screenshot on WhatsApp');

        $fakeImg = UploadedFile::fake()->image('donation-upi.png', 1000, 1200);
        $uploadRes = $this->postJson(route('donation.submit-payment', $ref), [
            'utr_reference' => '512345678901',
            'payment_screenshot' => $fakeImg,
        ]);
        $uploadRes->assertOk();
        $uploadRes->assertJsonPath('has_screenshot', true);
        $uploadRes->assertJsonPath('utr_reference', '512345678901');

        $donation = Donation::where('donation_reference', $ref)->firstOrFail();
        $this->assertStringStartsWith('data:image/jpeg;base64,', (string) $donation->payment_screenshot_data);
        $this->assertArrayNotHasKey('payment_screenshot_data', $donation->toArray());

        $adminDonations = $this->actingAs($this->superAdmin)->get(route('admin.donations'));
        $adminDonations->assertOk();
        $adminDonations->assertSee('View Screenshot');
    }

    public function test_live_seats_status_endpoint_and_multi_seat_contention_accuracy(): void
    {
        $initial = $this->getJson(route('event.seats-status'));
        $initial->assertOk();
        $initial->assertJsonPath('seat_statuses.M3', 'AVAILABLE');
        $initial->assertJsonPath('seat_statuses.S7', 'RESERVED');
        $initial->assertJsonPath('seat_statuses.SOFA-1', 'BOOKED');
        $startGlobal = (int) $initial->json('global_remaining');

        $firstBooking = $this->postJson(route('register.store'), [
            'full_name' => 'Guest One',
            'email' => 'guest1@example.com',
            'phone' => '9811111111',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 2, 'seat_codes' => ['M3', 'M4']],
            ],
            'privacy_consent' => '1',
        ]);
        $firstBooking->assertStatus(201);

        $secondBookingSameSeat = $this->postJson(route('register.store'), [
            'full_name' => 'Guest Two',
            'email' => 'guest2@example.com',
            'phone' => '9822222222',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M4']],
            ],
            'privacy_consent' => '1',
        ]);
        $secondBookingSameSeat->assertStatus(422);

        $thirdBookingAdjacentSeat = $this->postJson(route('register.store'), [
            'full_name' => 'Guest Three',
            'email' => 'guest3@example.com',
            'phone' => '9833333333',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M5']],
            ],
            'privacy_consent' => '1',
        ]);
        $thirdBookingAdjacentSeat->assertStatus(201);

        $after = $this->getJson(route('event.seats-status'));
        $after->assertOk();
        $after->assertJsonPath('seat_statuses.M3', 'HELD');
        $after->assertJsonPath('seat_statuses.M4', 'HELD');
        $after->assertJsonPath('seat_statuses.M5', 'HELD');
        $this->assertSame($startGlobal - 3, (int) $after->json('global_remaining'));
    }

    public function test_admin_payment_reconcile_reports_sales_and_dispatch_fixes(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Reconcile Tester',
            'email' => 'reconcile@example.com',
            'phone' => '9844444444',
            'items' => [
                ['ticket_category_id' => $this->platinum->id, 'quantity' => 1, 'seat_codes' => ['S1']],
            ],
        ]);

        $attempt = PaymentAttempt::create([
            'booking_id' => $booking->id,
            'provider' => 'upi',
            'provider_payment_id' => 'UTR-RECON-999',
            'amount_paise' => $booking->total_amount_paise,
            'currency' => 'INR',
            'method' => 'upi',
            'status' => PaymentAttempt::STATUS_RECONCILIATION_REQUIRED,
        ]);

        $paymentsIndex = $this->actingAs($this->superAdmin)->get(route('admin.payments'));
        $paymentsIndex->assertOk();
        $paymentsIndex->assertSee('name="resolution_action"', false);

        $reconcileRes = $this->actingAs($this->superAdmin)->post(route('admin.payments.reconcile', $attempt->id), [
            'resolution_action' => 'FORCE_CONFIRM',
            'notes' => 'Matched HDFC bank statement batch #771.',
        ]);
        $reconcileRes->assertRedirect();

        $booking->refresh();
        $attempt->refresh();
        $this->assertEquals(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertEquals(PaymentAttempt::STATUS_CAPTURED, $attempt->status);
        $this->assertNotNull($booking->verified_by_user_id);
        $this->assertDatabaseHas('inventory_holds', [
            'booking_id' => $booking->id,
            'status' => InventoryHold::STATUS_CONVERTED,
        ]);
        $this->assertGreaterThanOrEqual(1, $booking->tickets()->count());

        $salesReport = $this->actingAs($this->superAdmin)->get(route('admin.reports.sales'));
        $salesReport->assertOk();
        $salesReport->assertSee('Platinum (₹2,500), Gold (₹2,000), Silver (₹1,500), and Bronze (₹1,000)');

        $dispatchPage = $this->actingAs($this->superAdmin)->get(route('admin.dispatch'));
        $dispatchPage->assertOk();
        $dispatchPage->assertSee('Seat S1');
    }

    public function test_event_page_uses_raag_e_ishq_logo_across_hero_card_and_footer(): void
    {
        $this->assertFileExists(public_path('images/raag-e-ishq-logo.png'));
        $this->assertFileExists(public_path('images/raag-e-ishq-logo-dark.png'));

        $response = $this->get(route('event.show'));
        $response->assertOk();

        $html = $response->getContent();
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'images/raag-e-ishq-logo.png'));
        $this->assertSame(1, substr_count($html, 'images/raag-e-ishq-logo-dark.png'));
        $response->assertSee('alt="Raag-e-ishq"', false);
        $response->assertSee('alt="Raag-E-Ishq"', false);
    }
}
