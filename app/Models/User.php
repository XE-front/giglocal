<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /** Ratings and finished jobs for this person as a provider. */
    public function reputation(): array
    {
        $reviews = Review::where('provider_id', $this->id)->with('reviewer')->latest('id')->get();

        return [
            'rating' => $reviews->isEmpty() ? null : round($reviews->avg('rating'), 1),
            'count' => $reviews->count(),
            'completed' => Booking::whereRelation('gig', 'user_id', $this->id)
                ->whereNotNull('completed_at')
                ->count(),
            'reviews' => $reviews->map(fn (Review $review) => self::presentReview($review))->all(),
        ];
    }

    public static function presentReview(Review $review): array
    {
        return [
            'id' => $review->id,
            'reviewer' => $review->reviewer->name,
            'rating' => $review->rating,
            'comment' => $review->comment,
            'gig_title' => $review->gig_title,
            'date' => $review->created_at->toFormattedDateString(),
        ];
    }
}
