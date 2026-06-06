<?php

namespace App\Http\Controllers\BackEnd\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\BasicSettings\Basic;
use App\Services\TwoFactor\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Admin two-factor authentication (TOTP).
 *
 * Enrolment is opt-in from the profile area. Once enabled, login requires a
 * second factor and sensitive actions (payout approval) require a fresh step-up
 * code — see EnsureTwoFactorStepUp. Recovery codes are single-use.
 */
class TwoFactorController extends Controller
{
    public function __construct(private TotpService $totp)
    {
    }

    /* ----------------------------------------------------------------------
     | Enrolment (authenticated admin)
     |----------------------------------------------------------------------*/

    public function index()
    {
        return view('backend.admin.two-factor.index', [
            'admin' => Auth::guard('admin')->user(),
            'recoveryCodes' => session('2fa:recovery_codes'),
        ]);
    }

    public function setup(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->hasTwoFactorEnabled()) {
            return redirect()->route('admin.2fa.index');
        }

        // Hold the candidate secret in the session until a code confirms the
        // admin's authenticator is in sync; only then is it persisted.
        $secret = $request->session()->get('2fa:setup_secret') ?: $this->totp->generateSecret();
        $request->session()->put('2fa:setup_secret', $secret);

        $issuer = Basic::query()->pluck('website_title')->first() ?: config('app.name');
        $uri = $this->totp->otpauthUri($issuer, $admin->email, $secret);

        return view('backend.admin.two-factor.setup', compact('secret', 'uri'));
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $admin = Auth::guard('admin')->user();
        $secret = (string) $request->session()->get('2fa:setup_secret');

        if ($secret === '' || ! $this->totp->verify($secret, $request->input('code'))) {
            return redirect()->route('admin.2fa.setup')->with('alert', 'That code was not valid. Try again.');
        }

        $recoveryCodes = $this->totp->generateRecoveryCodes();

        Admin::whereKey($admin->id)->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ]);

        $request->session()->forget('2fa:setup_secret');
        // Surface recovery codes exactly once.
        $request->session()->flash('2fa:recovery_codes', $recoveryCodes);

        return redirect()->route('admin.2fa.index')->with('success', 'Two-factor authentication is now enabled.');
    }

    public function disable(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        $admin = Auth::guard('admin')->user();

        if (! Hash::check($request->input('password'), $admin->password)) {
            return redirect()->route('admin.2fa.index')->with('alert', 'Password incorrect; two-factor was not disabled.');
        }

        Admin::whereKey($admin->id)->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return redirect()->route('admin.2fa.index')->with('success', 'Two-factor authentication has been disabled.');
    }

    public function regenerateRecoveryCodes(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin->hasTwoFactorEnabled()) {
            return redirect()->route('admin.2fa.index');
        }

        $recoveryCodes = $this->totp->generateRecoveryCodes();

        Admin::whereKey($admin->id)->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        $request->session()->flash('2fa:recovery_codes', $recoveryCodes);

        return redirect()->route('admin.2fa.index')->with('success', 'New recovery codes generated.');
    }

    /* ----------------------------------------------------------------------
     | Login challenge (after password, before session is granted)
     |----------------------------------------------------------------------*/

    public function challenge(Request $request)
    {
        if (! $request->session()->has('2fa:login_id')) {
            return redirect()->route('admin.login');
        }

        return view('backend.auth.two-factor-challenge');
    }

    public function verifyChallenge(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $adminId = $request->session()->get('2fa:login_id');
        $admin = $adminId ? Admin::find($adminId) : null;

        if (! $admin || ! $admin->hasTwoFactorEnabled()) {
            $request->session()->forget('2fa:login_id');

            return redirect()->route('admin.login');
        }

        if (! $this->passesSecondFactor($admin, $request->input('code'))) {
            return redirect()->route('admin.2fa.challenge')->with('alert', 'Invalid authentication code.');
        }

        if ($admin->status == 0) {
            $request->session()->forget('2fa:login_id');

            return redirect()->route('admin.login')->with('alert', 'Sorry, your account has been deactivated!');
        }

        $request->session()->forget('2fa:login_id');
        Auth::guard('admin')->loginUsingId($admin->id);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /* ----------------------------------------------------------------------
     | Step-up (re-confirm before a sensitive action)
     |----------------------------------------------------------------------*/

    public function stepUp()
    {
        return view('backend.auth.two-factor-step-up');
    }

    public function verifyStepUp(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $admin = Auth::guard('admin')->user();

        if (! $admin->hasTwoFactorEnabled() || ! $this->passesSecondFactor($admin, $request->input('code'))) {
            return redirect()->route('admin.2fa.step_up')->with('alert', 'Invalid authentication code.');
        }

        $request->session()->put('2fa:stepup_at', now()->timestamp);

        $intended = $request->session()->pull('2fa:stepup_intended');

        return $intended ? redirect()->to($intended) : redirect()->route('admin.dashboard');
    }

    /**
     * Accept either a current TOTP code or a single-use recovery code (which is
     * then consumed). Shared by the login challenge and step-up.
     */
    private function passesSecondFactor(Admin $admin, string $code): bool
    {
        if ($this->totp->verify((string) $admin->two_factor_secret, $code)) {
            return true;
        }

        $submitted = strtoupper(trim($code));
        $codes = (array) ($admin->two_factor_recovery_codes ?? []);

        foreach ($codes as $i => $recovery) {
            if (hash_equals(strtoupper((string) $recovery), $submitted)) {
                unset($codes[$i]);
                Admin::whereKey($admin->id)->update([
                    'two_factor_recovery_codes' => encrypt(json_encode(array_values($codes))),
                ]);

                return true;
            }
        }

        return false;
    }
}
