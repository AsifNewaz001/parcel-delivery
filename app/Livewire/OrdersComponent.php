<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrdersComponent extends Component
{
    public $tab = 'ongoing';

    public function render()
    {
        $user = Auth::user();
        
        // If no user from Auth, try JWT from session
        if (!$user && session('jwt_token')) {
            try {
                $user = \Tymon\JWTAuth\Facades\JWTAuth::setToken(session('jwt_token'))->authenticate();
                if ($user) {
                    auth()->setUser($user);
                }
            } catch (\Exception $e) {
                return redirect('/auth');
            }
        }
        
        if (!$user) {
            return redirect('/auth');
        }
        
        $ongoing = Order::where('sender_phone', $user->phone)
            ->whereIn('status', ['pending', 'in_transit'])
            ->latest()
            ->get();

        $history = Order::where('sender_phone', $user->phone)
            ->whereIn('status', ['delivered', 'cancelled'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.orders-component', compact('ongoing', 'history'))
            ->layout('layouts.base');
    }
}
