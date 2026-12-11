<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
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

        // New official logo and verified campaign activity images
        $newAssets = [
            'joygivers-official-logo.png',
            'joygivers-founders-group.jpg',
            'joygivers-team-portrait.jpg',
            'tdhs-library-team.jpg',
            'tdhs-library-ceremony-cropped.jpg',
            'dhyan-foundation-cheque.jpg',
            'gaushala-putthur-gathering.jpg',
            'book-exchange-stall.jpg',
            'book-exchange-team.jpg',
            'joymakers-yes-batch.jpg',
            'joymakers-jeevashraya.jpg',
            'joygivers-nine-team.jpg',
            'jeevashraya-bird-house.jpg',
            'jeevashraya-bird-house-preview.jpg',
            'jeevashraya-joymakers-ceremony.jpg',
            'raag-e-ishq-logo-transparent.png',
            'hero-stage-royal.jpg',
        ];
        foreach ($newAssets as $assetFile) {
            $this->assertFileExists(base_path('joygivers-website/images/' . $assetFile));
            $this->get('/joygivers/images/' . $assetFile)->assertOk();
        }

        $this->get('/joygivers/images/joygivers-logo.jpg')->assertOk();
        $this->get('/joygivers/images/joygivers-brand-logo.png')->assertOk();
        $this->get('/joygivers/images/joygivers-icon.jpg')->assertOk();
        $this->get('/joygivers/images/programme-instruments.jpg')->assertOk();
        $this->get('/joygivers/images/kuldeep-sagar-stage.jpg')->assertOk();
        $this->get('/joygivers/images/raag-e-ishq-hero.jpg')->assertOk();

        // Guard against directory traversal
        $this->get('/joygivers/images/..%2Findex.html')->assertNotFound();
    }

    public function test_projects_page_shows_the_shared_project_details_and_project_navigation(): void
    {
        $projects = $this->get(route('projects.show'))
            ->assertOk()
            ->assertSee('<title>Community Projects | JoyGivers</title>', false)
            ->assertSee('<h1 id="projects-title"', false)
            ->assertSee('href="/projects" aria-current="page"', false)
            ->assertSee('href="/#about"', false)
            ->assertSee('href="/#joymakers"', false)
            ->assertSeeInOrder([
                '<article id="gaushala-adoption"',
                '<article id="joymakers-programme"',
                '<header id="joymakers"',
                'What students do',
                'JoyMakers volunteers with posters for the Jeevashraya bird sanctuary.',
                '<article id="books-for-all"',
                '<article id="tdhs-library"',
                '<article id="jeevashraya"',
                '<article id="dhyan-foundation"',
            ], false)
            ->assertSee('/joygivers/images/gaushala-putthur-gathering.jpg', false)
            ->assertSee('data-lightbox-src="/joygivers/images/jeevashraya-bird-house.jpg"', false)
            ->assertSee('src="/joygivers/images/jeevashraya-bird-house-preview.jpg"', false)
            ->assertDontSee('The Nine Women Collective')
            ->assertSeeInOrder([
                '43 Lives. One Commitment. A Year of Care.',
                'JoyMakers – Young Minds, Meaningful Actions',
                'Turning Bookshelves into a World of Possibilities',
                'Bringing Books and Learning Back to Life',
                'An idea transformed into an architectural landmark',
                'A Shelter of Hope – Supporting Dhyan Foundation',
            ])
            ->assertDontSee('Web designer can include this quote')
            ->assertDontSee('src="/joygivers/images/joygivers-team-portrait.jpg"', false);

        foreach (array_keys(config('joygivers_projects')) as $id) {
            $projects->assertSee('href="/projects#' . $id . '-details"', false);
            $projects->assertSee('id="' . $id . '-details" tabindex="-1"', false);
        }

        $this->get(route('gallery.show'))->assertSee('href="/projects"', false);
    }

    public function test_root_renders_joygivers_concert_hero_about_section_and_clean_copy(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        // Light white + official leaf-green palette (distinct from dark /event theme)
        $response->assertSee('#FFFFFF', false);
        $response->assertSee('#F4FAF0', false);
        $response->assertSee('#60E800', false);
        $response->assertSee('#0F3219', false);
        $response->assertDontSee('#3B0A14', false);

        // Header nav, transparent official logo & clean image route rewriting
        $response->assertSee('/joygivers/images/joygivers-official-logo.png', false);
        $response->assertSee('src="/joygivers/images/joygivers-team-portrait.jpg"', false);
        $response->assertSee('<meta property="og:image" content="https://raag-e-ishq.vercel.app/joygivers/images/joygivers-team-portrait.jpg"', false);
        $response->assertDontSee('logo-capsule', false);
        $response->assertDontSee('./images/', false);
        $response->assertSee('>About Us<', false);
        $response->assertSee('href="/projects" data-projects-nav', false);
        $response->assertSee('>Projects<', false);
        $response->assertSee('href="/projects#jeevashraya-details"', false);
        $response->assertDontSee('An idea transformed into an architectural landmark');
        $response->assertSee('>JoyMakers<', false);
        $response->assertSee('>Raag-E-Ishq<', false);
        $response->assertSee('>Contact<', false);

        // Core Mission, History & Social Initiatives Content
        $response->assertSee('Touching Lives,');
        $response->assertSee('Spreading Smiles.');
        $response->assertSee('Founded in 2019');
        $response->assertSee('Reviving a Legacy');
        $response->assertSee('Tirumala Devaswom High School (TDHS), Mattancherry');
        $response->assertSee('2,000');
        $response->assertSee('Smt. Sreedevi Shetty');
        $response->assertSee('50 days');
        $response->assertSee('tdhs-library-team.jpg');
        $response->assertSee('tdhs-library-ceremony-cropped.jpg');

        $response->assertSee('A Shelter of Hope');
        $response->assertSee('Dhyan Foundation');
        $response->assertSee('₹1,75,000');
        $response->assertSee('₹4 lakh');
        $response->assertSee('Gaushala Adoption');
        $response->assertSee('/joygivers/images/gaushala-putthur-gathering.jpg', false);
        $response->assertSee('Bharat Bhagya Viddhaata');
        $response->assertSee('24 June 2026');
        $response->assertSee('dhyan-foundation-cheque.jpg');

        $response->assertSee('The Great Book Exchange');
        $response->assertSee('Rotary Bal Bhavan');
        $response->assertSee('Smt. Sreekumari Ramachandran');
        $response->assertSee('Neha Jain');
        $response->assertSee('https://www.instagram.com/p/Cvo1muZAw85/', false);
        $response->assertSee('book-exchange-stall.jpg');
        $response->assertSee('book-exchange-team.jpg');

        $response->assertSee('Jeevashraya');
        $response->assertSee('14 Rajlok Bird House');
        $response->assertSee('30 March 2025');
        $response->assertSee('9-metre-tall');
        $response->assertSee('Madan Jerome');
        $response->assertSee('Avanika Earth Hub');
        $response->assertSee('Rajni Pillay');
        $response->assertSee('Ashtamangala');
        $response->assertSee('Shri Jayesh Khona');
        $response->assertSee('300 nesting spaces');
        $response->assertSee('300+ birds');
        $response->assertSee('Youth volunteers');
        $response->assertSee('5:00–7:00 PM IST');
        $response->assertSee('monument to compassion');
        $response->assertSee('Jain Temple');
        $response->assertSee('joymakers-jeevashraya.jpg');
        $response->assertSee('jeevashraya-bird-house.jpg');
        $response->assertDontSee('The Nine Women Collective');
        $response->assertSee('jeevashraya-joymakers-ceremony.jpg');

        // JoyMakers Youth Initiative + Featured Quote
        $response->assertSee('4 December 2022');
        $response->assertSee('JoyMakers at the Jeevashraya ceremony');
        $response->assertSee('Social Projects');
        $response->assertSee('Career Development');
        $response->assertSee('Holistic Living');
        $response->assertSee('Outdoor Adventures');
        $response->assertSee('Young people are not just the leaders of tomorrow. They are changemakers today.');

        // Link to /event Concert, Raag-E-Ishq Logo + Hero Image, Matching Fonts & Contact / Footer Instagram Icon
        $response->assertSee(route('event.show', [], false), false);
        $response->assertSee('/joygivers/images/raag-e-ishq-logo-transparent.png', false);
        $response->assertSee('/joygivers/images/hero-stage-royal.jpg', false);
        $response->assertDontSee('Music for Education');
        $response->assertSee('Kugile_Demo.ttf', false);
        $response->assertSee("'Kugile'", false);
        $response->assertSee('Playfair Display', false);
        $response->assertSee('Cormorant Garamond', false);
        $response->assertSee('JetBrains Mono', false);
        $response->assertSee('font-synthesis: none', false);
        $response->assertSee('leading-[1.62]', false);
        $response->assertDontSee('Fraunces', false);
        $response->assertSee('Joygivers2022@gmail.com');
        $response->assertSee('href="tel:+919895126810"', false);
        $response->assertDontSee('events@joygivers.org');
        $response->assertDontSee('77366');
        $response->assertSee('@joy_givers2022');
        $response->assertSee('data-footer-instagram', false);
        $response->assertSee('class="contact-list"', false);
        $response->assertSee('>@joy_givers2022</span>', false);
        $response->assertSee('hero-display-title', false);
        $response->assertSee('stat-figure', false);
        $response->assertSee('quote-display', false);
        $response->assertSee('home-hero-photo', false);
        $response->assertDontSee('donation_goal_card', false);
        $response->assertSee('overflow-x: clip', false);
        $response->assertSee('w-[min(94dvw,56rem)]', false);

        // Legacy /joygivers URL redirects cleanly to root (/)
        $this->get('/joygivers')->assertRedirect(route('home'));
    }

    public function test_unified_raag_e_ishq_landing_page_renders_updated_hero_and_copy_on_event(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/event');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        // 1. Header Navigation (Home, The Event, The Cause, Gallery, Contact + Instagram; Tickets tab removed)
        $response->assertSee('Joygivers');
        $response->assertSee('href="' . route('home') . '"', false);
        $response->assertSeeInOrder(['>Home<', '>The Event<', '>The Cause<', '>Gallery<', '>Contact<'], false);
        $response->assertDontSee('>Tickets<', false);
        $response->assertDontSee('>Artist<', false);
        $response->assertDontSee('>Artists<', false);
        $response->assertDontSee('>FAQs<', false);
        $response->assertSee('id="gallery"', false);

        // 2-3. Exact Reference Picture Split Hero, Photos, Kugile Display Font & Subtitle (no HUD pause buttons, no Kuldeep Sagar)
        $this->assertTrue(file_exists(public_path('fonts/Kugile_Demo.ttf')));
        $this->assertTrue(file_exists(public_path('images/hero-stage-royal.jpg')));
        $response->assertSee('Kugile_Demo.ttf');
        $response->assertSee("'Kugile'", false);
        $response->assertSee('hero-stage-royal.jpg');
        $response->assertSee('hero-stage-blue.jpg');
        $response->assertSee('/images/cause-classroom-reading.jpg', false);
        $response->assertSee('Bollywood Classics, Sufi &amp; Ghazal Melodies', false);
        $response->assertSee('/images/project-ignite-lab-illustration.jpg', false);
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
        $response->assertSee('Raag-e-Ishq. Music for a purpose.');
        $response->assertDontSee('Music for Education');
        $response->assertDontSee('An Evening of Music');
        $response->assertSee('Raag-E-Ishq');
        $response->assertSee('17 January 2027');
        $response->assertSee('5:00–7:00 PM IST');
        $response->assertDontSee('6:15 PM');
        $response->assertDontSee('intermission');
        $response->assertSee('Chavara Hall, Kochi');
        $response->assertSee('Reserve Your Seats');
        $response->assertSee('Support the Cause');
        $response->assertDontSee('Music, purpose and community');
        $response->assertSeeInOrder(['3 Lead Singers', '9 Live Musicians']);

        // 4. Live ensemble
        $response->assertSee('A Musical Journey Through Timeless Hindi Melodies');
        $response->assertSee('>Collection<', false);
        $response->assertDontSee('>Repertoire<', false);
        $response->assertSeeInOrder(['id="lead-singers"', 'id="ensemble-musicians"'], false);
        $response->assertSee('Tabla, Flute & Sitar');
        $response->assertSee('Food & Beverages');
        $response->assertDontSee('The Live Band');
        $response->assertSee('chavara-auditorium-kochi.jpg');
        $response->assertSee('Snacks will be available for purchase at the venue.');
        $response->assertSee('dates=20270117T113000Z/20270117T133000Z', false);
        $response->assertDontSee('How the Night Runs');
        $response->assertDontSee('id="teaser-video"', false);
        $response->assertDontSee('Soulful Bollywood &amp; Retro Hindi Melodies', false);
        $response->assertDontSee('Watch Melody Session');
        $response->assertDontSee('Unplugged Ghazal Live with Kuldeep Sagar');
        $response->assertDontSee('Alaap Music Academy, Chennai');
        $response->assertSee('orbit_fan_stage');

        // 5. Vyasa Vidyalaya Science Lab Cause Section (4 sub-cards & stats removed)
        $response->assertSee('Project Ignite');
        $response->assertSee('What the fundraiser will pay for');
        $response->assertSee('A science lab for Vyasa Vidyalaya');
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
        $response->assertSee('Rows N–S');
        $response->assertSee('Rows J–M');
        $response->assertSee('Rows E–I');
        $response->assertSee('Rows A–D');
        $response->assertDontSee('Front Sofa Booked');
        $response->assertDontSee('Front-Central Seating');
        $response->assertDontSee('Central Seating (Rows');
        $response->assertDontSee('Auditorium Seating (Rows');
        $response->assertSee('Platinum VIP • Rows N–S');
        $response->assertDontSee('Rows N–S & Front Sofa');
        $response->assertDontSee('zero reserved seats');
        $response->assertSee('₹2,500');
        $response->assertSee('₹2,000');
        $response->assertSee('₹1,500');
        $response->assertSee('₹1,000');
        $response->assertSee('Booking Time: 9:00 AM &ndash; 9:00 PM IST', false);
        $response->assertSee('auditorium_seat_map', false);
        $response->assertSee('scrollToTierSection', false);
        $response->assertSee('data-section-banner="', false);
        $response->assertSee('data-section-pill="', false);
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

        // 7. Standalone Donate Module (₹15,00,000 Target Bar), 3D Silk Wave Hero, FAQs and sponsors on /event
        $response->assertSee('silk-wave-wrapper');
        $response->assertSee('silk-wave-canvas');
        $response->assertSee('donation_goal_card', false);
        $response->assertSee('donation_progress_bar', false);
        $response->assertSeeInOrder(['id="donate"', 'id="event-experience"', 'id="sponsors"'], false);
        $response->assertSeeInOrder([
            'The Concert Experience',
            'Soulful Stage Sound',
            'Curated Setting & Refreshments',
            'All Generations Welcome',
            'Every Ticket Builds Futures',
        ]);
        $response->assertSee('₹15,00,000');
        $response->assertSee('15 Lakh');
        $response->assertDontSee('₹10,00,000');
        $response->assertDontSee('10 Lakh');
        $response->assertSee('Joygivers2022@gmail.com');
        $response->assertSee('href="tel:+919895126810"', false);
        $response->assertDontSee('events@joygivers.org');
        $response->assertDontSee('77366');
        $response->assertSee('renderDonationProgress', false);
        $response->assertSee('₹2,500');
        $response->assertSee('₹5,000');
        $response->assertSee('Custom');
        $response->assertDontSee('data-preset-btn="1000"', false);
        $response->assertDontSee('data-preset-btn="10000"', false);
        $response->assertDontSee('₹10,000');
        $response->assertDontSee('id="about-us"', false);
        $response->assertDontSee('Plan your visit');
        $response->assertSee('wheelchair-accessible entry');
        $response->assertSee('Directions &rarr;', false);
        $response->assertDontSee('Grand Music Party', false);
        $response->assertDontSee('Grand Live Music Party', false);
        $response->assertDontSee('Music Party', false);
        $response->assertDontSee('Non-Stop Party Sound', false);
        $response->assertDontSee('Founded in 2020, JoyGivers is a collective of ten women');
        $response->assertSeeInOrder([
            'images/contact-email.svg',
            '>Joygivers2022@gmail.com</span>',
            'images/contact-phone.svg',
            '>+91 98951 26810</span>',
            '>@joy_givers2022</span>',
            '>WhatsApp</span>',
        ], false);
        $response->assertDontSee('Get Reference');
        $response->assertDontSee('Email ID:');
        $response->assertDontSee('Contact No:');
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

        $this->get(route('event.calendar'))
            ->assertOk()
            ->assertSee('DTSTART:20270117T113000Z', false)
            ->assertSee('DTEND:20270117T133000Z', false);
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
        $response->assertSeeInOrder([
            'id="register"',
            'Confirm Your Booking',
            'Guests can enjoy a selection of food and beverages available for purchase at the venue.',
            'id="event_registration_form"',
        ], false);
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

    public function test_donation_form_redirects_to_the_utr_page_and_retains_validation_input(): void
    {
        $this->seed(DatabaseSeeder::class);

        $form = [
            'full_name' => 'Browser Checkout Donor',
            'amount_rupees' => 1250,
            'donor_note' => 'For the science lab',
        ];
        $this->from('/event')->post('/donate', $form)
            ->assertRedirect('/event#donate')
            ->assertSessionHasErrors(['email', 'phone'], null, 'donation')
            ->assertSessionHasInput('full_name', $form['full_name']);
        $this->get('/event')->assertSee('Please share either a WhatsApp number or an Email address.');

        $response = $this->post('/donate', $form + ['email' => 'donor@example.test']);
        $donation = Donation::sole();
        $paymentPath = route('donation.show', $donation->donation_reference, false);
        $response->assertStatus(303)->assertHeader('Location', $paymentPath);
        $this->assertSame($form['donor_note'], $donation->donor_note);
        $this->get($paymentPath)->assertOk()->assertSee('UTR / Transaction Reference');

        $this->post(route('donation.submit-payment', $donation->donation_reference, false), [
            'utr_reference' => '123456789012',
        ])->assertRedirect();
        $this->assertSame(Donation::STATUS_PAYMENT_SUBMITTED, $donation->fresh()->status);
    }

    public function test_event_page_donation_bar_counts_only_confirmed_donations_toward_fifteen_lakh_target(): void
    {
        $this->seed(DatabaseSeeder::class);

        $initial = $this->get('/event');
        $initial->assertOk();
        $initial->assertSee('donation_goal_card', false);
        $initial->assertSee('₹15,00,000');
        $initial->assertSee('0 Contributions');
        $initial->assertSee('0.0%');
        $initial->assertSee('Only confirmed donations count toward this goal.');
        $initial->assertSee('Please provide a WhatsApp number or an email address. Either one is enough.');

        $donateRes = $this->postJson('/donate', [
            'full_name' => 'Ananya Menon',
            'email' => 'ananya@example.com',
            'amount_rupees' => 300000,
        ]);

        $donateRes->assertCreated();
        $donateRes->assertJsonPath('donation_progress.target_rupees', 1500000);
        $donateRes->assertJsonPath('donation_progress.raised_rupees', 0);
        $donateRes->assertJsonPath('donation_progress.contributors_count', 0);

        $ref = $donateRes->json('donation_reference');

        $utrRes = $this->postJson(route('donation.submit-payment', $ref), [
            'utr_reference' => '432918273645',
        ]);
        $utrRes->assertOk();
        $utrRes->assertJsonPath('donation_status', Donation::STATUS_PAYMENT_SUBMITTED);
        $utrRes->assertJsonPath('donation_progress.raised_rupees', 0);
        $utrRes->assertJsonPath('donation_progress.contributors_count', 0);

        $donation = Donation::where('donation_reference', $ref)->firstOrFail();
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.donations.acknowledge', $donation->id))
            ->assertRedirect();
        $this->assertSame(Donation::STATUS_ACKNOWLEDGED, $donation->fresh()->status);
        auth()->logout();

        $progressRes = $this->getJson(route('donation.progress'));
        $progressRes->assertOk();
        $progressRes->assertJsonPath('donation_progress.formatted_target', '₹15,00,000');
        $progressRes->assertJsonPath('donation_progress.formatted_raised', '₹3,00,000');
        $progressRes->assertJsonPath('donation_progress.formatted_remaining', '₹12,00,000');
        $progressRes->assertJsonPath('donation_progress.percentage', 20);
        $progressRes->assertJsonPath('donation_progress.contributors_count', 1);

        $updatedPage = $this->get('/event');
        $updatedPage->assertOk();
        $updatedPage->assertSee('₹3,00,000');
        $updatedPage->assertSee('₹12,00,000 left to reach goal');
        $updatedPage->assertSee('1 Contribution');
        $updatedPage->assertSee('20.0%');
    }
}
