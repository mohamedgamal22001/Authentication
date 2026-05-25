<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class GithubAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('github')->redirect();
    }

    public function callback()
    {
        try {
            $githubUser = Socialite::driver('github')->user();

            $user = User::where('email', $githubUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $githubUser->getName(),
                    'email' => $githubUser->getEmail(),
                    'password' => Hash::make(Str::random(8)),
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user);

            return redirect()->route('profile')->with('success', 'تم تسجيل الدخول بنجاح عبر GitHub!');

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
