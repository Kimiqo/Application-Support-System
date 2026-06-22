<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppearanceController extends Controller
{
    public function edit(Request $request)
    {
        return view('settings.appearance', [
            'currentAppearance' => $request->cookie('appearance') ?? 'system',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'appearance' => ['required', 'in:light,dark,system'],
        ]);

        return redirect()->route('appearance.edit')
            ->withCookie(cookie('appearance', $request->input('appearance'), 525600));
    }
}
