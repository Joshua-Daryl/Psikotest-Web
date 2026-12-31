<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthActionController extends Controller
{
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, ['id', 'en'], true)) {
            $request->session()->put('locale', $locale);
            if ($request->user()) {
                $request->user()->forceFill(['locale' => $locale])->save();
            }
        }

        return back();
    }
}
