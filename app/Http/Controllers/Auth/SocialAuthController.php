<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $driver)
    {    if (!in_array($driver, ['google', 'github', 'facebook'])) {
            return redirect()->route('login')->with('error', 'The driver is not supported.');
        }
        return Socialite::driver($driver)->redirect();
    }
 
    public function callback(string $driver)
    {
        try {
            $driverUser = Socialite::driver($driver)->user();

            $user = User::where('email', $driverUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $driverUser->getName(),
                    'email' => $driverUser->getEmail(),
                    'password' => Hash::make(Str::random(8)),
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user);

            return redirect()->route('profile')->with('success', 'تم تسجيل الدخول بنجاح عبر Google!');

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
