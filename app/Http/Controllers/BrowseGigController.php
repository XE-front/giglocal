<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\Booking;
use App\Models\Gig;
use App\Models\GigsCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BrowseGigController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $today = Booking::today();
        $requested = Booking::where('customer_id', $request->user()->id)
            ->where('status', 'pending')
            ->pluck('gig_id')
            ->flip();

        // Only public details are sent: no street address or email.
        $gigs = Gig::where('post_status', 'posted')
            ->where('status', 'active')
            ->with(['category', 'user'])
            ->latest()
            ->get()
            ->map(fn (Gig $gig) => [
                'id' => $gig->id,
                'title' => $gig->title,
                'description' => $gig->description,
                'category' => $gig->category?->name,
                'provider' => $gig->user->name,
                'barangay' => $gig->barangay,
                'price' => (float) $gig->price,
                'price_type' => $gig->price_type,
                'availability' => $gig->availability?->isFuture()
                    ? 'From '.$gig->availability->toFormattedDateString()
                    : 'Available now',
                'earliest_date' => max($today, $gig->availability?->toDateString() ?? ''),
                'requested' => $requested->has($gig->id),
                'rating' => (float) $gig->rating_avg,
                'reviews' => (int) $gig->total_reviews,
                'image_url' => $gig->image ? asset('storage/'.$gig->image) : null,
                'is_own' => (int) $gig->user_id === (int) $request->user()->id,
            ]);

        return Inertia::render('Browsing/BrowseGig', [
            'gigs' => $gigs,
            'categories' => GigsCategory::orderBy('id')->pluck('name'),
            'barangays' => Barangay::orderBy('barangay_name')->pluck('barangay_name'),
            'initialCategory' => $request->string('category')->toString(),
        ]);
    }
}
