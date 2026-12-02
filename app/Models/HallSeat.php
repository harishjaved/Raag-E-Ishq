<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HallSeat extends Model
{
    public const TYPE_SOFA = 'SOFA';
    public const TYPE_REGULAR = 'REGULAR';

    protected $fillable = [
        'event_id',
        'ticket_category_id',
        'seat_code',
        'seat_type',
        'row_label',
        'seat_number',
        'side',
        'display_order',
        'is_reserved',
    ];

    protected function casts(): array
    {
        return [
            'seat_number' => 'integer',
            'display_order' => 'integer',
            'is_reserved' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }
}
