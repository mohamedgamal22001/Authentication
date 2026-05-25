<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;

class FaceBookAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function callback()
    {
        try {
            $user = Socialite::driver('facebook')->user();

            $existingUser = User::where('email', $user->getEmail())->first();
            if ($existingUser) {

            } else {
                $user = User::create([
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'password' => bcrypt(str()->random(16)),
                ]);

                  Auth::login($user);
                return redirect('/profile');
            }
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Unable to login with Facebook. Please try again.');
        }
    }
}
