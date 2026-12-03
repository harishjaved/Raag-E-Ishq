<?php

namespace App\Services;

use App\Models\Event;
use App\Models\HallSeat;
use App\Models\InventoryHold;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class HallLayoutService
{
    /**
     * Exact pre-reserved & pre-booked seats excluded from public booking counts and locked on map.
     *
     * - Front VIP Sofa: 1..14 (all 14 seats fully booked)
     * - Row S (Platinum): 7..18 (12 seats reserved)
     * - Gold (Rows J–M), Silver (Rows E–I), Bronze (Rows A–D): 0 reserved
     */
    public const RESERVED_SEAT_CODES = [
        'SOFA-1', 'SOFA-2', 'SOFA-3', 'SOFA-4', 'SOFA-5', 'SOFA-6', 'SOFA-7',
        'SOFA-8', 'SOFA-9', 'SOFA-10', 'SOFA-11', 'SOFA-12', 'SOFA-13', 'SOFA-14',
        'S7', 'S8', 'S9', 'S10', 'S11', 'S12', 'S13', 'S14', 'S15', 'S16', 'S17', 'S18',
    ];

    public const CATEGORY_CAPACITIES = [
        'Platinum' => 132, // Rows N–S (144 total, S7–S18 reserved) + Front Sofa (14, fully booked)
        'Gold' => 96,      // Rows J–M (4 rows x 24 = 96 total, 0 reserved)
        'Silver' => 120,   // Rows E–I (5 rows x 24 = 120 total, 0 reserved)
        'Bronze' => 86,    // Rows A–D (14 + 72 = 86 total, 0 reserved)
    ];

    public const TOTAL_BOOKABLE_CAPACITY = 434;

    /**
     * Canonical row definitions in visual top-to-bottom hall order (Back Row A -> Stage & Sofa).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getVisualRowSpecs(): array
    {
        $rows = [];

        // Row A: Left 1..7 (7), Right 8..14 (7) -> 14 seats (Bronze)
        $rows[] = [
            'row_label' => 'A',
            'category_name' => 'Bronze',
            'seat_type' => HallSeat::TYPE_REGULAR,
            'left_range' => [1, 7],
            'right_range' => [8, 14],
            'section_start' => true,
            'section_title' => 'Bronze Section • Rows A–D',
            'landing_after' => false,
        ];

        // Rows B–D: 3 rows x 24 seats (Left 1..12, Right 13..24) -> 72 seats (Bronze)
        foreach (['B', 'C', 'D'] as $letter) {
            $rows[] = [
                'row_label' => $letter,
                'category_name' => 'Bronze',
                'seat_type' => HallSeat::TYPE_REGULAR,
                'left_range' => [1, 12],
                'right_range' => [13, 24],
                'section_start' => false,
                'section_title' => null,
                'landing_after' => false,
            ];
        }

        // Rows E–I: 5 rows x 24 seats -> 120 seats (Silver)
        foreach (['E', 'F', 'G', 'H', 'I'] as $idx => $letter) {
            $rows[] = [
                'row_label' => $letter,
                'category_name' => 'Silver',
                'seat_type' => HallSeat::TYPE_REGULAR,
                'left_range' => [1, 12],
                'right_range' => [13, 24],
                'section_start' => ($idx === 0),
                'section_title' => $idx === 0 ? 'Silver Section • Rows E–I' : null,
                'landing_after' => false,
            ];
        }

        // Rows J–M: 4 rows x 24 seats -> 96 seats (Gold)
        foreach (['J', 'K', 'L', 'M'] as $idx => $letter) {
            $rows[] = [
                'row_label' => $letter,
                'category_name' => 'Gold',
                'seat_type' => HallSeat::TYPE_REGULAR,
                'left_range' => [1, 12],
                'right_range' => [13, 24],
                'section_start' => ($idx === 0),
                'section_title' => $idx === 0 ? 'Gold Section • Rows J–M' : null,
                'landing_after' => ($letter === 'J'),
            ];
        }

        // Rows N–S: 6 rows x 24 seats -> 144 seats (Platinum, S7–S18 reserved = 132 bookable)
        foreach (['N', 'O', 'P', 'Q', 'R', 'S'] as $idx => $letter) {
            $rows[] = [
                'row_label' => $letter,
                'category_name' => 'Platinum',
                'seat_type' => HallSeat::TYPE_REGULAR,
                'left_range' => [1, 12],
                'right_range' => [13, 24],
                'section_start' => ($idx === 0),
                'section_title' => $idx === 0 ? 'Platinum VIP • Rows N–S & Front Sofa' : null,
                'landing_after' => false,
            ];
        }

        // Front Sofa Row: Left 1..7, Right 8..14 -> 14 seats (Platinum, fully booked)
        $rows[] = [
            'row_label' => 'SOFA',
            'category_name' => 'Platinum',
            'seat_type' => HallSeat::TYPE_SOFA,
            'left_range' => [1, 7],
            'right_range' => [8, 14],
            'section_start' => false,
            'section_title' => null,
            'landing_after' => false,
        ];

        return $rows;
    }

    /**
     * Build flat seat definitions with deterministic auto-assignment order (front-most first within each tier).
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildSeatDefinitions(): array
    {
        $reservedSet = array_flip(self::RESERVED_SEAT_CODES);
        $specsByRow = collect($this->getVisualRowSpecs())->keyBy('row_label');

        // Front-to-back allocation priority per category
        $allocationRowOrder = [
            'SOFA', 'S',
            'R', 'Q', 'P', 'O',
            'N', 'M', 'L', 'K',
            'J', 'I', 'H', 'G', 'F', 'E', 'D', 'C', 'B', 'A',
        ];

        $seats = [];
        $order = 1;

        foreach ($allocationRowOrder as $rowLabel) {
            $spec = $specsByRow->get($rowLabel);
            if (!$spec) {
                continue;
            }

            foreach (['LEFT' => $spec['left_range'], 'RIGHT' => $spec['right_range']] as $side => [$start, $end]) {
                for ($num = $start; $num <= $end; $num++) {
                    $code = $rowLabel === 'SOFA' ? "SOFA-{$num}" : "{$rowLabel}{$num}";
                    $seats[] = [
                        'category_name' => $spec['category_name'],
                        'seat_code' => $code,
                        'seat_type' => $spec['seat_type'],
                        'row_label' => $rowLabel,
                        'seat_number' => $num,
                        'side' => $side,
                        'display_order' => $order++,
                        'is_reserved' => isset($reservedSet[$code]),
                    ];
                }
            }
        }

        return $seats;
    }

    /**
     * Idempotently populate or synchronize all 460 physical seats for an event.
     */
    public function syncHallSeats(Event $event): void
    {
        $categoriesByName = $event->categories()
            ->get()
            ->keyBy(fn (TicketCategory $cat) => strtolower(trim($cat->name)));

        if ($categoriesByName->isEmpty()) {
            return;
        }

        $now = Carbon::now();
        $rows = [];

        foreach ($this->buildSeatDefinitions() as $def) {
            $catKey = strtolower($def['category_name']);
            $cat = $categoriesByName->get($catKey);
            if (!$cat) {
                continue;
            }

            $rows[] = [
                'event_id' => $event->id,
                'ticket_category_id' => $cat->id,
                'seat_code' => $def['seat_code'],
                'seat_type' => $def['seat_type'],
                'row_label' => $def['row_label'],
                'seat_number' => $def['seat_number'],
                'side' => $def['side'],
                'display_order' => $def['display_order'],
                'is_reserved' => $def['is_reserved'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {
            HallSeat::upsert(
                $rows,
                ['event_id', 'seat_code'],
                ['ticket_category_id', 'seat_type', 'row_label', 'seat_number', 'side', 'display_order', 'is_reserved', 'updated_at']
            );
        }
    }

    /**
     * Map currently booked and actively held seat codes to their occupancy state.
     *
     * @return array<string, string>
     */
    public function getOccupiedSeatMap(Event $event): array
    {
        $occupied = [];

        $heldRows = InventoryHold::query()
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '>', Carbon::now())
            ->whereNotNull('seat_codes')
            ->whereHas('booking', fn ($q) => $q->where('event_id', $event->id)->where('is_attending', true))
            ->pluck('seat_codes');

        foreach ($heldRows as $seatList) {
            if (!is_array($seatList)) {
                continue;
            }
            foreach ($seatList as $code) {
                $codeStr = strtoupper(trim((string) $code));
                if ($codeStr !== '') {
                    $occupied[$codeStr] = 'HELD';
                }
            }
        }

        $issuedCodes = Ticket::query()
            ->whereNotNull('seat_code')
            ->whereIn('status', [Ticket::STATUS_ISSUED, Ticket::STATUS_CHECKED_IN])
            ->whereHas('booking', fn ($q) => $q->where('event_id', $event->id)->where('is_attending', true))
            ->pluck('seat_code');

        foreach ($issuedCodes as $code) {
            $codeStr = strtoupper(trim((string) $code));
            if ($codeStr !== '') {
                $occupied[$codeStr] = 'BOOKED';
            }
        }

        return $occupied;
    }

    /**
     * Build complete interactive seat map data grouped in visual row order for the public /event view.
     *
     * @param Collection<int, TicketCategory> $categories
     * @return array{
     *     rows: array<int, array<string, mixed>>,
     *     reserved_count: int,
     *     bookable_capacity: int
     * }
     */
    public function getPublicSeatMap(Event $event, Collection $categories): array
    {
        if (HallSeat::where('event_id', $event->id)->count() === 0) {
            $this->syncHallSeats($event);
        }

        $categoriesByName = $categories->keyBy(fn ($c) => strtolower(trim($c->name)));
        $categoriesById = $categories->keyBy('id');
        $occupiedMap = $this->getOccupiedSeatMap($event);

        $hallSeats = HallSeat::where('event_id', $event->id)
            ->get()
            ->keyBy('seat_code');

        $reservedSet = array_flip(self::RESERVED_SEAT_CODES);
        $visualRows = [];
        $bookableCount = 0;
        $reservedCount = 0;

        foreach ($this->getVisualRowSpecs() as $spec) {
            $defaultCat = $categoriesByName->get(strtolower($spec['category_name']));
            $leftSeats = [];
            $rightSeats = [];

            foreach (['LEFT' => $spec['left_range'], 'RIGHT' => $spec['right_range']] as $side => [$start, $end]) {
                for ($num = $start; $num <= $end; $num++) {
                    $code = $spec['row_label'] === 'SOFA' ? "SOFA-{$num}" : ($spec['row_label'] . $num);
                    $seatModel = $hallSeats->get($code);
                    $cat = ($seatModel && $categoriesById->has($seatModel->ticket_category_id))
                        ? $categoriesById->get($seatModel->ticket_category_id)
                        : $defaultCat;

                    $isPreReserved = $seatModel ? (bool) $seatModel->is_reserved : isset($reservedSet[$code]);
                    $occupiedState = $occupiedMap[$code] ?? null;

                    if ($isPreReserved) {
                        $status = $spec['seat_type'] === HallSeat::TYPE_SOFA ? 'BOOKED' : 'RESERVED';
                        $reservedCount++;
                    } elseif ($occupiedState !== null) {
                        $status = $occupiedState; // BOOKED or HELD
                        $bookableCount++;
                    } else {
                        $status = 'AVAILABLE';
                        $bookableCount++;
                    }

                    $seatData = [
                        'code' => $code,
                        'label' => $spec['row_label'] === 'SOFA' ? "Sofa {$num}" : $code,
                        'num' => $num,
                        'side' => $side,
                        'type' => $spec['seat_type'],
                        'category_id' => $cat?->id,
                        'category_name' => $cat?->name ?? $spec['category_name'],
                        'price_paise' => (int) ($cat?->price_paise ?? 0),
                        'status' => $status,
                    ];

                    if ($side === 'LEFT') {
                        $leftSeats[] = $seatData;
                    } else {
                        $rightSeats[] = $seatData;
                    }
                }
            }

            $visualRows[] = [
                'row_label' => $spec['row_label'],
                'display_row' => $spec['row_label'] === 'SOFA' ? 'SOFA' : $spec['row_label'],
                'seat_type' => $spec['seat_type'],
                'category_id' => $defaultCat?->id,
                'category_name' => $defaultCat?->name ?? $spec['category_name'],
                'price_paise' => (int) ($defaultCat?->price_paise ?? 0),
                'section_start' => $spec['section_start'],
                'section_title' => $spec['section_title'],
                'landing_after' => $spec['landing_after'],
                'left_seats' => $leftSeats,
                'right_seats' => $rightSeats,
            ];
        }

        return [
            'rows' => $visualRows,
            'reserved_count' => $reservedCount,
            'bookable_capacity' => $bookableCount,
        ];
    }
}
