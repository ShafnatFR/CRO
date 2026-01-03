<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HashFactory, Notifiable;

    protected $fillable = [
        'user_id',
        'resources_id',
        'start_time',
        'end_time',
        'day',
        'keterangan',
        'status',
    ];

    /**
     * Get the user that owns the Booking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'foreign_key', 'other_key');
    }

    /**
     * Get the user that owns the Booking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function resouce(): BelongsTo
    {
        return $this->belongsTo(Resouce::class, 'foreign_key', 'other_key');
    }
}
