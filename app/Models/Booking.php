<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'gig_id',
        'customer_id',
        'date',
        'message',
        'status',
        'price',
        'price_type',
        'completed_at',
    ];

    protected $casts = [
        'date' => 'date',
        'completed_at' => 'datetime',
    ];

    /** Today's date where the users are, as YYYY-MM-DD. */
    public static function today(): string
    {
        return now('Asia/Manila')->toDateString();
    }

    /** Either side may mark an accepted booking as done once its day has come. */
    public function canComplete(): bool
    {
        return $this->status === 'accepted'
            && $this->completed_at === null
            && $this->date->toDateString() <= self::today();
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function gig()
    {
        return $this->belongsTo(Gig::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
