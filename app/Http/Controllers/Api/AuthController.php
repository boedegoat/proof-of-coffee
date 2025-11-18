<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BlockchainClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;

class AuthController extends Controller
{
    public function __construct(
        private readonly BlockchainClient $blockchainClient,
    ) {}

    public function loginOtp(Request $request)
    {
        $validated = $request->validate(
            [
                "email" => ["required", "email:rfc,dns"],
            ],
            [
                "email.email" => "Email invalid",
            ],
        );

        $data = $this->blockchainClient->login($validated["email"]);
        $verificationToken = $data["verificationToken"];

        return redirect()
            ->route("verify-otp", ["verificationToken" => $verificationToken])
            ->with("status", "OTP sent to your email")
            ->with("status_type", "success");
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            "verificationToken" => ["required", "string"],
            "otp" => ["required", "string", "regex:/^\d{6}$/"],
        ]);

        $verifyOtpData = $this->blockchainClient->verifyOtp(
            $validated["verificationToken"],
            $validated["otp"],
        );

        // extract email from verificationToken
        $parts = explode(".", $validated["verificationToken"]);
        $payload = $parts[1];
        $payload = base64_decode($payload);
        $payloadJson = json_decode($payload, true);
        $email = $payloadJson["email"] ?? null;

        if (!$email) {
            throw new Exception("Email not found in token");
        }

        if (!$verifyOtpData["isWalletCreated"]) {
            $createWalletData = $this->blockchainClient->createWallet(
                $verifyOtpData["accessToken"],
            );
            $walletAddress = $createWalletData["address"];
            $walletToken = $createWalletData["walletToken"];
        } else {
            $walletAddress = $verifyOtpData["address"];
            $walletToken = $verifyOtpData["walletToken"];
        }

        // get or create email
        $user = User::firstOrCreate(
            ["email" => $email],
            [
                "name" => "guest",
                "wallet_address" => $walletAddress,
            ],
        );

        if (! $user->wallet_address) {
            $user->wallet_address = $walletAddress;
            $user->save();
        }

        Auth::login($user, true);

        $targetRoute = ($user->name === 'guest' || empty($user->phone_number))
            ? 'welcome'
            : 'orders.history';

        return redirect()
            ->route($targetRoute)
            ->cookie(
                "wallet_token",
                $walletToken,
                60 * 24 * 30,
                "/",
                config("session.domain"),
                app()->isProduction(),
                true,
                false,
                "Lax",
            );
    }

    public function logout(Request $request)
    {
        Auth::logout(); // invalidates session + remember cookie + clears remember_token
        return redirect("/")
            ->with("status", "Logged out")
            ->with("status_type", "success")
            ->withoutCookie("wallet_token");
    }
}
