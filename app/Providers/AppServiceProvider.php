<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Donation;
use App\Models\TicketCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production' || env('APP_ENV') === 'production' || isset($_SERVER['VERCEL'])) {
            URL::forceScheme('https');
        }

        // Auto-initialize and upgrade managed PostgreSQL schema on cold serverless requests
        if (config('database.default') === 'pgsql' && !app()->runningInConsole() && !file_exists('/tmp/.pg_schema_v10_clean_launch')) {
            try {
                $missingFourTiers = Schema::hasTable('ticket_categories')
                    && !TicketCategory::where('name', 'Platinum')->exists();
                $missingSeatSchema = !Schema::hasTable('hall_seats')
                    || !Schema::hasColumn('tickets', 'seat_code')
                    || !Schema::hasColumn('booking_items', 'seat_codes');
                $missingScreenshotColumns = !Schema::hasColumn('bookings', 'payment_screenshot_data')
                    || !Schema::hasColumn('donations', 'payment_screenshot_data');
                $pendingLaunchDataReset = Schema::hasTable('migrations')
                    && !DB::table('migrations')->where('migration', '2026_12_04_000017_clear_test_backoffice_transactions')->exists();
                $staleRowASymmetry = Schema::hasTable('hall_seats')
                    && \App\Models\HallSeat::where('seat_code', 'A7')->where('side', 'RIGHT')->exists();
                $staleTierLayout = Schema::hasTable('hall_seats')
                    && (
                        !\App\Models\HallSeat::where('seat_code', 'SOFA-1')->where('is_reserved', true)->exists()
                        || !\App\Models\HallSeat::where('seat_code', 'S7')->where('is_reserved', true)->exists()
                        || \App\Models\HallSeat::where('seat_code', 'K10')->where('is_reserved', true)->exists()
                    );

                if (
                    !Schema::hasTable('events')
                    || !Schema::hasTable('donations')
                    || !Schema::hasColumn('users', 'two_factor_secret')
                    || !Schema::hasColumn('bookings', 'utr_reference')
                    || $missingFourTiers
                    || $missingSeatSchema
                    || $missingScreenshotColumns
                    || $pendingLaunchDataReset
                    || $staleRowASymmetry
                    || $staleTierLayout
                ) {
                    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                }

                if (
                    Schema::hasTable('events')
                    && (
                        \App\Models\Event::count() === 0
                        || \App\Models\User::count() === 0
                        || TicketCategory::where('name', 'Tier 1')->exists()
                        || !TicketCategory::where('name', 'Platinum')->exists()
                        || (Schema::hasTable('hall_seats') && \App\Models\HallSeat::count() === 0)
                    )
                ) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
                }

                if (is_dir('/tmp')) {
                    @file_put_contents('/tmp/.pg_schema_v10_clean_launch', '1');
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('PostgreSQL auto-bootstrap failed: ' . $e->getMessage());
            }
        }

        // Share live counters with the admin sidebar
        View::composer('layouts.admin', function ($view) {
            try {
                $statusAgg = Booking::query()
                    ->selectRaw('COALESCE(SUM(CASE WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END), 0) as pending_count', [
                        Booking::STATUS_REQUEST_SUBMITTED,
                        Booking::STATUS_PAYMENT_PENDING,
                        Booking::STATUS_PENDING,
                    ])
                    ->selectRaw('COALESCE(SUM(CASE WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END), 0) as payment_submitted_count', [
                        Booking::STATUS_PAYMENT_SUBMITTED,
                        Booking::STATUS_VERIFYING_PAYMENT,
                        Booking::STATUS_IN_PROCESS,
                    ])
                    ->first();

                $needsDispatchCount = Booking::whereDoesntHave('tickets')
                    ->where('is_attending', true)
                    ->whereIn('status', [
                        Booking::STATUS_CONFIRMED,
                        Booking::STATUS_BOOKING_CONFIRMED,
                        Booking::STATUS_PAYMENT_VERIFIED,
                        Booking::STATUS_PAYMENT_SUBMITTED,
                        Booking::STATUS_IN_PROCESS,
                        Booking::STATUS_PAYMENT_PENDING,
                    ])
                    ->count();

                $pendingDonationsCount = Donation::whereIn('status', [
                    Donation::STATUS_PENDING_PAYMENT,
                    Donation::STATUS_PAYMENT_SUBMITTED,
                ])->count();

                $view->with([
                    'sidebarPendingCount' => (int) ($statusAgg->pending_count ?? 0),
                    'sidebarInProcessCount' => (int) ($statusAgg->payment_submitted_count ?? 0),
                    'sidebarNeedsDispatchCount' => $needsDispatchCount,
                    'sidebarPendingDonationsCount' => $pendingDonationsCount,
                ]);
            } catch (\Throwable $e) {
                // Skip if database has not finished migrating yet
            }
        });
    }
}
