<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Gig;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $present = fn (Booking $booking, string $person) => [
            'id' => $booking->id,
            'service' => $booking->gig->title,
            'person' => $person,
            'date' => $booking->date->toFormattedDateString(),
            'is_past' => $booking->date->toDateString() < Booking::today(),
            'message' => $booking->message,
            'price' => (float) $booking->price,
            'price_type' => $booking->price_type,
            'status' => $booking->completed_at ? 'completed' : $booking->status,
            'gig_id' => $booking->gig->isPublic() ? $booking->gig_id : null,
            'can_complete' => $booking->canComplete(),
            'review' => $booking->review?->only(['rating', 'comment']),
        ];

        return Inertia::render('Booking/BookingList', [
            'received' => Booking::whereRelation('gig', 'user_id', $userId)
                ->with(['gig', 'customer', 'review'])
                ->latest('id')
                ->get()
                ->map(fn (Booking $booking) => $present($booking, $booking->customer->name)),
            'sent' => Booking::where('customer_id', $userId)
                ->with(['gig.user', 'review'])
                ->latest('id')
                ->get()
                ->map(fn (Booking $booking) => $present($booking, $booking->gig->user->name)),
        ]);
    }

    public function store(Request $request, Gig $gig): RedirectResponse
    {
        // Hidden gigs cannot be booked, and nobody books their own.
        abort_unless($gig->post_status === 'posted' && $gig->status === 'active', 404);
        abort_if((int) $gig->user_id === (int) $request->user()->id, 403);

        $earliest = max(Booking::today(), $gig->availability?->toDateString() ?? '');

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$earliest],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $waiting = Booking::where('gig_id', $gig->id)
            ->where('customer_id', $request->user()->id)
            ->where('status', 'pending')
            ->exists();

        if ($waiting) {
            throw ValidationException::withMessages([
                'date' => 'You already have a request waiting for this gig.',
            ]);
        }

        Booking::create($validated + [
            'gig_id' => $gig->id,
            'customer_id' => $request->user()->id,
            'price' => $gig->price,
            'price_type' => $gig->price_type,
        ]);

        return redirect()->route('booking-list')->with('success', 'Booking request sent.');
    }

    public function respond(Request $request, Booking $booking): RedirectResponse
    {
        // Only the owner of the gig may answer a request, and only once.
        Gate::authorize('update', $booking->gig);
        abort_unless($booking->status === 'pending', 409);

        $validated = $request->validate(['status' => ['required', 'in:accepted,declined']]);

        $booking->update($validated);

        return back()->with('success', 'Request '.$validated['status'].'.');
    }

    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $userId = (int) $request->user()->id;
        abort_unless($userId === (int) $booking->customer_id || $userId === (int) $booking->gig->user_id, 403);
        abort_unless($booking->canComplete(), 409);

        $booking->update(['completed_at' => now()]);
        Gig::withoutTimestamps(fn () => $booking->gig->increment('completion_count'));

        return back()->with('success', 'Marked as done.');
    }

    public function review(Request $request, Booking $booking): RedirectResponse
    {
        // Only the customer rates, only after the job, and only once.
        abort_unless((int) $request->user()->id === (int) $booking->customer_id, 403);
        abort_unless($booking->completed_at !== null && ! $booking->review()->exists(), 409);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $gig = $booking->gig;

        Review::create($validated + [
            'provider_id' => $gig->user_id,
            'reviewer_id' => $booking->customer_id,
            'gig_id' => $gig->id,
            'booking_id' => $booking->id,
            'gig_title' => $gig->title,
        ]);

        $ratings = Review::where('gig_id', $gig->id)->pluck('rating');
        Gig::withoutTimestamps(fn () => $gig->update([
            'rating_avg' => round($ratings->avg(), 1),
            'total_reviews' => $ratings->count(),
        ]));

        return back()->with('success', 'Thanks for your review.');
    }
}
