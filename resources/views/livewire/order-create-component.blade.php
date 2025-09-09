<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('pathao.png') }}" class="h-8 w-auto" alt="Pathao">
            <div class="flex space-x-2">
                <a href="{{ route('orders') }}" class="bg-gray-500 text-white px-4 py-2 rounded text-sm">My Orders</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm">Logout</button>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-6">Create New Order</h2>

            <div class="bg-gray-100 p-4 rounded-md mb-6">
                <p class="font-medium">Sender: {{ $user->name }} ({{ $user->phone }})</p>
            </div>

            <form wire:submit.prevent="submit">
                <!-- Parcel Details -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Parcel Details</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Parcel Type</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="parcelType" value="Document" class="text-red-500 focus:ring-red-500">
                                <span class="ml-2">Document</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="parcelType" value="Parcel" class="text-red-500 focus:ring-red-500">
                                <span class="ml-2">Parcel</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="weight" class="block text-sm font-medium text-gray-700">Weight (kg)</label>
                        <input type="number" wire:model="weight" id="weight" min="0.1" max="5" step="0.1" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                        @error('weight') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <p class="text-sm text-gray-500 mt-1">Maximum weight: 5kg</p>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="description" id="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="What's inside the parcel?" required></textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="bg-red-50 p-3 rounded-md mb-4">
                        <h4 class="text-red-700 font-medium mb-2">Important Guidelines:</h4>
                        <ul class="text-red-600 text-sm list-disc list-inside">
                            <li>Weight must be under 5kg</li>
                            <li>Securely pack your items</li>
                            <li>No illegal or prohibited items</li>
                        </ul>
                        <button type="button" class="text-red-500 text-sm mt-2" onclick="alert('Prohibited items: Weapons, drugs, alcohol, perishable goods, valuable items without proper declaration. Packaging guidelines: Use sturdy boxes, proper cushioning, and secure sealing.')">
                            View Packaging Guidelines
                        </button>
                    </div>
                </div>

                <!-- Receiver Details -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Receiver Details</h3>
                    
                    <div class="mb-4">
                        <label for="receiverName" class="block text-sm font-medium text-gray-700">Receiver Name</label>
                        <input type="text" wire:model="receiverName" id="receiverName" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                        @error('receiverName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="receiverPhone" class="block text-sm font-medium text-gray-700">Receiver Phone</label>
                        <input type="tel" wire:model="receiverPhone" id="receiverPhone" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="+8801XXXXXXXXX" required>
                        @error('receiverPhone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deliveryAddress" class="block text-sm font-medium text-gray-700">Delivery Address</label>
                        <textarea wire:model="deliveryAddress" id="deliveryAddress" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required></textarea>
                        @error('deliveryAddress') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Pickup Address -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Pickup Address</h3>
                    
                    <div class="mb-4">
                        <label for="pickupAddress" class="block text-sm font-medium text-gray-700">Your Pickup Address</label>
                        <textarea wire:model="pickupAddress" id="pickupAddress" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required></textarea>
                        @error('pickupAddress') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Payment -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Payment</h3>
                    
                    <div class="mb-4">
                        <label for="whoPays" class="block text-sm font-medium text-gray-700">Who Pays?</label>
                        <select wire:model="whoPays" id="whoPays" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            <option value="Sender">Sender</option>
                            <option value="Receiver">Receiver</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="paymentMethod" value="Cash" class="text-red-500 focus:ring-red-500">
                                <span class="ml-2">Cash</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="paymentMethod" value="Digital" class="text-red-500 focus:ring-red-500">
                                <span class="ml-2">Digital</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-gray-100 p-3 rounded-md">
                        <p class="font-medium">Total Charge: BDT {{ $calculatedAmount ?? 50 }}</p>
                        <p class="text-sm text-gray-600">Based on weight: {{ $weight ?? 0 }}kg and distance</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    Place Order
                </button>
            </form>
        </div>
    </div>
</div>
