<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;

class GoogleAuthController extends Controller
{
public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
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
