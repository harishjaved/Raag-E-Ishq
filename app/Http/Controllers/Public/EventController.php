<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSetting;
use App\Models\HallSeat;
use App\Services\HallLayoutService;
use App\Services\InventoryService;
use App\Support\BookingWindow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EventController extends Controller
{
    public function show(Request $request, InventoryService $inventoryService, HallLayoutService $hallLayoutService): View
    {
        $inventoryService->releaseExpiredHolds();

        $event = Event::with(['categories' => function ($q) {
            $q->where('is_active', true)->orderBy('display_order');
        }])->where('slug', 'sagar-kinare-2026')->firstOrFail();

        $snapshot = $inventoryService->getEventInventorySnapshot($event);

        $categoriesWithAvailability = $event->categories->map(function ($category) use ($snapshot) {
            $available = (int) ($snapshot['per_category'][$category->id]['available'] ?? 0);
            $category->available = $available;
            $category->low_availability = $available > 0 && $available < 20;
            $category->is_sold_out = $available <= 0;
            return $category;
        });

        $seatMap = $hallLayoutService->getPublicSeatMap($event, $categoriesWithAvailability);
        $rowLabelsByCategory = collect($seatMap['rows'])
            ->where('seat_type', HallSeat::TYPE_REGULAR)
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->map(function ($rows): string {
                $first = $rows->first()['row_label'];
                $last = $rows->last()['row_label'];

                return $first === $last ? "Row {$first}" : "Rows {$first}–{$last}";
            });
        $holdMinutes = max(1, (int) EventSetting::get('hold_duration_minutes', 30));
        $donationProgress = $inventoryService->getDonationProgress($event);

        return view('public.event', [
            'event' => $event,
            'bookingWindow' => BookingWindow::current(),
            'categories' => $categoriesWithAvailability,
            'rowLabelsByCategory' => $rowLabelsByCategory,
            'seatMap' => $seatMap,
            'holdMinutes' => $holdMinutes,
            'donationProgress' => $donationProgress,
            'utmParams' => [
                'utm_source' => $request->query('utm_source'),
                'utm_medium' => $request->query('utm_medium'),
                'utm_campaign' => $request->query('utm_campaign'),
                'utm_content' => $request->query('utm_content'),
            ],
        ]);
    }

    public function gallery(): View
    {
        return view('public.event-gallery', [
            'video' => config('gallery.video'),
            'photos' => config('gallery.photos', []),
        ]);
    }

    public function seatsStatus(InventoryService $inventoryService, HallLayoutService $hallLayoutService): JsonResponse
    {
        $inventoryService->releaseExpiredHolds();

        $event = Event::with(['categories' => function ($q) {
            $q->where('is_active', true)->orderBy('display_order');
        }])->where('slug', 'sagar-kinare-2026')->firstOrFail();

        $snapshot = $inventoryService->getEventInventorySnapshot($event);
        $categoriesWithAvailability = $event->categories->map(function ($category) use ($snapshot) {
            $available = (int) ($snapshot['per_category'][$category->id]['available'] ?? 0);
            $category->available = $available;
            $category->low_availability = $available > 0 && $available < 20;
            $category->is_sold_out = $available <= 0;

            return $category;
        });

        $seatMap = $hallLayoutService->getPublicSeatMap($event, $categoriesWithAvailability);
        $seatStatuses = [];
        foreach ($seatMap['rows'] as $row) {
            foreach (array_merge($row['left_seats'], $row['right_seats']) as $seat) {
                $seatStatuses[$seat['code']] = $seat['status'];
            }
        }

        $categoriesPayload = [];
        foreach ($categoriesWithAvailability as $cat) {
            $categoriesPayload[$cat->id] = [
                'name' => $cat->name,
                'available' => $cat->available,
                'low_availability' => $cat->low_availability,
                'is_sold_out' => $cat->is_sold_out,
            ];
        }

        return response()->json([
            'booking_window' => BookingWindow::current(),
            'seat_statuses' => $seatStatuses,
            'categories' => $categoriesPayload,
            'global_remaining' => (int) ($snapshot['global_remaining'] ?? 0),
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    public function calendarIcs(): Response
    {
        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Joygivers//Raag-E-Ishq//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:raag-e-ishq-20270117@joygivers.org',
            'DTSTAMP:' . gmdate('Ymd\THis\Z'),
            'DTSTART:' . \App\Support\ConcertSchedule::start()->utc()->format('Ymd\THis\Z'),
            'DTEND:' . \App\Support\ConcertSchedule::end()->utc()->format('Ymd\THis\Z'),
            'SUMMARY:Raag-E-Ishq Live Concert | Joygivers',
            'LOCATION:Chavara Cultural Centre (Chavara Hall), Near South Railway Station, Kochi, Kerala',
            'DESCRIPTION:A JoyGivers benefit concert of timeless Hindi melodies with a live orchestra.',
            'STATUS:CONFIRMED',
            'END:VEVENT',
            'END:VCALENDAR',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="Raag-E-Ishq-Joygivers.ics"',
        ]);
    }
}
