<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resources extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'type',
        'min_booking_hours',
        'max_booking_hours',
        'available',
        'require_approval',
    ];

    public function bookings()
    {
        return $this->hashMany(Booking::class);
    }

    public function waitingListTable()
    {
        return $this->hashMany(waitingListTable::class);
    }
}
