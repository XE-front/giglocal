<?php

namespace App\Http\Controllers;

use App\Models\Gig;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $gigs = Gig::where('user_id', $request->user()->id)
            ->with('category')
            ->latest()
            ->get();

        $posted = $gigs->where('post_status', 'posted');

        return Inertia::render('Dashboard', [
            'stats' => [
                'activeGigs' => $posted->where('status', 'active')->count(),
                'drafts' => $gigs->where('post_status', 'draft')->count(),
                'views' => (int) $gigs->sum('views_count'),
                'reviews' => (int) $gigs->sum('total_reviews'),
            ],
            'recentGigs' => $gigs->take(5)->map(fn (Gig $gig) => [
                'id' => $gig->id,
                'title' => $gig->title,
                'category' => $gig->category?->name,
                'price' => $gig->price,
                'price_type' => $gig->price_type,
                'state' => match (true) {
                    $gig->post_status === 'draft' => 'Draft',
                    $gig->post_status === 'archived' => 'Archived',
                    $gig->status === 'active' => 'Active',
                    default => 'Paused',
                },
            ])->values(),
        ]);
    }
}
