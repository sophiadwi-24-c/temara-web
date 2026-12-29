<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounselingBooking extends Model
{
    use HasFactory;

    protected $table = 'counseling_bookings';

    protected $fillable = [
        'user_id',
        'counselor_name',
        'topic',
        'booking_date',
        'booking_time',
        'notes',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}