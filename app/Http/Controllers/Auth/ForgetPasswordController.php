<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\auth\ForgetPasswordRequest;
use App\Mail\SendResetLinkMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class ForgetPasswordController extends Controller
{

    public function __invoke(ForgetPasswordRequest $request)
    {
        $token= Str::random(64);
        DB::table('password_reset_tokens')->updateOrinsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]

        );
        Mail::to($request->email)->send(new SendResetLinkMail($token));
        return  back()->with('success','We have sent you an email with the reset link');
    }
}
