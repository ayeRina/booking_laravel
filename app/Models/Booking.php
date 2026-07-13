<?php

namespace App\Models;

use App\Notifications\BookingStatusUpdatedNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service',
        'booking_date',
        'check_out',
        'guests',
        'phone',
        'notes',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'check_out' => 'date',
        'guests' => 'integer',
    ];

    protected static function booted(): void
    {
        // Notification is sent synchronously from the controller to allow
        // proper error handling and admin feedback. Do not send from model.
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = Str::title($value);
    }
}