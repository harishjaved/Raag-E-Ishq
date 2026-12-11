<?php

use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\TicketDispatchController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\ConfirmationController;
use App\Http\Controllers\Public\DonationController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\PaymentController;
use App\Http\Controllers\Public\RegistrationController;
use App\Http\Controllers\Public\TicketDownloadController;
use App\Http\Controllers\Public\TicketResendController;
use App\Http\Controllers\Staff\ScanController;
use App\Http\Controllers\Webhooks\RazorpayWebhookController;
use App\Http\Middleware\RestrictBookingHours;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Primary Public Homepage: Joygivers Foundation Green Theme Landing + Live Tier Injection
Route::get('/', function (\App\Services\InventoryService $inventoryService) {
    $html = file_get_contents(base_path('joygivers-website/index.html'));
    $html = str_replace(
        ['src="./images/', 'content="./images/', 'href="./images/'],
        ['src="/joygivers/images/', 'content="/joygivers/images/', 'href="/joygivers/images/'],
        $html
    );

    $categoriesPayload = [];
    try {
        $event = \App\Models\Event::with(['categories' => function ($q) {
            $q->where('is_active', true)->orderBy('display_order');
        }])->where('slug', 'sagar-kinare-2026')->first();

        if ($event) {
            $snapshot = $inventoryService->getEventInventorySnapshot($event);
            $categoriesPayload = $event->categories->map(function ($cat) use ($snapshot) {
                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'price_paise' => $cat->price_paise,
                    'available' => $snapshot['per_category'][$cat->id]['available'] ?? 0,
                ];
            })->values()->all();
        }
    } catch (\Throwable $e) {
        // Fallback to default Gold / Silver / Bronze tiers inside joygivers-website/index.html
    }

    $runtimeInjection = '<meta name="csrf-token" content="' . csrf_token() . '" />' . "\n"
        . '  <script>window.JOYGIVERS_LIVE = ' . json_encode([
            'enabled' => true,
            'registerUrl' => route('register.store', [], false),
            'eventPageUrl' => route('event.show', [], false),
            'categories' => $categoriesPayload,
        ]) . ';</script>' . "\n</head>";

    $html = str_replace('</head>', $runtimeInjection, $html);

    return response($html, 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
})->name('home');

