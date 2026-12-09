<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\HallSeat;
use App\Models\InventoryHold;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\HallLayoutService;
use App\Services\InventoryService;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TheatreSeatingSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;
    protected TicketCategory $platinum;
    protected TicketCategory $gold;
    protected TicketCategory $silver;
    protected TicketCategory $bronze;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->event = Event::where('slug', 'sagar-kinare-2026')->firstOrFail();
        $this->platinum = $this->event->categories()->where('name', 'Platinum')->firstOrFail();
        $this->gold = $this->event->categories()->where('name', 'Gold')->firstOrFail();
        $this->silver = $this->event->categories()->where('name', 'Silver')->firstOrFail();
        $this->bronze = $this->event->categories()->where('name', 'Bronze')->firstOrFail();
    }

    public function test_chavara_hall_seats_and_reserved_locks_match_specification(): void
    {
        $seats = HallSeat::where('event_id', $this->event->id)->get();
        $this->assertCount(460, $seats);

        $reserved = $seats->where('is_reserved', true)->pluck('seat_code')->sort()->values()->all();
        $expectedReserved = collect(HallLayoutService::RESERVED_SEAT_CODES)->sort()->values()->all();
        $this->assertEquals($expectedReserved, $reserved);
        $this->assertCount(26, $reserved);

        // Per-category physical vs bookable seats
        $this->assertEquals(158, $seats->where('ticket_category_id', $this->platinum->id)->count());
        $this->assertEquals(132, $seats->where('ticket_category_id', $this->platinum->id)->where('is_reserved', false)->count());
        $this->assertEquals(96, $seats->where('ticket_category_id', $this->gold->id)->count());
        $this->assertEquals(96, $seats->where('ticket_category_id', $this->gold->id)->where('is_reserved', false)->count());
        $this->assertEquals(120, $seats->where('ticket_category_id', $this->silver->id)->count());
        $this->assertEquals(120, $seats->where('ticket_category_id', $this->silver->id)->where('is_reserved', false)->count());
        $this->assertEquals(86, $seats->where('ticket_category_id', $this->bronze->id)->count());
        $this->assertEquals(86, $seats->where('ticket_category_id', $this->bronze->id)->where('is_reserved', false)->count());

        // Row A is symmetrical: 7 left (A1–A7) and 7 right (A8–A14)
        $rowALeft = $seats->where('row_label', 'A')->where('side', 'LEFT')->pluck('seat_code')->values()->all();
        $rowARight = $seats->where('row_label', 'A')->where('side', 'RIGHT')->pluck('seat_code')->values()->all();
        $this->assertCount(7, $rowALeft);
        $this->assertCount(7, $rowARight);
        $this->assertContains('A7', $rowALeft);
        $this->assertContains('A8', $rowARight);

        // Public /event renders separated mobile hero media + desktop full-bleed backdrop + structured below-hero editorial statement + interactive theatre seat map
        $response = $this->get('/event');
        $response->assertOk();
        $response->assertSee('hero-stage-royal.jpg');
        $response->assertSee('id="hero_stage_media"', false);
        $response->assertSee('id="hero_editorial_band"', false);
        $response->assertSeeInOrder([
            'id="event_hero_section"',
            '</section>',
            'id="hero_editorial_band"',
            'An evening celebrating timeless Hindi melodies with',
        ], false);
        $response->assertSee('w-full aspect-[16/9]', false);
        $response->assertSee('md:absolute md:inset-0 z-0 opacity-100', false);
        $response->assertSee('Booking Time: 9:00 AM &ndash; 9:00 PM IST', false);
        $response->assertSee('data-seat-code="SOFA-1"', false);
        $response->assertSee('data-seat-code="SOFA-5"', false);
        $response->assertSee('data-seat-code="S7"', false);
        $response->assertSee('Front Sofa — Fully Booked');
        $response->assertDontSee('Chavara Auditorium &bull; Rows A&ndash;S + VIP Sofa', false);
        $response->assertSee('LANDING &bull; CROSS AISLE', false);
        $response->assertSee('.seat-tier-platinum.is-selected', false);
        $response->assertSee('.seat-tier-gold.is-selected', false);
        $response->assertSee('.seat-tier-silver.is-selected', false);
        $response->assertSee('.seat-tier-bronze.is-selected', false);

        // Top nav Reserve Seats links go directly to #tickets (seat map section), headings match booking flow, responsive map, row letters & Silver metallic palette render
        $response->assertSee('Joygivers Presents');
        $response->assertSee('href="#tickets"', false);
        $response->assertSee('booking-time-loop', false);
        $response->assertSee('bookingTimeMarquee', false);
        $response->assertSee('auditorium-map-stage', false);
        $response->assertSee('seat-row-label-left', false);
        $response->assertSee('seat-row-label-right', false);
        $response->assertSee('setSeatMapWing', false);
        $response->assertSee('&larr; EXIT WAY', false);
        $response->assertSee('EXIT WAY &rarr;', false);
        $response->assertSee('bg-[#991B1B]/95', false);
        $response->assertDontSee('Live Orchestra');
        $response->assertDontSee('Timeless Classics');
        $response->assertSee('artist-singer-1.jpg');
        $response->assertSee('artist-singer-2.jpg');
        $response->assertSee('artist-singer-3.jpg');
        $response->assertSee('Male Singer');
        $response->assertSee('Female Singer');
        $response->assertDontSee('Lead Vocals &amp; Harmonium', false);
        $response->assertDontSee('Lead Vocals &amp; Classics', false);
        $response->assertSee('Kuldeep Sagar');
        $response->assertSee('Namratha Othayoth');
        $response->assertSee('Josu');
        $response->assertSee('Hexon');
        $response->assertSee('Jobin');
        $response->assertSee('Rajat Behera');
        $response->assertSee('Sanwin Jenil');
        $response->assertDontSee('Sanvin Jenil');
        $response->assertSee('Yani');
        $response->assertSee('Nikhil');
        $response->assertSee('Roshan');
        $response->assertSee('Denil');
        $response->assertSee('Anoop');
        $response->assertSee('Rhythm Pad');
        $response->assertSee('Bass Guitar');
        $response->assertSee('Tabla');
        $response->assertSee('Harmonium');
        $response->assertDontSee('Main Singer 01');
        $response->assertDontSee('Main Singer 02');
        $response->assertDontSee('Musician 01');
        $response->assertSee('artist-musician-guitar.jpg');
        $response->assertSee('artist-musician-keyboard.jpg');
        $response->assertSee('artist-musician-dholak.jpg');
        $response->assertSee('artist-musician-flute.jpg');
        $response->assertSee('artist-musician-sitar.jpg');
        $response->assertSee('artist-musician-rhythmpad.jpg');
        $response->assertSee('artist-musician-bass.jpg');
        $response->assertSee('artist-musician-tabla.jpg');
        $response->assertSee('artist-musician-harmonium.jpg');
        $response->assertSee('id="ensemble-stage"', false);
        $response->assertSee('<span>Silver</span>', false);
        $response->assertDontSee('Silver (Green)');
        $response->assertDontSee('id="teaser-video"', false);
        $response->assertDontSee('Music for Education');
        $response->assertDontSee('>Artist<', false);
        $response->assertDontSee('data-preset-btn="1000"', false);
        $response->assertDontSee('data-preset-btn="10000"', false);
        $response->assertDontSee('Venue &amp; Official Contact', false);
        $response->assertDontSee('Row S seats 7&ndash;18', false);
        $response->assertSeeInOrder([
            'id="tickets"',
            'Reserve Your Seats',
            'id="auditorium_seat_map"',
            'id="register"',
            'Confirm Your Booking',
        ], false);
    }

    public function test_public_reservations_follow_the_daily_ist_booking_window(): void
    {
        Mail::fake();
        $booking = [
            'full_name' => 'Booking Hours Tester',
            'email' => 'booking-hours@example.com',
            'phone' => '9876501234',
            'ticket_category_id' => $this->gold->id,
            'quantity' => 1,
            'seat_codes' => ['J1'],
            'privacy_consent' => true,
        ];

        foreach (['08:59:59' => 'today', '21:00:00' => 'tomorrow'] as $time => $day) {
            $this->travelTo(Carbon::parse("2026-12-09 {$time}", 'Asia/Kolkata'));
            $message = "Booking is restricted. You can book from 9:00 AM IST {$day}.";

            $this->get('/event')->assertOk()->assertSee($message);
            $this->getJson(route('event.seats-status'))
                ->assertOk()
                ->assertJsonPath('booking_window.open', false)
                ->assertJsonPath('booking_window.message', $message);
            $this->postJson('/register', $booking)
                ->assertForbidden()
                ->assertJsonPath('message', $message)
                ->assertJsonPath('booking_window.open', false);
            $this->post('/register', $booking)->assertRedirect(route('event.show') . '#register');
        }

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('inventory_holds', 0);
        Mail::assertNothingSent();

        foreach (['09:00:00' => 'J1', '20:59:59' => 'J2'] as $time => $seat) {
            $this->travelTo(Carbon::parse("2026-12-09 {$time}", 'Asia/Kolkata'));

            $this->getJson(route('event.seats-status'))
                ->assertOk()
                ->assertJsonPath('booking_window.open', true);
            $this->postJson('/register', array_replace($booking, ['seat_codes' => [$seat]]))
                ->assertCreated()
                ->assertJsonPath('status', 'success');
        }
    }

    public function test_guest_can_select_specific_seats_hold_lock_prevents_double_booking_and_releases_on_expiry(): void
    {
        Queue::fake();

        $res = $this->postJson('/register', [
            'full_name' => 'Aarav Nair',
            'email' => 'aarav.seats@example.com',
            'phone' => '9876512345',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->platinum->id,
                    'quantity' => 2,
                    'seat_codes' => ['S1', 'S19'],
                ],
                [
                    'ticket_category_id' => $this->gold->id,
                    'quantity' => 1,
                    'seat_codes' => ['M1'],
                ],
            ],
        ]);

        $res->assertCreated();
        $booking = Booking::with(['items', 'inventoryHolds'])
            ->where('booking_reference', $res->json('booking_reference'))
            ->firstOrFail();

        $this->assertEquals(700000, $booking->total_amount_paise); // 2 x 2500 + 1 x 2000 = 7000 INR

        $platinumItem = $booking->items->firstWhere('ticket_category_id', $this->platinum->id);
        $this->assertEquals(['S1', 'S19'], $platinumItem->seat_codes);

        // Concurrent guest tries to book S19 -> must be rejected cleanly
        $conflictRes = $this->postJson('/register', [
            'full_name' => 'Other Guest',
            'email' => 'other@example.com',
            'phone' => '9876599999',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->platinum->id,
                    'quantity' => 1,
                    'seat_codes' => ['S19'],
                ],
            ],
        ]);
        $conflictRes->assertStatus(422);

        // Simulate hold expiry -> S19 becomes bookable again
        InventoryHold::where('booking_id', $booking->id)->update(['expires_at' => Carbon::now()->subMinute()]);
        app(InventoryService::class)->releaseExpiredHolds();

        $retryRes = $this->postJson('/register', [
            'full_name' => 'Other Guest',
            'email' => 'other@example.com',
            'phone' => '9876599999',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->platinum->id,
                    'quantity' => 1,
                    'seat_codes' => ['S19'],
                ],
            ],
        ]);
        $retryRes->assertCreated();
    }

    public function test_reserved_seats_and_category_mismatch_tampering_are_strictly_blocked(): void
    {
        foreach (['SOFA-1', 'SOFA-5', 'SOFA-14', 'S7', 'S10', 'S18'] as $idx => $reservedCode) {
            $resp = $this->postJson('/register', [
                'full_name' => 'Bypass Attempt',
                'email' => "bypass{$idx}@example.com",
                'phone' => '987650000' . ($idx % 10),
                'attending' => 'yes',
                'privacy_consent' => 1,
                'items' => [
                    [
                        'ticket_category_id' => $this->platinum->id,
                        'quantity' => 1,
                        'seat_codes' => [$reservedCode],
                    ],
                ],
            ]);
            $resp->assertStatus(422);
        }

        // Row R (Platinum), Row K (Gold), and Row E (Silver) have zero reserved blocks and are bookable
        $openRowsResp = $this->postJson('/register', [
            'full_name' => 'Open Rows Guest',
            'email' => 'openrows@example.com',
            'phone' => '9876541111',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->platinum->id,
                    'quantity' => 2,
                    'seat_codes' => ['R10', 'N15'],
                ],
                [
                    'ticket_category_id' => $this->gold->id,
                    'quantity' => 1,
                    'seat_codes' => ['K10'],
                ],
                [
                    'ticket_category_id' => $this->silver->id,
                    'quantity' => 1,
                    'seat_codes' => ['E10'],
                ],
            ],
        ]);
        $openRowsResp->assertCreated();

        // Price-tier spoofing: try booking Platinum seat S1 under Bronze price
        $spoofResp = $this->postJson('/register', [
            'full_name' => 'Price Spoofer',
            'email' => 'spoofer@example.com',
            'phone' => '9876540000',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->bronze->id,
                    'quantity' => 1,
                    'seat_codes' => ['S1'],
                ],
            ],
        ]);
        $spoofResp->assertStatus(422);
    }

    public function test_confirmed_tickets_and_short_pass_urls_preserve_assigned_seat_numbers(): void
    {
        Queue::fake();

        $res = $this->postJson('/register', [
            'full_name' => 'Divya Krishnan',
            'email' => 'divya@example.com',
            'phone' => '9847112233',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->platinum->id,
                    'quantity' => 2,
                    'seat_codes' => ['S1', 'S24'],
                ],
            ],
        ]);
        $res->assertCreated();

        $booking = Booking::where('booking_reference', $res->json('booking_reference'))->firstOrFail();
        $financeOfficer = User::where('role', User::ROLE_FINANCE)->firstOrFail();
        $gateStaff = User::where('role', User::ROLE_GATE_STAFF)->firstOrFail();

        $this->actingAs($financeOfficer)
            ->post(route('admin.bookings.confirm-payment', $booking->id))
            ->assertRedirect();

        $booking->refresh();
        $tickets = $booking->tickets()->orderBy('id')->get();
        $this->assertCount(2, $tickets);
        $this->assertEquals('S1', $tickets[0]->seat_code);
        $this->assertEquals('S24', $tickets[1]->seat_code);

        // Confirmed pass page displays assigned seat numbers
        $this->get(route('booking.confirmed', $booking->booking_reference))
            ->assertOk()
            ->assertSee('S1')
            ->assertSee('S24');

        // Compact signed /p/{token} pass link preserves seat codes too
        $ticketService = app(TicketService::class);
        $shortUrl = $ticketService->buildSignedPassUrl($booking);
        $this->get($shortUrl)
            ->assertOk()
            ->assertSee('S1')
            ->assertSee('S24');

        // Gate scanner verify returns seat_code in payload
        $sig = $ticketService->generateHmacSignature($tickets[0]);
        $this->actingAs($gateStaff)->postJson('/staff/scan/verify', [
            'uuid' => $tickets[0]->qr_uuid,
            'signature' => $sig,
        ])->assertOk()->assertJson([
            'result' => 'GREEN_VALID',
            'seat_code' => 'S1',
        ]);
    }

    public function test_seat_booking_limit_enforces_maximum_10_seats_per_reservation(): void
    {
        Queue::fake();

        $elevenSeats = ['B1', 'B2', 'B3', 'B4', 'B5', 'B6', 'B7', 'B8', 'B9', 'B10', 'B11'];

        $overLimit = $this->postJson('/register', [
            'full_name' => 'Too Many Seats',
            'email' => 'eleven@example.com',
            'phone' => '9876543211',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->bronze->id,
                    'quantity' => 11,
                    'seat_codes' => $elevenSeats,
                ],
            ],
        ]);
        $overLimit->assertStatus(422);

        $tenSeats = array_slice($elevenSeats, 0, 10);
        $validLimit = $this->postJson('/register', [
            'full_name' => 'Ten Seats Max',
            'email' => 'ten@example.com',
            'phone' => '9876543212',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                [
                    'ticket_category_id' => $this->bronze->id,
                    'quantity' => 10,
                    'seat_codes' => $tenSeats,
                ],
            ],
        ]);
        $validLimit->assertCreated();
    }
}
