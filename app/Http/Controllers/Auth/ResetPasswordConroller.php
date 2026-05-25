<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResetPasswordConroller extends Controller
{
    public function __invoke(ResetPasswordRequest $request)
    {
       $result=DB::table('password_reset_tokens')
       ->where('email', $request->email)
       ->where('token', $request->token)
       ->first();
       if (!$result) {
           return back()->with('error', 'Invalid token or email. Please try again.');
       }
DB::table('password_reset_tokens')
       ->where('email', $request->email)
       ->where('token', $request->token)
       ->delete();       $user =User::where('email', $request->email)->first();
       $user->update(['password' => bcrypt($request->password)]);
       return redirect()->route('login')->with('success', 'Your password has been reset successfully. You can now log in with your new password.');

    }
}
