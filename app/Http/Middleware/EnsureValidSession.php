<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidSession
{
    /**
     * Runs after the "auth" middleware. Verifies that the session holds the
     * data stored at login ("user") and that it belongs to the logged-in user.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $sessionUser = $request->session()->get('user');

        if ($sessionUser === null) {
            // Logged back in by the "remember me" cookie: the session is new, so rebuild it.
            $request->session()->put('user', $user->toSessionData());
        } elseif ((int) ($sessionUser['id'] ?? 0) !== $user->id) {
            return $this->endSession($request);
        }

        return $next($request);
    }

    private function endSession(Request $request): Response
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Session expired.'], 401);
        }

        return redirect()->route('login')->with('error', 'Your session has expired. Please log in again.');
    }
}
