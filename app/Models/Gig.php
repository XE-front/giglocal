<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gig extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category_id',
        'description',
        'street',
        'barangay',
        'price',
        'price_type',
        'availability',
        'status',
        'post_status',
        'image',
        'rating_avg',
        'total_reviews',
        'completion_count',
        'views_count',
    ];

    protected $casts = [
        'availability' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(GigsCategory::class, 'category_id');
    }

    public function isPublic(): bool
    {
        return $this->post_status === 'posted' && $this->status === 'active';
    }

    /** The public details shown on a gig card. */
    public function toCard(int $viewerId): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category?->name,
            'provider' => $this->user->name,
            'barangay' => $this->barangay,
            'price' => (float) $this->price,
            'price_type' => $this->price_type,
            'rating' => (float) $this->rating_avg,
            'reviews' => (int) $this->total_reviews,
            'image_url' => $this->image ? asset('storage/'.$this->image) : null,
            'is_own' => (int) $this->user_id === $viewerId,
        ];
    }
}
