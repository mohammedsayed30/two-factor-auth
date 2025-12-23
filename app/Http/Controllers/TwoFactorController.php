<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    public function showEnable()
    {
        return view('2fa.enable');
    }

   public function enable()
   {
    $user = Auth::user();

    $google2fa = new Google2FA();

    // Step 1: Generate a new secret key
    $secret = $google2fa->generateSecretKey();

    // Step 2: Save it encrypted in database
    $user->google2fa_secret = encrypt($secret);
    $user->save();

    // Step 3: Generate the OTPAuth URL (used to create QR code)
    $otpAuthUrl = $google2fa->getQRCodeUrl(
        config('app.name'),  // App name (issuer)
        $user->email,        // Account name (user identifier)
        $secret              // Secret key
    );

    // Step 4: Convert OTPAuth URL into a Google Charts QR code image
    $qrCode = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($otpAuthUrl);

    // Step 5: Send to Blade view
    return view('2fa.enable', compact('qrCode', 'secret'));
   }
    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $google2fa = new Google2FA();
        $user = Auth::user();

        if (! $google2fa->verifyKey(decrypt($user->google2fa_secret), $request->code, $window = 0)) {
            return back()->withErrors(['code' => 'Invalid code']);
        }

        $user->google2fa_enabled = true;
        $user->save();

        return redirect('/dashboard')->with('success', '2FA enabled');
    }

    public function showVerify()
    {
        return view('2fa.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::find(session('2fa:user:id'));
        $google2fa = new Google2FA();

        if (! $google2fa->verifyKey(decrypt($user->google2fa_secret), $request->code, $window = 0)) {
            return back()->withErrors(['code' => 'Invalid code']);
        }

        Auth::login($user);
        session()->forget('2fa:user:id');

        return redirect('/dashboard');
    }
}
