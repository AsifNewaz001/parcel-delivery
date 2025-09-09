<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LogoutController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Passwords\Confirm;
use App\Livewire\Auth\Passwords\Email;
use App\Livewire\Auth\Passwords\Reset;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\Verify;
use App\Livewire\AuthComponent;
use App\Livewire\OrderCreateComponent;
use App\Livewire\OrdersComponent;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () { return redirect('/auth'); })->name('home');
Route::get('/auth', AuthComponent::class)->name('auth');
Route::post('/auth', function() {
    $component = new \App\Livewire\AuthComponent();
    
    if (request('action') === 'sendOtp') {
        Log::info("[Route] SendOTP action triggered with data: " . json_encode(request()->all()));
        
        $validator = validator(request()->all(), [
            'name' => 'required|string|max:100',
            'phone' => 'required|regex:/^(?:\+?88)?01[3-9]\d{8}$/',
        ]);
        
        if ($validator->fails()) {
            Log::error("[Route] Validation failed: " . json_encode($validator->errors()->all()));
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $name = request('name');
        $phone = request('phone');
        
        Log::info("[Route] Validation passed. Name: {$name}, Phone: {$phone}");
        
        // Generate OTP
        $otp = rand(100000, 999999);
        Cache::put('otp:' . $phone, $otp, 300);
        
        // Store in session for step 2
        session([
            'auth_step' => 2,
            'auth_name' => $name,
            'auth_phone' => $phone,
            'auth_otp_sent' => true
        ]);
        
        Log::info("[Route] Session set. Step: 2, Name: {$name}, Phone: {$phone}");
        Log::info("[Route] OTP generated for {$phone}: {$otp}");
        
        return redirect()->back();
    } 
    
    if (request('action') === 'verifyOtp') {
        $name = request('name');
        $phone = request('phone');
        $otp = request('otp');
        
        Log::info("[Route] Verifying OTP: {$otp} for phone: {$phone}");
        
        $cachedOtp = Cache::get('otp:' . $phone);
        Log::info("[Route] Cached OTP: {$cachedOtp}");
        
        if ($cachedOtp && $otp == $cachedOtp) {
            Log::info("[Route] OTP verified successfully!");
            
            $user = \App\Models\User::firstOrCreate(
                ['phone' => $phone],
                ['name' => $name]
            );
            
            $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
            Cache::forget('otp:' . $phone);
            session(['jwt_token' => $token]);
            
            // Clear auth session
            session()->forget(['auth_step', 'auth_name', 'auth_phone', 'auth_otp_sent']);
            
            Log::info("[Route] Redirecting to order/create with token");
            return redirect('/order/create?token=' . urlencode($token));
        } else {
            Log::error("[Route] OTP verification failed. Expected: {$cachedOtp}, Got: {$otp}");
            return redirect()->back()->withErrors(['otp' => 'Invalid OTP code']);
        }
    }
    
    return redirect()->back();
})->name('auth.post');
Route::get('/order/create', OrderCreateComponent::class)->name('order.create')->middleware(['auth.jwt']);
Route::get('/orders', OrdersComponent::class)->name('orders')->middleware(['auth.jwt']);
Route::post('/logout', function() {
    session()->flush();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('auth')->with('message', 'Logged out successfully');
})->name('logout');

// Redirect old auth routes to our custom auth component
Route::get('login', function() {
    return redirect()->route('auth');
})->name('login');

Route::get('register', function() {
    return redirect()->route('auth');  
})->name('register');

// Debug route to get latest OTP (remove in production)
Route::get('/debug/otp/{phone}', function($phone) {
    $otp = Cache::get('otp:' . $phone);
    return response()->json(['phone' => $phone, 'otp' => $otp]);
});

Route::get('password/reset', Email::class)
    ->name('password.request');

Route::get('password/reset/{token}', Reset::class)
    ->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::get('email/verify', Verify::class)
        ->middleware('throttle:6,1')
        ->name('verification.notice');

    Route::get('password/confirm', Confirm::class)
        ->name('password.confirm');
});

Route::middleware('auth')->group(function () {
    Route::get('email/verify/{id}/{hash}', EmailVerificationController::class)
        ->middleware('signed')
        ->name('verification.verify');

    Route::post('logout', LogoutController::class)
        ->name('logout');
});
