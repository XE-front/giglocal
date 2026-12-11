<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Gig;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GigPageController extends Controller
{
    public function __invoke(Request $request, Gig $gig): Response
    {
        $viewer = $request->user();
        $isOwn = (int) $gig->user_id === (int) $viewer->id;

        // Drafts and paused gigs are only visible to their owner.
        abort_unless($isOwn || $gig->isPublic(), 404);

        if (! $isOwn) {
            Gig::withoutTimestamps(fn () => $gig->increment('views_count'));
        }

        $reputation = $gig->user->reputation();

        // Only public details are sent: no street address or email.
        return Inertia::render('Browsing/GigDetails', [
            'gig' => $gig->toCard($viewer->id) + [
                'availability' => $gig->availability?->toDateString() > Booking::today()
                    ? 'From '.$gig->availability->toFormattedDateString()
                    : 'Available now',
                'earliest_date' => max(Booking::today(), $gig->availability?->toDateString() ?? ''),
                'is_public' => $gig->isPublic(),
                'requested' => Booking::where('gig_id', $gig->id)
                    ->where('customer_id', $viewer->id)
                    ->where('status', 'pending')
                    ->exists(),
            ],
            'provider' => [
                'id' => $gig->user->id,
                'name' => $gig->user->name,
                'member_since' => $gig->user->created_at->format('F Y'),
                'rating' => $reputation['rating'],
                'count' => $reputation['count'],
                'completed' => $reputation['completed'],
            ],
            'reviews' => Review::where('gig_id', $gig->id)
                ->with('reviewer')
                ->latest('id')
                ->get()
                ->map(fn (Review $review) => User::presentReview($review)),
        ]);
    }
}
