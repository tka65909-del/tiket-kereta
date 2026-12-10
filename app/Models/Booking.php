<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Tambahkan baris ini di dalam class Booking
    protected $fillable = [
        'user_id',
        'schedule_id',
        'seat_booked',
        'total_price',
        'status',
        'payment_method',
        'payment_code',
    ];
    public function user() { return $this->belongsTo(User::class); }
public function schedule() { return $this->belongsTo(Schedule::class); }
}
