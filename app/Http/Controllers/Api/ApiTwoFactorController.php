<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class ApiTwoFactorController extends Controller
{
    //
    public function status($user_id)
    {
        $user = User::find($user_id);

        return response()->json([
            '2fa_enabled' => (bool) $user->google2fa_enabled,
        ]);
    }

    // Enable 2FA for the user
    public function enable($id)
    {
        $user = User::find($id);

        //check if user enabled 2FA
        if ($user->google2fa_enabled) {
            return response()->json(['message' => '2FA is already enabled'], 400);
        }

        //generate secret and enable 2FA
        $google2fa = new Google2FA();


        $secret = $google2fa->generateSecretKey();

        // Save it encrypted in database
        $user->google2fa_secret = encrypt($secret);
        $user->save();

        $otpAuthUrl = $google2fa->getQRCodeUrl(
            config('app.name'),  // App name (issuer)
            $user->email,        // Account name (user identifier)
            $secret              // Secret key
        );

        $qrCode = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($otpAuthUrl);

        //return qr code and secret
        return response()->json([
            'message' => '2FA enabled successfully',
            'qr_code' => $qrCode,
            'secret' => $secret,
        ]);

    }

    public function verify(Request $request, $id)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::findOrFail($id);
        $google2fa = new Google2FA();

        // Verify the code
        if (!$google2fa->verifyKey(decrypt($user->google2fa_secret), $request->code, $window = 0)) {
            return response()->json(['error' => 'Invalid code'], 401);
        }

        // Enable 2FA if not already enabled
        if (!$user->google2fa_enabled) {
            $user->google2fa_enabled = true;
            $user->save();
            return response()->json(['message' => '2FA confirmed and enabled successfully']);
        }

        return response()->json(['message' => '2FA verified successfully']);
    }
}
