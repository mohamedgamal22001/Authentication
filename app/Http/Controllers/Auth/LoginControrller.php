<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\VerifyAccountMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class LoginControrller extends Controller
{

    public function __invoke(LoginRequest $request)
    {
        $type= filter_var($request->input('identifier'), FILTER_VALIDATE_EMAIL) ? 'email':'phone';

        $user =User::where($type, $request->identifier)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid credentials. Please try again.');
        }
        if(!$user->account_verified_at){
            $otp = rand(100000, 999999);
            $user->update(['otp' => $otp]);
            Mail::to($user->email)->send(new VerifyAccountMail($user->otp, $user->email));
          return redirect()->route('account.verify',$user->email);
        }
        Auth::login($user);
         $request->session()->regenerate();
        if($user->logout_other_devices){
        Auth::logoutOtherDevices($request->password);
        }
        return redirect()->route('profile');
    }
}
