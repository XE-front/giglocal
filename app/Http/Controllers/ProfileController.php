<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return inertia('ProfilePage', [
            'user' => $user,
            'reputation' => $user->reputation(),
        ]);
    }
}
