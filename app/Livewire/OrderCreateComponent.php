<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderCreateComponent extends Component
{
    public $user;
    public $parcelType = 'Document';
    public $weight = 0;
    public $description;
    public $receiverName;
    public $receiverPhone;
    public $deliveryAddress;
    public $pickupAddress;
    public $whoPays = 'Sender';
    public $paymentMethod = 'Cash';
    
    public function getCalculatedAmountProperty()
    {
        return $this->calculateTotalCharge();
    }

    protected $rules = [
        'parcelType' => 'required|in:Document,Parcel',
        'weight' => 'required|numeric|min:0.1|max:5',
        'description' => 'required|string|max:500',
        'receiverName' => 'required|string|max:100',
        // Accepts +8801XXXXXXXXX or 01XXXXXXXXX
        'receiverPhone' => 'required|regex:/^(?:\+?88)?01[3-9]\d{8}$/',
        'deliveryAddress' => 'required|string|max:255',
        'pickupAddress' => 'required|string|max:255',
        'whoPays' => 'required|in:Sender,Receiver',
        'paymentMethod' => 'required|in:Cash,Digital',
    ];

    public function mount()
    {
        $this->user = Auth::user();
    }
    
    public function calculateTotalCharge()
    {
        $baseCharge = 50; // Base delivery charge in BDT
        $weightCharge = $this->weight * 10; // 10 BDT per kg
        $documentDiscount = $this->parcelType === 'Document' ? 20 : 0; // 20 BDT discount for documents
        
        $total = $baseCharge + $weightCharge - $documentDiscount;
        return max($total, 30); // Minimum 30 BDT
    }

    public function submit()
    {
        $this->validate();

        Order::create([
            'sender_name' => $this->user->name,
            'sender_phone' => $this->user->phone,
            'pickup_address' => $this->pickupAddress,
            'receiver_name' => $this->receiverName,
            'receiver_phone' => $this->receiverPhone,
            'delivery_address' => $this->deliveryAddress,
            'parcel_type' => $this->parcelType,
            'weight' => $this->weight,
            'description' => $this->description,
            'amount_collect' => 11,
            'payment_method' => $this->paymentMethod,
            'who_pays' => $this->whoPays,
            'status' => 'pending',
        ]);

        session()->flash('message', 'Order placed successfully!');
        $token = session('jwt_token');
        $suffix = $token ? ('?token=' . urlencode($token)) : '';
        return redirect()->to('/orders' . $suffix);
    }

    public function render()
    {
        return view('livewire.order-create-component')
            ->layout('layouts.base');
    }
}
