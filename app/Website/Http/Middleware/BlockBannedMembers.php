<?php

namespace App\Website\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Signs out a member whose account was banned or deleted while they were signed in. */
class BlockBannedMembers
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('up')) {
            return $next($request);
        }

        $member = Auth::guard('member')->user();
        if (! $member?->isBlocked()) {
            return $next($request);
        }

        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json($member->blockedResponse(), 403);
        }

        return redirect()->route('login-form')->with('account_blocked', $member->blockedMessage());
    }
}
