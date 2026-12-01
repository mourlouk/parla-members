<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CookieConsentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['analytics' => ['required', 'boolean']]);

        $request->user()?->cookieConsent()->updateOrCreate([], [
            'analytics' => $data['analytics'],
            'consented_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
