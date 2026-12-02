<?php

use App\Models\Event;
use App\Services\HallLayoutService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('events') || !Schema::hasTable('hall_seats')) {
            return;
        }

        $event = Event::where('slug', 'sagar-kinare-2026')->first();
        if ($event) {
            app(HallLayoutService::class)->syncHallSeats($event);
        }
    }

    public function down(): void
    {
        // Reserved seat metadata is re-synced idempotently from HallLayoutService.
    }
};
