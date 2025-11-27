<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {

        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        if ($user) {
            $user->last_login_at = now();
            $user->save();

            \App\Jobs\LogActivity::dispatch($user->id, 'login_heavy', [
                'ip' => $request->ip(),
                'ua' => (string) $request->userAgent(),
            ]);

            \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
                'user_id' => $user->id,
                'action' => 'login',
                'payload' => json_encode(['ip' => $request->ip()]),
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
                'is_heavy' => false,
            ]);
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $userId = optional($request->user())->id;

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
            'user_id' => $userId,
            'action' => 'logout',
            'payload' => json_encode([]),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        return redirect('/auth/logout');
    }
}
