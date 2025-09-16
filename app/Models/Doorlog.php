<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoorLog extends Model
{
    protected $table = 'doorlogs';
    protected $fillable = ['booking_id', 'accessed_at', 'access_type'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
