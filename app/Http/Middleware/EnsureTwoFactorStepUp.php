<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Requires a fresh second-factor confirmation before a sensitive admin action
 * (e.g. payout approval). Admins without 2FA enabled pass through — enrolment is
 * opt-in — so this only adds friction for those who have it on.
 */
class EnsureTwoFactorStepUp
{
    /** How long a step-up confirmation stays valid, in seconds. */
    private const TTL = 300;

    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if ($admin && $admin->hasTwoFactorEnabled()) {
            $verifiedAt = (int) $request->session()->get('2fa:stepup_at', 0);

            if (time() - $verifiedAt > self::TTL) {
                $request->session()->put('2fa:stepup_intended', $request->fullUrl());

                return redirect()->route('admin.2fa.step_up');
            }
        }

        return $next($request);
    }
}
