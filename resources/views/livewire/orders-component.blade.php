<div class="min-h-screen bg-gray-100">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('pathao.png') }}" class="h-8 w-auto" alt="Pathao">
            <div class="flex space-x-2">
                <a href="{{ route('order.create') }}" class="bg-red-500 text-white px-4 py-2 rounded text-sm">New Order</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm">Logout</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button 
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors duration-200 {{ $tab === 'ongoing' ? 'border-red-500 text-red-600 bg-red-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                        wire:click="$set('tab', 'ongoing')"
                    >
                        📦 Ongoing Parcels
                    </button>
                    <button 
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors duration-200 {{ $tab === 'history' ? 'border-red-500 text-red-600 bg-red-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                        wire:click="$set('tab', 'history')"
                    >
                        📋 Parcel History
                    </button>
                </nav>
            </div>

            <div class="p-6">
                @if($tab === 'ongoing')
                    <h2 class="text-xl font-bold mb-4">Ongoing Parcels</h2>
                    
                    @if(isset($ongoing) && $ongoing->count() > 0)
                        <div class="space-y-4">
                            @foreach($ongoing as $order)
                            <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium">Order #{{ $order->id }}</p>
                                        <p class="text-sm text-gray-600">To: {{ $order->receiver_name }} ({{ $order->receiver_phone }})</p>
                                        <p class="text-sm text-gray-600">Address: {{ \Illuminate\Support\Str::limit($order->delivery_address, 50) }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->parcel_type }} • {{ $order->weight }}kg</p>
                                        <p class="text-sm">{{ \Illuminate\Support\Str::limit($order->description, 30) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <p class="text-sm text-gray-600 mt-1">Est. Pickup: Within 48h</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No ongoing parcels.</p>
                    @endif
                @else
                    <h2 class="text-xl font-bold mb-4">Parcel History</h2>
                    
                    @if(isset($history) && $history->count() > 0)
                        <div class="space-y-4">
                            @foreach($history as $order)
                            <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium">Order #{{ $order->id }}</p>
                                        <p class="text-sm text-gray-600">To: {{ $order->receiver_name }} ({{ $order->receiver_phone }})</p>
                                        <p class="text-sm text-gray-600">Address: {{ \Illuminate\Support\Str::limit($order->delivery_address, 50) }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->parcel_type }} • {{ $order->weight }}kg</p>
                                        <p class="text-sm">{{ \Illuminate\Support\Str::limit($order->description, 30) }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($order->status === 'delivered')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Delivered
                                        </span>
                                        @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Cancelled
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No parcel history.</p>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
