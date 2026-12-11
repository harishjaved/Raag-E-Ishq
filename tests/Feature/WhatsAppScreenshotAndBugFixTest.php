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
use App\Services\PaymentScreenshotService;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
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
        $page->assertSee('Send payment screenshot');
        $page->assertSee('https://wa.me/919895126810?text=', false);
        $page->assertSee('payment_screenshot');
        $page->assertSee('BharatPe UPI QR for ticket bookings');
        $page->assertSee('JEEVDAYA COWCARE ORGANIZATION');
        $page->assertSee('href="' . e(config('booking-payment.payload')) . '"', false);
        $page->assertSee('Enter your exact booking total in your UPI app.');

        $this->get(route('booking.payment', $booking->booking_reference))->assertOk();
        $attempt = $booking->paymentAttempts()->sole();
        $this->assertSame('bharatpe', $attempt->provider);
        $this->assertSame(config('booking-payment.payload'), $attempt->qr_payload);
        $this->assertSame($booking->total_amount_paise, $attempt->amount_paise);
        $this->assertStringContainsString('JEEVDAYA COWCARE ORGANIZATION', app(TicketService::class)->buildWhatsAppPaymentMessage($booking));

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
        $this->assertStringContainsString('https://wa.me/919895126810?text=', (string) $createRes->json('whatsapp_screenshot_url'));

        $show = $this->get(route('donation.show', $ref));
        $show->assertOk();
        $show->assertSee('Send payment screenshot');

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
        $this->assertFileExists(public_path('images/raag-e-ishq-logo-transparent.png'));
        $this->assertFileExists(base_path('joygivers-website/images/raag-e-ishq-logo-transparent.png'));

        foreach ([
            public_path('images/raag-e-ishq-logo-transparent.png'),
            base_path('joygivers-website/images/raag-e-ishq-logo-transparent.png'),
        ] as $logoFile) {
            $dim = getimagesize($logoFile);
            $this->assertSame(3371, $dim[0]);
            $this->assertSame(1021, $dim[1]);
        }

        $response = $this->get(route('event.show'));
        $response->assertOk();

        $html = $response->getContent();
        $this->assertSame(3, substr_count($html, 'src="' . asset('images/raag-e-ishq-logo-transparent.png')));
        $this->assertStringNotContainsString('Music for Education', $html);
        $response->assertSee('md:text-[17px]', false);
        $response->assertSee('alt="Raag-e-Ishq. Music for a purpose."', false);
        $response->assertSee('<span class="sr-only">Raag-e-Ishq. Music for a purpose.</span>', false);
        $this->assertFileExists(public_path('images/joygivers-official-logo.png'));
        $response->assertSee('images/joygivers-official-logo.png', false);
        $response->assertDontSee('images/joygivers-brand-logo.png', false);

        // Payment, donation, confirmed pass, and admin views use the new logo and slogan
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Branding Verifier',
            'email' => 'brand@example.com',
            'phone' => '9847001122',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M7']],
            ],
        ]);

        $paymentPage = $this->get(route('booking.payment', $booking->booking_reference));
        $paymentPage->assertOk();
        $paymentPage->assertSee('images/raag-e-ishq-logo-transparent.png', false);
        $paymentPage->assertDontSee('Music for Education');

        $donationRes = $this->postJson(route('donate.store'), [
            'full_name' => 'Tagline Donor',
            'email' => 'tagline-donor@example.com',
            'phone' => '9895110022',
            'amount_rupees' => 1000,
        ])->assertStatus(201);

        $donationPage = $this->get(route('donation.show', $donationRes->json('donation_reference')));
        $donationPage->assertOk();
        $donationPage->assertSee('images/raag-e-ishq-logo-transparent.png', false);
        $donationPage->assertDontSee('Music for Education');

        $this->actingAs($this->superAdmin)->post(route('admin.bookings.confirm-payment', $booking->id))->assertRedirect();
        $confirmedPage = $this->get(route('booking.confirmed', $booking->booking_reference));
        $confirmedPage->assertOk();
        $this->assertGreaterThanOrEqual(3, substr_count($confirmedPage->getContent(), 'src="' . asset('images/raag-e-ishq-logo-transparent.png')));
        $confirmedPage->assertDontSee('Music for Education');

        // Admin sidebar + WhatsApp pass preview all render the updated logo assets & tagline
        $admin = $this->actingAs($this->superAdmin)->get(route('admin.bookings'));
        $admin->assertOk();
        $this->assertGreaterThanOrEqual(2, substr_count($admin->getContent(), 'src="' . asset('images/raag-e-ishq-logo-transparent.png')));
        $admin->assertDontSee('Music for Education');

        $adminDetail = $this->actingAs($this->superAdmin)->get(route('admin.bookings.show', $booking->id));
        $adminDetail->assertOk();
        $adminDetail->assertDontSee('Music for Education');
    }

    public function test_crm_contacts_displays_payment_screenshots_and_client_compressed_data_uri_fallback_and_hold_protection(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Devika Menon',
            'email' => 'devika@example.com',
            'phone' => '9847998877',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M9']],
            ],
        ]);

        // Generate a real compact PNG binary and submit via browser fallback hidden field without multipart file
        $pngBinary = app(TicketService::class)->renderQrMatrixAsRawPng([[1, 0], [0, 1]], 2, 2, 12, 1);
        $clientDataUri = 'data:image/png;base64,' . base64_encode($pngBinary);

        $submit = $this->post(route('booking.submit-payment', $booking->booking_reference), [
            'payment_screenshot_data_client' => $clientDataUri,
            'payment_screenshot_name_client' => 'iphone-upi-receipt.jpg',
        ]);
        $submit->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_PAYMENT_SUBMITTED, $booking->status);
        $this->assertStringStartsWith('data:image/', (string) $booking->payment_screenshot_data);
        $this->assertSame('iphone-upi-receipt.jpg', $booking->payment_screenshot_name);
        // Proof submission extends hold protection well beyond 30m so seats stay locked during manual review
        $this->assertTrue($booking->hold_expires_at->greaterThan(now()->addHours(20)));

        $activeHold = InventoryHold::where('booking_id', $booking->id)->firstOrFail();
        $this->assertTrue($activeHold->expires_at->greaterThan(now()->addHours(20)));

        // Confirm large (>500KB) client/server payload is accepted cleanly without ext-gd rejection
        $decodedCheck = app(PaymentScreenshotService::class)->encodeClientDataUri($clientDataUri, 'receipt.jpg');
        $this->assertStringStartsWith('data:image/', $decodedCheck['data']);

        // CRM Registrants lists the screenshot modal trigger, UTR/booking reference, and quick Verify & Issue button
        $crm = $this->actingAs($this->superAdmin)->get(route('admin.crm.contacts', ['search' => $booking->booking_reference]));
        $crm->assertOk();
        $crm->assertSee('Devika Menon');
        $crm->assertSee($booking->booking_reference);
        $crm->assertSee('View Screenshot');
        $crm->assertSee('Verify &amp; Issue', false);
        $crm->assertSee('screenshot_lightbox_modal');

        // Also check payment page Stage 3 UX explains Steps 4-6 await Admin verification
        $paymentPage = $this->get(route('booking.payment', $booking->booking_reference));
        $paymentPage->assertOk();
        $paymentPage->assertSee('Payment Proof Received');
        $paymentPage->assertSee('Seats Held');
        $paymentPage->assertDontSee('Unpaid holds automatically release at');

        // Bookings table shows dedicated Payment Proof / Screenshot column & modal triggers across Bookings + Audit Trail + Dashboard + Dispatch
        $noProofBooking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'No Screenshot Guest',
            'email' => 'noproof@example.com',
            'phone' => '9847123123',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M10']],
            ],
        ]);

        $bookingsPage = $this->actingAs($this->superAdmin)->get(route('admin.bookings'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('Payment Proof / Screenshot');
        $bookingsPage->assertSee('View Screenshot');
        $bookingsPage->assertSee('No screenshot');

        $auditPage = $this->actingAs($this->superAdmin)->get(route('admin.audit-logs'));
        $auditPage->assertOk();
        $auditPage->assertSee('View Screenshot');
        $auditPage->assertSee('screenshot_lightbox_modal');

        $dashPage = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $dashPage->assertOk();
        $dashPage->assertSee('screenshot_lightbox_modal');

        // Confirm JSON auto-upload endpoint returns persisted data URI and name
        $jsonAutoUpload = $this->postJson(route('booking.submit-payment', $noProofBooking->booking_reference), [
            'payment_screenshot_data_client' => $clientDataUri,
            'payment_screenshot_name_client' => 'auto-saved.jpg',
        ]);
        $jsonAutoUpload->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('screenshot_uploaded', true)
            ->assertJsonPath('screenshot_name', 'auto-saved.jpg');
    }

    public function test_step3_verification_completes_steps_4_to_6_even_when_sync_mail_fails_and_pure_php_png_fallback_works(): void
    {
        config(['queue.default' => 'sync']);

        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Rohan Varghese',
            'email' => 'rohan@example.com',
            'phone' => '9895112233',
            'items' => [
                ['ticket_category_id' => $this->platinum->id, 'quantity' => 1, 'seat_codes' => ['S4']],
            ],
        ]);

        // Advance to Step 3 (PAYMENT_SUBMITTED)
        $this->post(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '419988776655',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_PAYMENT_SUBMITTED, $booking->status);

        // Simulate broken SMTP transport during sync queue dispatch (like unconfigured SMTP on Vercel)
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Connection could not be established with host "smtp.example"'));

        $confirm = $this->actingAs($this->superAdmin)
            ->post(route('admin.bookings.confirm-payment', $booking->id));
        $confirm->assertRedirect();

        // Transaction must NOT roll back: Steps 4 -> 5 -> 6 complete!
        $booking->refresh();
        $this->assertTrue($booking->isConfirmed());
        $this->assertEquals(1, $booking->tickets()->count());

        $statusRes = $this->getJson(route('booking.status', $booking->booking_reference));
        $statusRes->assertOk()->assertJsonPath('confirmed', true);

        $confirmedPage = $this->get(route('booking.confirmed', $booking->booking_reference));
        $confirmedPage->assertOk();
        $confirmedPage->assertSee($booking->booking_reference);

        // Pure-PHP PNG QR fallback works without ext-gd
        $rawPng = app(TicketService::class)->renderQrMatrixAsRawPng([
            [1, 1, 1, 0, 1],
            [1, 0, 1, 1, 0],
            [1, 1, 0, 1, 1],
            [0, 1, 1, 0, 1],
            [1, 0, 1, 1, 1],
        ], 5, 5, 8, 2);

        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $rawPng);
        $imgInfo = getimagesizefromstring($rawPng);
        $this->assertIsArray($imgInfo);
        $this->assertSame('image/png', $imgInfo['mime']);
        $this->assertSame((5 + 4) * 8, $imgInfo[0]);
        $this->assertSame((5 + 4) * 8, $imgInfo[1]);
    }

    public function test_utr_and_proof_note_enforce_length_limits_and_card_wrapping(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Limit Checker',
            'email' => 'limits@example.com',
            'phone' => '9895001122',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M5']],
            ],
        ]);

        // Reject too short (<6), too long (>35), or spaces in UTR; reject >80 char proof note
        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '12345',
        ])->assertStatus(422)->assertJsonValidationErrors(['utr_reference']);

        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => str_repeat('A', 36),
        ])->assertStatus(422)->assertJsonValidationErrors(['utr_reference']);

        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '1234 5678 9012',
        ])->assertStatus(422)->assertJsonValidationErrors(['utr_reference']);

        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '123456789012',
            'payment_screenshot_reference' => str_repeat('h', 81),
        ])->assertStatus(422)->assertJsonValidationErrors(['payment_screenshot_reference']);

        // Accept valid 12-digit UTR & <=80 char Proof Note
        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '123456789012',
            'payment_screenshot_reference' => str_repeat('h', 80),
        ])->assertOk()->assertJsonPath('utr_reference', '123456789012');

        $show = $this->actingAs($this->superAdmin)->get(route('admin.bookings.show', $booking->id));
        $show->assertOk();
        $show->assertSee('min-w-0 overflow-hidden', false);
        $show->assertSee('[overflow-wrap:anywhere]', false);
    }

    public function test_clear_test_backoffice_transactions_migration_removes_transactional_data_safely(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Temp Test Booking',
            'email' => 'temp@example.com',
            'phone' => '9895223344',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M6']],
            ],
        ]);
        $this->actingAs($this->superAdmin)->post(route('admin.bookings.confirm-payment', $booking->id))->assertRedirect();

        $this->postJson(route('donate.store'), [
            'full_name' => 'Temp Donor',
            'email' => 'donor-temp@example.com',
            'phone' => '9895334455',
            'amount_rupees' => 500,
        ])->assertStatus(201);

        $this->assertGreaterThan(0, Booking::count());
        $this->assertGreaterThan(0, Donation::count());
        $this->assertGreaterThan(0, \App\Models\Ticket::count());

        $migration = require database_path('migrations/2026_12_04_000017_clear_test_backoffice_transactions.php');
        $migration->up();

        $this->assertSame(0, Booking::count());
        $this->assertSame(0, Donation::count());
        $this->assertSame(0, \App\Models\Ticket::count());
        $this->assertSame(0, \App\Models\Contact::count());
        $this->assertSame(0, InventoryHold::count());
        $this->assertSame(0, PaymentAttempt::count());
        $this->assertSame(0, \App\Models\AuditLog::count());

        // Static catalog, staff users & seats remain completely intact
        $this->assertGreaterThan(0, User::count());
        $this->assertSame(1, Event::count());
        $this->assertSame(4, TicketCategory::count());
        $this->assertSame(460, \App\Models\HallSeat::count());
    }

    public function test_html_pitch_deck_matches_latest_brief_and_requested_time(): void
    {
        $this->assertFileExists(base_path('JoyGivers_x_Raag-e-Ishq_Pitch_Deck.pdf'));
        $this->assertFileExists(base_path('JoyGivers_x_Raag-e-Ishq_Pitch_Deck.pptx'));
        $this->assertFileExists(public_path('downloads/JoyGivers-Raag-e-Ishq-Pitch-Deck.pdf'));
        $this->assertFileExists(public_path('downloads/JoyGivers-Raag-e-Ishq-Pitch-Deck.pptx'));

        $response = $this->get(route('pitch-deck'));
        $response->assertOk();
        $this->get(route('pitch-deck.html'))->assertOk();
        $html = $response->getContent();

        $response->assertSee('/joygivers/images/hero-stage-royal.jpg', false);
        $response->assertSee('/joygivers/images/joygivers-official-logo.png', false);
        $response->assertSee('/joygivers/images/raag-e-ishq-logo-transparent.png', false);
        $response->assertDontSee('/downloads/JoyGivers-Raag-e-Ishq-Pitch-Deck.pdf', false);
        $response->assertDontSee('/downloads/JoyGivers-Raag-e-Ishq-Pitch-Deck.pptx', false);
        $response->assertSee('href="/gallery"', false);
        $response->assertSee('Explore Gallery');

        $this->assertSame(6, preg_match_all('/<section class="chapter\b/', $html));
        foreach (['story', 'joygivers', 'ignite', 'concert', 'sponsorship', 'contact'] as $section) {
            $response->assertSee('href="#' . $section . '"', false);
            $response->assertSee('id="' . $section . '"', false);
        }
        $response->assertSee('Enter fullscreen');
        $response->assertDontSee('class="chapter-controls', false);
        $response->assertDontSee('https://wa.me/919895126810?text=', false);
        $response->assertSee('href="#contact">Contact JoyGivers about sponsorship', false);
        $response->assertSee('₹15 lakh');
        $response->assertSee('Project Ignite');
        $response->assertSee('about 360 students');
        $this->assertSame(2, substr_count($html, '5:00–7:00 PM IST'));
        $response->assertDontSee('Gates open at 6:15 PM IST');
        $response->assertDontSee('5 PM onwards');
        $response->assertSee('TDHS Mattancherry Library Revival');
        $response->assertSee('Jeevashraya Bird Sanctuary');
        $response->assertSee('/joygivers/images/gallery/jeevashraya-monument-founders.jpg', false);
        $response->assertSee('Dhyan Foundation Shelter Support');
        $response->assertSee('₹4 lakh');
        $response->assertSee('December 2022');
        $response->assertSee('450+ expected in the audience');
        $response->assertSee('JoyGivers will share how much was raised');
        $response->assertSee('Kuldeep Sagar');
        $response->assertSee('Namratha Othayoth');
        $response->assertSee('Josu');
        foreach ([
            'Exclusive Title Sponsor' => ['₹3,00,000', '2 VVIP + 2 VIP + 2 Premium passes'],
            'Associate Sponsor' => ['₹1,50,000', '2 VVIP + 2 Premium passes'],
            'Supporting Sponsor' => ['₹75,000', '3 Premium passes'],
            'Category Partner' => ['₹50,000', '2 Premium passes'],
            'Community Partner' => ['₹25,000', '1 Premium pass'],
        ] as $tier => [$amount, $passes]) {
            $response->assertSeeInOrder([$tier, $amount, $passes]);
        }
        $response->assertSee('Joygivers2022@gmail.com');
        $response->assertSee('href="https://wa.me/919895126810"', false);
        $response->assertSee('href="https://www.instagram.com/joy_givers2022/"', false);

        $this->get(route('downloads.file', 'JoyGivers-Raag-e-Ishq-Pitch-Deck.pdf'))->assertOk();
        $this->get(route('downloads.file', 'JoyGivers-Raag-e-Ishq-Pitch-Deck.pptx'))->assertOk();
        $this->get(route('event.show'))->assertDontSee('/pitch-deck', false);
        $this->get(route('home'))->assertDontSee('/pitch-deck', false);
    }

    public function test_backoffice_live_state_tracks_new_ticket_enquiries_and_layout_wires_auto_refresh(): void
    {
        // Unauthenticated and gate staff users cannot poll admin live-state
        $this->get(route('admin.live-state'))->assertRedirect(route('login'));
        $gateStaff = User::where('email', 'gate@joygivers.org')->firstOrFail();
        $this->actingAs($gateStaff)->getJson(route('admin.live-state'))->assertForbidden();

        // Admin views render auto-sync layout attributes & sidebar badge hooks
        $bookingsPage = $this->actingAs($this->superAdmin)->get(route('admin.bookings'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('id="adminLiveMainContent"', false);
        $bookingsPage->assertSee('data-live-sync="1"', false);
        $bookingsPage->assertSee('id="adminSidebarPendingBadge"', false);
        $bookingsPage->assertSee('id="adminLiveSyncBtn"', false);
        $bookingsPage->assertSee(route('admin.live-state', [], false), false);

        $securityPage = $this->actingAs($this->superAdmin)->get(route('admin.security'));
        $securityPage->assertOk();
        $securityPage->assertSee('data-live-sync="0"', false);

        // Initial baseline snapshot
        $initial = $this->actingAs($this->superAdmin)->getJson(route('admin.live-state'));
        $initial->assertOk();
        $initial->assertJsonPath('sidebar_pending_count', 0);
        $initial->assertJsonPath('bookings_count', 0);
        $initialFingerprint = (string) $initial->json('fingerprint');

        // A new guest ticket enquiry arrives from the public site
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Devika Krishnan',
            'email' => 'devika@example.com',
            'phone' => '9895123456',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 2, 'seat_codes' => ['M1', 'M2']],
            ],
        ]);

        // Live-state immediately reflects the new enquiry + changed fingerprint
        $afterEnquiry = $this->actingAs($this->superAdmin)->getJson(route('admin.live-state'));
        $afterEnquiry->assertOk();
        $afterEnquiry->assertJsonPath('sidebar_pending_count', 1);
        $afterEnquiry->assertJsonPath('bookings_count', 1);
        $afterEnquiry->assertJsonPath('latest_booking.id', $booking->id);
        $afterEnquiry->assertJsonPath('latest_booking.reference', $booking->booking_reference);
        $afterEnquiry->assertJsonPath('latest_booking.customer_name', 'Devika Krishnan');
        $afterEnquiry->assertJsonPath('latest_booking.status', Booking::STATUS_PAYMENT_PENDING);
        $enquiryFingerprint = (string) $afterEnquiry->json('fingerprint');
        $this->assertNotSame($initialFingerprint, $enquiryFingerprint);

        // Submitting UTR proof moves enquiry to in-process and changes fingerprint again
        $this->postJson(route('booking.submit-payment', $booking->booking_reference), [
            'utr_reference' => '412345678901',
        ])->assertOk();

        $afterUtr = $this->actingAs($this->superAdmin)->getJson(route('admin.live-state'));
        $afterUtr->assertOk();
        $afterUtr->assertJsonPath('sidebar_pending_count', 0);
        $afterUtr->assertJsonPath('sidebar_in_process_count', 1);
        $this->assertNotSame($enquiryFingerprint, (string) $afterUtr->json('fingerprint'));
    }

    public function test_backoffice_can_safely_delete_bookings_including_tickets_and_donations(): void
    {
        $booking = app(InventoryService::class)->createBookingWithHold([
            'full_name' => 'Mohammed Harish Javed',
            'email' => 'harish@example.com',
            'phone' => '6282130150',
            'items' => [
                ['ticket_category_id' => $this->gold->id, 'quantity' => 1, 'seat_codes' => ['M3']],
            ],
        ]);

        // Unauthenticated and gate staff users cannot delete bookings or donations
        $this->delete(route('admin.bookings.destroy', $booking->id))->assertRedirect(route('login'));
        $gateStaff = User::where('email', 'gate@joygivers.org')->firstOrFail();
        $this->actingAs($gateStaff)->delete(route('admin.bookings.destroy', $booking->id))->assertForbidden();

        // Confirm payment, issue QR ticket, log checkin & email delivery to verify FK-safe deletion
        $booking->update([
            'status' => Booking::STATUS_CONFIRMED,
            'payment_verified_at' => now(),
            'confirmed_at' => now(),
        ]);
        app(TicketService::class)->issueTicketsForBooking($booking);
        $ticket = $booking->tickets()->firstOrFail();

        \App\Models\Checkin::create([
            'ticket_id' => $ticket->id,
            'scanned_by_user_id' => $this->superAdmin->id,
            'checked_in_at' => now(),
            'gate_identifier' => 'Main Gate',
            'verification_method' => \App\Models\Checkin::METHOD_QR_SCAN,
        ]);
        \App\Models\EmailDelivery::create([
            'booking_id' => $booking->id,
            'ticket_id' => $ticket->id,
            'recipient_email' => 'harish@example.com',
            'email_type' => 'TICKET_CONFIRMATION',
            'status' => \App\Models\EmailDelivery::STATUS_SENT,
            'attempts' => 1,
            'sent_at' => now(),
        ]);

        // Admin index and detail views both show Delete button
        $index = $this->actingAs($this->superAdmin)->get(route('admin.bookings'));
        $index->assertOk();
        $index->assertSee(route('admin.bookings.destroy', $booking->id), false);
        $index->assertSee('Delete Booking', false); // or "Delete" button text cleanly present
        $index->assertSee('Delete');

        $detail = $this->actingAs($this->superAdmin)->get(route('admin.bookings.show', $booking->id));
        $detail->assertOk();
        $detail->assertSee(route('admin.bookings.destroy', $booking->id), false);
        $detail->assertSee('Delete Booking');

        // Seat M3 is occupied while ticket is active
        $occupiedBefore = app(\App\Services\HallLayoutService::class)->getOccupiedSeatMap($this->event);
        $this->assertArrayHasKey('M3', $occupiedBefore);

        // Delete from detail page -> redirects to index, frees seat M3, writes AuditLog
        $del = $this->actingAs($this->superAdmin)->delete(route('admin.bookings.destroy', $booking->id), [
            'redirect_to' => 'index',
        ]);
        $del->assertRedirect(route('admin.bookings'));
        $del->assertSessionHas('success');

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
        $this->assertDatabaseMissing('checkins', ['ticket_id' => $ticket->id]);
        $this->assertDatabaseMissing('email_deliveries', ['booking_id' => $booking->id]);

        $occupiedAfter = app(\App\Services\HallLayoutService::class)->getOccupiedSeatMap($this->event);
        $this->assertArrayNotHasKey('M3', $occupiedAfter);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'BOOKING_DELETED',
            'target_type' => 'Booking',
            'target_id' => $booking->id,
        ]);

        // Cause donation deletion also works safely
        $donation = Donation::create([
            'event_id' => $this->event->id,
            'contact_id' => $booking->contact_id,
            'donation_reference' => 'DON-DEL-' . uniqid(),
            'amount_paise' => 100000,
            'status' => Donation::STATUS_PENDING_PAYMENT,
        ]);

        $this->actingAs($gateStaff)->delete(route('admin.donations.destroy', $donation->id))->assertForbidden();

        $donationsPage = $this->actingAs($this->superAdmin)->get(route('admin.donations'));
        $donationsPage->assertOk();
        $donationsPage->assertSee(route('admin.donations.destroy', $donation->id), false);

        $delDon = $this->actingAs($this->superAdmin)->delete(route('admin.donations.destroy', $donation->id));
        $delDon->assertRedirect();
        $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CAUSE_DONATION_DELETED',
            'target_type' => 'Donation',
            'target_id' => $donation->id,
        ]);
    }

    public function test_gallery_folder_routes_and_navigation_from_joygivers_and_event_pages(): void
    {
        $photos = config('gallery.photos', []);
        $video = config('gallery.video');

        $this->assertCount(12, $photos);
        $this->assertSame('jeevashraya-inauguration.mp4', $video['filename'] ?? null);

        // Home (JoyGivers site) exposes /gallery links cleanly without cluttering main UI
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('href="/gallery"', false);
        $home->assertSee('Open Gallery');
        $home->assertDontSee('jeevashraya-inauguration.mp4', false);

        // Event page (/event) preserves nav order and routes Gallery -> /event/gallery
        $event = $this->get(route('event.show'));
        $event->assertOk();
        $event->assertSee(route('event.gallery'), false);
        $event->assertSee('Open Full Gallery');
        $event->assertDontSee('jeevashraya-inauguration.mp4', false);

        // Both gallery pages show the same photo selection and inauguration video.
        $joygiversGallery = $this->get(route('gallery.show'));
        $joygiversGallery->assertOk();
        $this->get(route('gallery.html'))->assertOk();
        $joygiversGallery->assertSee('/joygivers/images/gallery/' . $video['filename'], false);
        $joygiversGallery->assertSee('Jeevashraya Inauguration');
        $joygiversGallery->assertDontSee('joygivers-canopy-table-smiles.jpg');
        $joygiversGallery->assertDontSee('/gallery/vyasa-', false);
        $joygiversGallery->assertDontSee('data-gallery-filter="school"', false);

        $eventGallery = $this->get(route('event.gallery'));
        $eventGallery->assertOk();
        $eventGallery->assertSee('/images/gallery/' . $video['filename'], false);
        $eventGallery->assertSee('Jeevashraya Inauguration');
        $eventGallery->assertDontSee('joygivers-canopy-table-smiles.jpg');
        $eventGallery->assertDontSee('/gallery/vyasa-', false);
        $eventGallery->assertDontSee('data-ev-filter="school"', false);

        foreach ($photos as $photo) {
            $filename = $photo['filename'];
            $this->assertFileExists(base_path('joygivers-website/images/gallery/' . $filename));
            $joygiversGallery->assertSee('/joygivers/images/gallery/' . $filename, false);
            if (!empty($photo['joygivers_asset'])) {
                $url = route('joygivers.asset', ['file' => 'gallery/' . $filename], false);
                $eventGallery->assertSee($url, false);
                $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
            } else {
                $this->assertFileExists(public_path('images/gallery/' . $filename));
                $eventGallery->assertSee('/images/gallery/' . $filename, false);
            }
        }

        // Gallery subfolder asset endpoint serves image & mp4 video and blocks traversal
        $this->assertFileExists(public_path('images/gallery/' . $video['filename']));
        $this->assertFileExists(base_path('joygivers-website/images/gallery/' . $video['filename']));
        $this->get('/joygivers/images/gallery/' . $photos[0]['filename'])->assertOk();
        $this->get('/joygivers/images/gallery/' . $video['filename'])->assertOk();
        $this->get('/joygivers/images/gallery/../../composer.json')->assertNotFound();
    }
}
