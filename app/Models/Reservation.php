<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['meeting_room_id', 'customer_id', 'start_time', 'end_time', 'purpose', 'status', 'notes'])]
class Reservation extends Model
{
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function meetingRoom()
    {
        return $this->belongsTo(MeetingRoom::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
