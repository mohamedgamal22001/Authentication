<?php

use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\auth\ForgetPasswordController;
use App\Http\Controllers\Auth\LoginControrller;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordConroller;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\UpdateProfileController;
use App\Http\Controllers\Auth\VerifyAccountController;
use App\Http\Controllers\Auth\MagicLoginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index');
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', LoginControrller::class);

Route::view('/register', 'auth.register')->name('register');
Route::post('/register', RegisterController::class);
Route::view('/forget-password','auth.forgot-password')->name('password.request');
Route::post('/forget-password',ForgetPasswordController::class)->name('password.email');
Route::view('/reset-password/{token}','auth.reset-password')->name('password.reset');
Route::post('/reset-password',ResetPasswordConroller::class)->name('password.update');
Route::view("/verify-account/{identifier}", 'auth.verify-account')->name('account.verify');
Route::post('/verify-account', [VerifyAccountController::class,'verifyOtp'])->name('account.verify.post');
Route::post('send-verification-otp',[VerifyAccountController::class,'sendOtp']);
Route::view('/magic-login','auth.passwordless-login')->name('login.magic');
Route::post('/magic-login', [MagicLoginController::class, 'SendMagicLink'])->name('login.magic');
Route::get('/magic-login/{user}', [MagicLoginController::class, 'MagicHandler'])->name('login.magic.callback');





Route::get('auth/{driver}/redirect', [SocialAuthController::class, 'redirect'])->name('login');
Route::get('auth/{driver}/callback', [SocialAuthController::class, 'callback'])->name('callback');
Route::middleware(['auth', 'auth.session'])->group(function(){
 // PROFILE ROUTES
 Route::view('/profile', 'auth.profile')->name('profile');
 Route::put('profile', UpdateProfileController::class);
 Route::post('change-password', ChangePasswordController::class);

 // LOGOUT ROUTES
 Route::post('logout', [LogoutController::class, 'logout'])->name('logout');
 Route::post('logout/{session}', [LogoutController::class, 'logoutDevice'])->name('logout_device');
});

Route::get('users', [UsersController::class, 'index']);
Route::get('users/{user}/change-role', [UsersController::class, 'changeRole']);
Route::resource('roles', RolesController::class);
