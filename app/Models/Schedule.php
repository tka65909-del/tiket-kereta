<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public function train() {
    return $this->belongsTo(Train::class);
}
public function bookings() {
    return $this->hasMany(Booking::class);
}
}