// Reuse the homepage's project section and JoyGivers navigation, styles and photo viewer.
Route::get('/projects', function () {
    $home = file_get_contents(base_path('joygivers-website/index.html'));
    $projects = Str::between($home, '<!-- projects:start -->', '<!-- projects:end -->');
    $projects = Str::replaceMatches('~<h2( id="projects-title"[^>]*>.*?)</h2>~s', '<h1$1</h1>', $projects, 1);
    foreach (config('joygivers_projects') as $id => $details) {
        $projects = str_replace(
            "<!-- project-details:$id -->",
            view('public.joygivers-project-details', ['id' => $id, 'details' => $details])->render(),
            $projects
        );
    }

    $meta = <<<'HTML'
    <title>Community Projects | JoyGivers</title>
    <meta name="description" content="Explore JoyGivers projects in Kochi, from library restoration and book exchanges to cattle care and the Jeevashraya bird sanctuary.">
    <meta property="og:title" content="Community Projects | JoyGivers">
    <meta property="og:description" content="Explore JoyGivers projects in education, animal welfare and community service.">
    HTML;

    $header = Str::before($home, '<main ');
    $header = Str::before($header, '<!-- page-meta:start -->') . $meta . Str::after($header, '<!-- page-meta:end -->');
    $html = $header . '<main class="public-reading joygivers-home">' . $projects . '</main>' . Str::after($home, '</main>');
    $html = str_replace(
        ['src="./images/', 'href="./images/', 'href="#top"', 'href="#about"', 'href="#joymakers"', ' aria-current="page"'],
        ['src="/joygivers/images/', 'href="/joygivers/images/', 'href="/"', 'href="/#about"', 'href="/#joymakers"', ''],
        $html
    );
    $html = str_replace('href="/projects" data-projects-nav', 'href="/projects" aria-current="page"', $html);

    return response($html, 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
})->name('projects.show');

// Dedicated JoyGivers Gallery Page (Photos, Press Clippings & Inauguration Film)
$serveJoygiversGallery = function () {
    $html = file_get_contents(base_path('joygivers-website/gallery.html'));
    $html = str_replace(
        ['src="./images/', 'content="./images/', 'href="./images/', 'poster="./images/', 'href="./#', 'href="./"'],
        ['src="/joygivers/images/', 'content="/joygivers/images/', 'href="/joygivers/images/', 'poster="/joygivers/images/', 'href="/#', 'href="/"'],
        $html
    );

    $runtimeInjection = '<meta name="csrf-token" content="' . csrf_token() . '" />' . "\n"
        . '  <script>window.JOYGIVERS_LIVE = ' . json_encode([
            'enabled' => true,
            'eventPageUrl' => route('event.show', [], false),
        ]) . ';</script>' . "\n</head>";

    $html = str_replace('</head>', $runtimeInjection, $html);

    return response($html, 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
};

Route::get('/gallery', $serveJoygiversGallery)->name('gallery.show');
Route::get('/gallery.html', $serveJoygiversGallery)->name('gallery.html');

// Separate Raag-E-Ishq Event & Ticketing Experience (Deep Burgundy & Antique Gold)
Route::get('/event', [EventController::class, 'show'])->name('event.show');
Route::get('/event/gallery', [EventController::class, 'gallery'])->name('event.gallery');
Route::get('/event/seats-status', [EventController::class, 'seatsStatus'])->name('event.seats-status');
Route::get('/joygivers', fn () => redirect()->route('home', [], 301))->name('joygivers.landing');
Route::get('/calendar/raag-e-ishq.ics', [EventController::class, 'calendarIcs'])->name('event.calendar');

Route::get('/joygivers/images/{file}', function (string $file) {
    $normalized = trim(str_replace('\\', '/', $file), '/');
    if ($normalized === '' || str_contains($normalized, '..') || !preg_match('/^[a-zA-Z0-9._\/-]+$/', $normalized)) {
        abort(404);
    }

    $baseDir = realpath(base_path('joygivers-website/images'));
    $path = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized)) : false;
    if (!$baseDir || !$path || !str_starts_with($path, $baseDir) || !is_file($path)) {
        abort(404);
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mimeTypes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'mp4' => 'video/mp4',
    ];

    if ($ext === 'mp4') {
        $size = filesize($path) ?: 0;
        $range = request()->header('Range');
        $start = 0;
        $end = max(0, $size - 1);
        $status = 200;

        if ($size > 0 && is_string($range) && preg_match('/bytes=(\d*)-(\d*)/i', $range, $matches)) {
            $reqStart = $matches[1] !== '' ? (int) $matches[1] : 0;
            $reqEnd = $matches[2] !== '' ? (int) $matches[2] : ($size - 1);
            if ($reqStart <= $reqEnd && $reqEnd < $size) {
                $start = $reqStart;
                $end = $reqEnd;
                $status = 206;
            }
        }

        $length = $size > 0 ? ($end - $start + 1) : 0;
        $headers = [
            'Content-Type' => 'video/mp4',
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $length,
            'Cache-Control' => 'public, max-age=86400',
        ];
        if ($status === 206) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        return response()->stream(function () use ($path, $start, $length) {
            $handle = @fopen($path, 'rb');
            if (!$handle) {
                return;
            }
            if ($start > 0) {
                fseek($handle, $start);
            }
            $remaining = $length;
            while ($remaining > 0 && !feof($handle)) {
                $chunk = fread($handle, min(65536, $remaining));
                if ($chunk === false || $chunk === '') {
                    break;
                }
                echo $chunk;
                $remaining -= strlen($chunk);
            }
            fclose($handle);
        }, $status, $headers);
    }

    return response(file_get_contents($path), 200, [
        'Content-Type' => $mimeTypes[$ext] ?? 'application/octet-stream',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('file', '[a-zA-Z0-9._\/-]+')->name('joygivers.asset');

// JoyGivers × Raag-e-Ishq Sponsorship Pitch Deck & Downloadables
$servePitchDeck = function () {
    $html = file_get_contents(base_path('joygivers-website/pitch-deck.html'));
    $html = str_replace(
        ['src="./images/', 'href="./images/', 'href="./downloads/', 'href="./"'],
        ['src="/joygivers/images/', 'href="/joygivers/images/', 'href="/downloads/', 'href="/"'],
        $html
    );

    return response($html, 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
};

Route::get('/pitch-deck', $servePitchDeck)->name('pitch-deck');
Route::get('/pitch-deck.html', $servePitchDeck)->name('pitch-deck.html');

Route::get('/downloads/{file}', function (string $file) {
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $file)) {
        abort(404);
    }
    $path = public_path('downloads/' . $file);
    if (!is_file($path)) {
        abort(404);
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mimeTypes = [
        'pdf' => 'application/pdf',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];

    return response(file_get_contents($path), 200, [
        'Content-Type' => $mimeTypes[$ext] ?? 'application/octet-stream',
        'Content-Disposition' => 'attachment; filename="' . $file . '"',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('downloads.file');

// Ticket Reservation & Standalone Donations
Route::get('/register', fn () => redirect()->route('event.show'))->name('register.show');
Route::get('/register/session', [RegistrationController::class, 'sessionToken'])->name('register.session');
Route::post('/register', [RegistrationController::class, 'store'])
    ->name('register.store')
    ->middleware([RestrictBookingHours::class, 'throttle:120,1']);
Route::post('/donate', [DonationController::class, 'store'])->name('donate.store')->middleware('throttle:120,1');
Route::get('/donations/progress', [DonationController::class, 'progress'])->name('donation.progress');
Route::get('/donations/{reference}', [DonationController::class, 'show'])->name('donation.show');
Route::post('/donations/{reference}/submit-payment', [DonationController::class, 'submitPaymentProof'])->name('donation.submit-payment')->middleware('throttle:60,1');

// Booking Hold Timer, UTR Proof Submission, Status & Confirmed Passes
Route::get('/booking/{reference}/payment', [PaymentController::class, 'show'])->name('booking.payment');
Route::post('/booking/{reference}/submit-payment', [PaymentController::class, 'submitPaymentProof'])->name('booking.submit-payment')->middleware('throttle:60,1');
Route::get('/booking/{reference}/status', [PaymentController::class, 'status'])->name('booking.status');
Route::get('/booking/{reference}/confirmed', [ConfirmationController::class, 'show'])->name('booking.confirmed');
Route::get('/pass/{reference}', [ConfirmationController::class, 'show'])->name('booking.pass');
Route::get('/p/{token}', [ConfirmationController::class, 'showShort'])->name('booking.pass.short');
Route::post('/booking/{reference}/simulate-payment', [PaymentController::class, 'simulatePayment'])->name('booking.simulate-payment')->middleware('throttle:30,1');

// Ticket Download (Signed URL) & Self-service Resend
Route::get('/tickets/download/{uuid}', [TicketDownloadController::class, 'download'])->name('ticket.download')->middleware('signed');
Route::get('/tickets/{uuid}/qr', [TicketDownloadController::class, 'downloadQr'])->name('ticket.qr.download');
Route::get('/tickets/{uuid}/qr.png', [TicketDownloadController::class, 'downloadQrPng'])->name('ticket.qr.png');
Route::get('/tickets/resend', [TicketResendController::class, 'show'])->name('tickets.resend.show');
Route::post('/tickets/resend', [TicketResendController::class, 'send'])->name('tickets.resend.send')->middleware('throttle:5,10');

// Razorpay Raw Webhook Endpoint
Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle'])->name('webhooks.razorpay');

// Authentication & Two-Factor Challenge Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::get('/two-factor-challenge', [AuthController::class, 'showTwoFactorChallenge'])->name('two-factor.challenge');
Route::post('/two-factor-challenge', [AuthController::class, 'verifyTwoFactorChallenge'])->name('two-factor.verify')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Staff Gate Operations (Restricted to Gate Staff, Event Manager, Super Admin)
Route::middleware(['auth', 'role:scan'])->group(function () {
    Route::get('/staff/scan', [ScanController::class, 'index'])->name('staff.scan');
    Route::post('/staff/scan/verify', [ScanController::class, 'verify'])->name('staff.scan.verify')->middleware('throttle:120,1');
    Route::post('/staff/lookup/manual', [ScanController::class, 'manualLookup'])->name('staff.lookup.manual')->middleware('throttle:30,1');
});

// Admin Back Office (Super Admin, Event Manager, Finance Officer - strictly blocks GATE_STAFF)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-state', [DashboardController::class, 'liveState'])->name('live-state');

    // CRM Contacts & Bookings + Offline Bookings & Resend
    Route::get('/crm/contacts', [ContactController::class, 'index'])->name('crm.contacts');
    Route::get('/crm/contacts/{id}', [ContactController::class, 'show'])->name('crm.contacts.show');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    Route::post('/bookings/offline', [BookingController::class, 'storeOffline'])->name('bookings.offline');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/confirm-payment', [BookingController::class, 'confirmPayment'])->name('bookings.confirm-payment');
    Route::post('/bookings/{id}/resend', [BookingController::class, 'resendPasses'])->name('bookings.resend');
    Route::post('/bookings/{id}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations');
    Route::post('/donations/{id}/acknowledge', [BookingController::class, 'acknowledgeDonation'])->name('donations.acknowledge');
    Route::delete('/donations/{id}', [BookingController::class, 'destroyDonation'])->name('donations.destroy');

    // Ticket Generator & Dispatch Desk
    Route::get('/dispatch', [TicketDispatchController::class, 'index'])->name('dispatch');
    Route::post('/dispatch/{id}/generate', [TicketDispatchController::class, 'generate'])->name('dispatch.generate');

    Route::get('/allocations', [AllocationController::class, 'index'])->name('allocations');
    Route::post('/allocations', [AllocationController::class, 'store'])->name('allocations.store');
    Route::post('/allocations/{allocation}/generate-tickets', [AllocationController::class, 'generateTickets'])->name('allocations.generate-tickets');

    // Account Security & Two-Factor Authentication
    Route::get('/security', [SecurityController::class, 'index'])->name('security');
    Route::post('/security/2fa/enable', [SecurityController::class, 'enableTwoFactor'])->name('security.2fa.enable');
    Route::post('/security/2fa/disable', [SecurityController::class, 'disableTwoFactor'])->name('security.2fa.disable');
    Route::post('/security/password', [SecurityController::class, 'updatePassword'])->name('security.password');

    // Finance Restricted (Super Admin & Finance only)
    Route::middleware('role:finance')->group(function () {
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments');
        Route::post('/payments/{id}/reconcile', [AdminPaymentController::class, 'reconcile'])->name('payments.reconcile');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    // Super Admin Only
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs');
        Route::post('/security/staff/{id}/toggle', [SecurityController::class, 'toggleStaffStatus'])->name('security.staff.toggle');
    });
});
