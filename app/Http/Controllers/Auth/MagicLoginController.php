<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\auth\ForgetPasswordRequest;
use App\Mail\SendMagicLinkMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class MagicLoginController extends Controller
{
    public function SendMagicLink(ForgetPasswordRequest $request)
    {
            $user =User::where('email',$request->email)->first();

          $Url=  URL::temporarySignedRoute('login.magic.callback', now()->addMinutes(10), ['user' => $user->id]);


        Mail::to($user->email)->send(new SendMagicLinkMail($Url));

        return back()->with('success', 'A magic login link has been sent to your email address!');
    }
    public function MagicHandler(User $user ,Request $request)
    {
        Auth::login($user);
return redirect()->intended('/profile')->with('success', 'You have been logged in successfully!');
    }
}
