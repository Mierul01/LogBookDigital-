<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
    /** Open one of the sample accounts (live demo only). */
    public function enter(Request $request, string $role): RedirectResponse
    {
        abort_unless(config('logbook.demo'), 404);

        $username = config("logbook.demo_accounts.{$role}");
        abort_if($username === null, 404);

        $user = User::where('username', $username)->where('role', $role)->firstOrFail();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        Auth::login($user);
        $request->session()->regenerate();
        // Only visitors who came in through View demo get the demo bar; signing in on the login page does not show it.
        $request->session()->put('demo_bar', true);

        return redirect()->route('dashboard');
    }
}
