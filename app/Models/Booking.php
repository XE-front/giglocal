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
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /** Today's date where the users are, as YYYY-MM-DD. */
    public static function today(): string
    {
        return now('Asia/Manila')->toDateString();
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
