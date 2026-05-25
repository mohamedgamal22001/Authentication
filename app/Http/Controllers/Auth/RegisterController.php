<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyAccountMail;

class RegisterController extends Controller
{

    public function __invoke(RegisterRequest $request)
    {
         $otp = rand(100000,999999);
         $user =User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>Hash::make($request->password),
            'otp'=>$otp,
         ]);
         Mail::to($user->email)->send(new VerifyAccountMail($otp,$user->email));

         return redirect()->route('account.verify',$user->email) ;
    }
}
