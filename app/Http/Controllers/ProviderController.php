<?php

namespace App\Http\Controllers;

use App\Models\Gig;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProviderController extends Controller
{
    public function __invoke(Request $request, User $user): Response
    {
        $viewer = $request->user();
        $gigs = Gig::where('user_id', $user->id)
            ->where('post_status', 'posted')
            ->where('status', 'active')
            ->with(['category', 'user'])
            ->latest()
            ->get();
        $reputation = $user->reputation();

        // People who have never offered anything have no public page.
        abort_unless($user->is($viewer) || $gigs->isNotEmpty() || $reputation['count'] > 0, 404);

        // Never send the email address.
        return Inertia::render('Browsing/ProviderProfile', [
            'provider' => [
                'name' => $user->name,
                'member_since' => $user->created_at->format('F Y'),
            ],
            'reputation' => $reputation,
            'gigs' => $gigs->map(fn (Gig $gig) => $gig->toCard($viewer->id)),
        ]);
    }
}
