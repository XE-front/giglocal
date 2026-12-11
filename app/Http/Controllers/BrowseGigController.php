<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\Gig;
use App\Models\GigsCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BrowseGigController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Only public details are sent: no street address or email.
        $gigs = Gig::where('post_status', 'posted')
            ->where('status', 'active')
            ->with(['category', 'user'])
            ->latest()
            ->get()
            ->map(fn (Gig $gig) => $gig->toCard($request->user()->id));

        return Inertia::render('Browsing/BrowseGig', [
            'gigs' => $gigs,
            'categories' => GigsCategory::orderBy('id')->pluck('name'),
            'barangays' => Barangay::orderBy('barangay_name')->pluck('barangay_name'),
            'initialCategory' => $request->string('category')->toString(),
        ]);
    }
}
