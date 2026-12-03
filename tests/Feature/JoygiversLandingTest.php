<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoygiversLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_joygivers_standalone_files_and_assets_exist(): void
    {
        $this->assertFileExists(base_path('joygivers-website/index.html'));
        $this->assertFileExists(base_path('joygivers-website/images/joygivers-logo.jpg'));
        $this->assertFileExists(base_path('joygivers-website/images/joygivers-brand-logo.png'));
        $this->assertFileExists(public_path('images/joygivers-brand-logo.png'));
        $this->assertFileExists(base_path('joygivers-website/images/joygivers-icon.jpg'));
        $this->assertFileExists(base_path('joygivers-website/images/programme-instruments.jpg'));
        $this->assertFileExists(public_path('images/programme-instruments.jpg'));
        $this->assertFileExists(base_path('joygivers-website/images/kuldeep-sagar-stage.jpg'));
        $this->assertFileExists(base_path('joygivers-website/images/raag-e-ishq-hero.jpg'));

        $this->get('/joygivers/images/joygivers-logo.jpg')->assertOk();
        $this->get('/joygivers/images/joygivers-brand-logo.png')->assertOk();
        $this->get('/joygivers/images/joygivers-icon.jpg')->assertOk();
        $this->get('/joygivers/images/programme-instruments.jpg')->assertOk();
        $this->get('/joygivers/images/kuldeep-sagar-stage.jpg')->assertOk();
        $this->get('/joygivers/images/raag-e-ishq-hero.jpg')->assertOk();

        // Guard against directory traversal
        $this->get('/joygivers/images/..%2Findex.html')->assertNotFound();
    }

    public function test_root_renders_joygivers_concert_hero_about_section_and_clean_copy(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        // Restored 8s Auto-Sliding Hero Banner + Interactive 3D Coverflow Story Deck with Supporting Education slogan
        $response->assertSee('hero-carousel');
        $response->assertSee('SLIDE_INTERVAL_MS = 8000', false);
        $response->assertSee('width 8000ms linear', false);
        $response->assertSee('>About</a>', false);
        $response->assertDontSee('>About JoyGivers</a>', false);
        $response->assertSee('01. Supporting Education');
        $response->assertSee('02. Kuldeep Sagar');
        $response->assertSee('03. Raag-E-Ishq');
        $response->assertSee('Supporting Education');
        $response->assertSee('joygivers-3d-stage');
        $response->assertSee('Interactive 3D Story Deck');
        $response->assertSee('Music, Compassion &amp; Supporting Education in Motion', false);
        $response->assertSee('Joygivers Presents:');
        $response->assertSee('Raag-E-Ishq');
        $response->assertSee('Kuldeep Sagar');
        $response->assertSee('17th January 2027');
        $response->assertSee('7:00 PM IST');
        $response->assertSee('Chavara Hall, Kochi');
        $response->assertSee('Reserve Your Seats');
        $response->assertSee('Support the Cause');
        $response->assertSee('programme-instruments.jpg');
        $response->assertSee('joygivers-brand-logo.png');
        $response->assertDontSee('width="952"', false);
        $response->assertDontSee('#121318', false);
        $response->assertSee('#3B0A14', false);
        $response->assertSee('#D4AF37', false);
        $response->assertSee('#FAF6F0', false);
        $response->assertDontSee('#64E818', false);

        // About JoyGivers exact copy & supporting education wording
        $response->assertSee('About JoyGivers');
        $response->assertSee('Founded in 2020, JoyGivers is a collective of ten women united by a shared passion for giving back to society and creating meaningful change.');
        $response->assertSee('JoyMakers, a youth initiative designed to introduce young minds to community service, social responsibility and the joy of giving.');
        $response->assertSee('At JoyGivers, we believe that even small acts of kindness, when driven by collective purpose, can create a lasting impact.');
        $response->assertSee('supporting education', false);

        // Old stats, 3 initiative cards & "girl education" references remain absent
        $response->assertDontSee('1,200+');
        $response->assertDontSee('Girls Educated');
        $response->assertDontSee('Partner Schools');
        $response->assertDontSee('Intimate Hall Seats');
        $response->assertDontSee('Digital Literacy Kits');
        $response->assertDontSee('Mentorship & Books');
        $response->assertDontSee('covers 1 term kit');
        $response->assertDontSee('Bridging the STEM divide');
        $response->assertDontSee('girl education', false);
        $response->assertDontSee("girls' education", false);
        $response->assertDontSee('girls’ education', false);
        $response->assertDontSee('3D Showcase');
        $response->assertDontSee('Pause 3D Deck');

        // Separate Raag-E-Ishq Page Links, Instagram & Tier Names
        $response->assertSee(route('event.show', [], false), false);
        $response->assertSee('@joy_givers2022');
        $response->assertSee('https://www.instagram.com/joy_givers2022/', false);
        $response->assertSee('Gold');
        $response->assertSee('Silver');
        $response->assertSee('Bronze');
        $response->assertSee('&#8377;2,500', false);
        $response->assertSee('&#8377;1,500', false);
        $response->assertSee('&#8377;1,000', false);

        // Legacy /joygivers URL redirects cleanly to root (/)
        $this->get('/joygivers')->assertRedirect(route('home'));
    }

    public function test_unified_raag_e_ishq_landing_page_renders_updated_hero_and_copy_on_event(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/event');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        // 1. Header Navigation (Home, The Event, The Cause, Tickets, Gallery, Contact + Instagram)
        $response->assertSee('Joygivers');
        $response->assertSee('href="' . route('home') . '"', false);
        $response->assertSee('>Home<', false);
        $response->assertSee('>The Event<', false);
        $response->assertDontSee('>Artist<', false);
        $response->assertDontSee('>Artists<', false);
        $response->assertSee('>The Cause<', false);
        $response->assertSee('>Tickets<', false);
        $response->assertSee('>Gallery<', false);
        $response->assertDontSee('>FAQs<', false);
        $response->assertSee('>Contact<', false);
        $response->assertSee('id="gallery"', false);

        // 2-3. Exact Reference Picture Split Hero, Photos, Kugile Display Font & Subtitle (no HUD pause buttons, no Kuldeep Sagar)
        $this->assertTrue(file_exists(public_path('fonts/Kugile_Demo.ttf')));
        $this->assertTrue(file_exists(public_path('images/hero-stage-royal.jpg')));
        $response->assertSee('Kugile_Demo.ttf');
        $response->assertSee("'Kugile'", false);
        $response->assertSee('hero-stage-royal.jpg');
        $response->assertSee('hero-stage-blue.jpg');
        $response->assertSee('cause-classroom-group.jpg');
        $response->assertDontSee('schedule-bollywood-melodies.jpg');
        $response->assertDontSee('3D Hall View');
        $response->assertDontSee('Replay Doors');
        $response->assertDontSee('Pause 3D');
        $response->assertDontSee('Featured Vocalist');
        $response->assertDontSee('Watch &rarr;', false);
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
        $response->assertDontSee('Main Singer 01');
        $response->assertDontSee('Main Singer 02');
        $response->assertDontSee('Musician 01');
        $response->assertSee('Presents');
        $response->assertSee('Raag-e-ishq');
        $response->assertSee('Music for Education');
        $response->assertDontSee('An Evening of Music');
        $response->assertSee('Raag-E-Ishq');
        $response->assertSee('17th January 2027');
        $response->assertSee('7:00 PM IST');
        $response->assertSee('Chavara Hall, Kochi');
        $response->assertSee('Reserve Your Seats');
        $response->assertSee('Support the Cause');
        $response->assertDontSee('Music, purpose and community');
        $response->assertSee('3 Main Singers &amp; 9 Live Musicians', false);

        // 4. Aesthetic Band Triptych & 3+9 Ensemble (Evening Schedule & 4-pillar cards removed)
        $response->assertSee('A Musical Journey Through Timeless Hindi Melodies');
        $response->assertSee('>Collection<', false);
        $response->assertDontSee('>Repertoire<', false);
        $response->assertSee('band-card-frontline.jpg');
        $response->assertSee('band-card-rhythm.jpg');
        $response->assertSee('band-card-ensemble.jpg');
        $response->assertDontSee('How the Night Runs');
        $response->assertDontSee('id="teaser-video"', false);
        $response->assertDontSee('Soulful Bollywood &amp; Retro Hindi Melodies', false);
        $response->assertDontSee('Watch Melody Session');
        $response->assertDontSee('Unplugged Ghazal Live with Kuldeep Sagar');
        $response->assertDontSee('Alaap Music Academy, Chennai');
        $response->assertSee('orbit_fan_stage');

        // 5. Vyasa Vidyalaya Science Lab Cause Section (4 sub-cards & stats removed)
        $response->assertSee('One evening for you.');
        $response->assertSee('A brighter tomorrow through education.');
        $response->assertSee('Science Lab for Vyasa Vidyalaya');
        $response->assertDontSee('Transparent Proceeds Allocation');
        $response->assertDontSee('Education Support');
        $response->assertDontSee('girl education', false);
        $response->assertDontSee("girls' education", false);
        $response->assertDontSee('girls’ education', false);

        // 6. 4-Tier Ticketing (Platinum ₹2,500, Gold ₹2,000, Silver ₹1,500, Bronze ₹1,000) & Interactive Theatre Map
        $response->assertSee('Platinum');
        $response->assertSee('Gold');
        $response->assertSee('Silver');
        $response->assertSee('Bronze');
        $response->assertSee('VIP Front Sofa &amp; Row S', false);
        $response->assertSee('Front-Central Seating (Rows O–R)');
        $response->assertSee('₹2,500');
        $response->assertSee('₹2,000');
        $response->assertSee('₹1,500');
        $response->assertSee('₹1,000');
        $response->assertSee('Booking Time: 9:00 AM &ndash; 9:00 PM IST', false);
        $response->assertSee('auditorium_seat_map', false);
        $response->assertSee('data-seat-code="SOFA-1"', false);
        $response->assertSee('data-seat-code="SOFA-5"', false);
        $response->assertSee('data-seat-code="S10"', false);
        $response->assertSee('data-seat-code="R10"', false);
        $response->assertSee('data-seat-code="K10"', false);
        $response->assertSee('data-seat-code="N10"', false);
        $response->assertSee('data-seat-code="A14"', false);
        $response->assertDontSee('₹2,500.00');
        $response->assertDontSee('450 seats available');
        $response->assertSee('Request Reservation');

        // 7. Standalone Donate Module, 3D Silk Wave Hero, Grand Music Party About Us & Sponsors on /event
        $response->assertSee('silk-wave-wrapper');
        $response->assertSee('silk-wave-canvas');
        $response->assertSee('₹2,500');
        $response->assertSee('₹5,000');
        $response->assertSee('Custom');
        $response->assertDontSee('data-preset-btn="1000"', false);
        $response->assertDontSee('data-preset-btn="10000"', false);
        $response->assertDontSee('₹10,000');
        $response->assertSee('id="about-us"', false);
        $response->assertSee('Grand Music Party Night');
        $response->assertSee('Grand Live Music Party');
        $response->assertSee('Join the Music Party');
        $response->assertDontSee('Founded in 2020, JoyGivers is a collective of ten women');
        $response->assertSee('Email ID:');
        $response->assertSee('Contact No:');
        $response->assertSee('Social Media:');
        $response->assertSee('@joy_givers2022');
        $response->assertSee('https://www.instagram.com/joy_givers2022/', false);
        $response->assertSee('Concert Partners &amp; Sponsors', false);
        $response->assertSee('images/chavara-cultural-logo.png', false);
        $response->assertSee('images/joygivers-sponsor-logo.png', false);
        $this->assertFileExists(public_path('images/chavara-cultural-logo.png'));
        $this->assertFileExists(public_path('images/joygivers-sponsor-logo.png'));
        $response->assertSee('data-numeric-phone', false);
        $response->assertSee('inputmode="numeric"', false);
        $response->assertSee('bindNumericPhoneInputs', false);
        $response->assertSee(route('event.calendar'), false);
    }

    public function test_inline_json_booking_submission_creates_real_booking(): void
    {
        $this->seed(DatabaseSeeder::class);

        $category = \App\Models\TicketCategory::orderBy('display_order')->firstOrFail();

        $response = $this->postJson('/register', [
            'full_name' => 'Meera Nair',
            'email' => 'meera@example.com',
            'phone' => '9876543210',
            'ticket_category_id' => $category->id,
            'quantity' => 2,
            'attending' => 'yes',
            'privacy_consent' => 1,
        ]);

        $response->assertCreated();
        $response->assertJsonStructure([
            'status',
            'booking_reference',
            'total_amount_paise',
            'is_attending',
            'payment_url',
            'message',
        ]);

        $this->assertDatabaseHas('bookings', [
            'booking_reference' => $response->json('booking_reference'),
            'total_amount_paise' => $category->price_paise * 2,
        ]);
    }

    public function test_raag_e_ishq_ticketing_page_at_event_route_remains_intact(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/event');

        $response->assertOk();
        $response->assertSee('Raag-E-Ishq');
        $response->assertSee('Request Reservation');
        $response->assertSee('tier_selector_grid');
        $response->assertSee('auditorium_seat_map');
        $response->assertSee(route('home'));
    }

    public function test_guest_can_book_multiple_ticket_categories_in_a_single_reservation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $platinum = \App\Models\TicketCategory::where('name', 'Platinum')->firstOrFail();
        $gold = \App\Models\TicketCategory::where('name', 'Gold')->firstOrFail();
        $silver = \App\Models\TicketCategory::where('name', 'Silver')->firstOrFail();
        $bronze = \App\Models\TicketCategory::where('name', 'Bronze')->firstOrFail();

        $expectedTotalPaise = ($platinum->price_paise * 1) + ($gold->price_paise * 1) + ($silver->price_paise * 2) + ($bronze->price_paise * 3);

        $response = $this->postJson('/register', [
            'full_name' => 'Rohan Menon',
            'email' => 'rohan@example.com',
            'phone' => '9876501234',
            'attending' => 'yes',
            'privacy_consent' => 1,
            'items' => [
                ['ticket_category_id' => $platinum->id, 'quantity' => 1],
                ['ticket_category_id' => $gold->id, 'quantity' => 1],
                ['ticket_category_id' => $silver->id, 'quantity' => 2],
                ['ticket_category_id' => $bronze->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated();
        $this->assertEquals($expectedTotalPaise, $response->json('total_amount_paise'));

        $booking = \App\Models\Booking::with(['items.category', 'inventoryHolds'])
            ->where('booking_reference', $response->json('booking_reference'))
            ->firstOrFail();

        $this->assertCount(4, $booking->items);
        $this->assertCount(4, $booking->inventoryHolds);
        $this->assertEquals(7, $booking->items->sum('quantity'));
        $this->assertEquals(1050000, $booking->total_amount_paise);

        // Confirm payment and verify all 7 category-tagged tickets are issued
        $razorpay = app(\App\Services\RazorpayService::class);
        $payload = [
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_multi_' . \Illuminate\Support\Str::random(10),
                        'amount' => $booking->total_amount_paise,
                        'currency' => 'INR',
                        'status' => 'captured',
                        'notes' => ['booking_reference' => $booking->booking_reference],
                        'method' => 'upi',
                    ],
                ],
            ],
        ];
        $rawBody = json_encode($payload);
        $secret = 'whsec_test_multi';
        config(['services.razorpay.webhook_secret' => $secret]);
        $sig = hash_hmac('sha256', $rawBody, $secret);

        $razorpay->handleWebhook('evt_multi_' . \Illuminate\Support\Str::random(10), 'payment.captured', $payload, $rawBody, $sig);

        $booking->refresh();
        $this->assertCount(7, $booking->tickets);
        $this->assertEquals(1, $booking->tickets->where('ticket_category_id', $platinum->id)->count());
        $this->assertEquals(1, $booking->tickets->where('ticket_category_id', $gold->id)->count());
        $this->assertEquals(2, $booking->tickets->where('ticket_category_id', $silver->id)->count());
        $this->assertEquals(3, $booking->tickets->where('ticket_category_id', $bronze->id)->count());
    }
}
