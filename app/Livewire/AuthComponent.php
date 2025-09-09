<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthComponent extends Component
{
    public $step = 1;
    public $name;
    public $phone;
    public $otp = '';
    public $error;
    public $timer = 84;
    public $otpSent = false;

    protected $rules = [
        'name' => 'required|string|max:100',
        // Accepts +8801XXXXXXXXX or 01XXXXXXXXX
        'phone' => 'required|regex:/^(?:\+?88)?01[3-9]\d{8}$/',
    ];

    public function sendOtp()
    {
        Log::info("[AuthComponent] sendOtp called! Name: {$this->name}, Phone: {$this->phone}");
        
        // Temporary: Skip validation for debugging
        if (empty($this->name)) {
            $this->name = "Test User";
        }
        if (empty($this->phone)) {
            $this->phone = "01712345678";
        }
        
        Log::info("[AuthComponent] Using name: {$this->name}, phone: {$this->phone}");

        $otp = rand(100000, 999999);
        Cache::put('otp:' . $this->phone, $otp, 300);
        Log::info("[AuthComponent] Send OTP triggered for {$this->phone}, code: {$otp}");

        session(['temp_name' => $this->name, 'temp_phone' => $this->phone]);
        $this->step = 2;
        $this->otpSent = true;
        // Timer handled in view via Alpine/JS
        $this->dispatch('otp-sent');
        
        Log::info("[AuthComponent] OTP sent successfully, step changed to: {$this->step}");
    }

    public function verifyOtp()
    {
        $cachedOtp = Cache::get('otp:' . $this->phone);

        if ($cachedOtp && $this->otp == $cachedOtp) {
            $user = User::firstOrCreate(
                ['phone' => $this->phone],
                ['name' => $this->name]
            );

            $token = JWTAuth::fromUser($user);
            Cache::forget('otp:' . $this->phone);

            session(['jwt_token' => $token]);
            
            // If this is a POST request (form submission), redirect using Laravel's response
            if (request()->isMethod('POST')) {
                return response()->redirectTo('/order/create?token=' . urlencode($token));
            }
            
            $this->dispatch('tokenReceived', $token);
            session()->flash('success', 'Verified!');
            return $this->redirect('/order/create?token=' . urlencode($token));
        }

        $this->error = 'Invalid OTP code';
        return null;
    }

    public function mount()
    {
        Log::info("[AuthComponent] Mount called. Request method: " . request()->method());
        Log::info("[AuthComponent] Session data: " . json_encode([
            'auth_step' => session('auth_step'),
            'auth_name' => session('auth_name'), 
            'auth_phone' => session('auth_phone'),
            'auth_otp_sent' => session('auth_otp_sent')
        ]));
        
        // Always load from session - don't reset on GET requests
        $this->step = session('auth_step', 1);
        $this->name = session('auth_name', '');
        $this->phone = session('auth_phone', '');
        $this->otpSent = session('auth_otp_sent', false);
        
        Log::info("[AuthComponent] Loaded from session - Step: {$this->step}, Name: {$this->name}, Phone: {$this->phone}");
    }

    public function render()
    {
        return view('livewire.auth-component')
            ->layout('layouts.base');
    }
}
