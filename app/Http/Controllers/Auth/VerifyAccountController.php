<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendVreificaitonOtpRequest;
use App\Http\Requests\Auth\VerifyAccountRequest;
use App\Mail\VerifyAccountMail;
use App\Models\User;
use App\Services\PhoneVerificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class VerifyAccountController extends Controller
{
    public function __construct(public PhoneVerificationService $phoneVerificationService)
    {

    }

    public function sendOtp(SendVreificaitonOtpRequest $request)
    {
        $type = filter_var($request->input('identifier'), FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $user = User::where($type, $request->identifier)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if ($user->account_verified_at) {
            return redirect()->route('profile')->with('success', 'Account already verified');
        }

        if ($request->method == 'email') {
            Mail::to($user->email)->send(new VerifyAccountMail($user->otp, $user->email));
            return redirect()->route('account.verify', ['identifier' => $request->identifier])->with('success', 'OTP sent to your email.');
        } elseif ($request->method == 'phone') {
            if (empty($user->phone)) {
                return back()->with('error', 'No phone number associated with this account');
            }
            try {
                $response = $this->phoneVerificationService->sendOtpMessage($user->phone, $user->otp);
                if (!$response->filled()) {
                    return back()->with('error', 'Failed to send OTP. Please try again later.');
                }
                return redirect()->route('account.verify', ['identifier' => $request->identifier])->with('success', 'OTP sent to your phone.');
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to send OTP. Please try again later.');
            }
            return redirect()->route('account.verify')->with('success', 'OTP sent to your phone.');
        }

        return back()->with('error', 'Invalid verification method.');
    }

    public function verifyOtp(VerifyAccountRequest $request)
    {
        $type = filter_var($request->input('identifier'), FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $user = User::where($type, $request->identifier)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if ($user->otp != implode("", $request->otp)) {
            return back()->with('error', 'Invalid OTP. Please try again.');
        }

        $user->account_verified_at = now();
        $user->otp = null;
        $user->save();
        Auth::login($user);

        return redirect()->route('profile')->with('success', 'Account verified successfully.');
    }
}
