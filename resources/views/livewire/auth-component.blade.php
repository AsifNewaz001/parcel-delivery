<!-- Clean auth component without debug scripts -->

<div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-md">
        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('pathao.png') }}" class="h-8 w-auto" alt="Pathao">
            <a href="#" class="bg-red-500 text-white px-4 py-2 rounded text-sm">Download Pathao App</a>
        </div>

        @if($step === 1)
        <h2 class="text-xl font-bold mb-4">Person Details</h2>
        <p class="text-gray-600 mb-6">Enter your details to get started.</p>

        <form action="{{ route('auth.post') }}" method="POST">
            @csrf
            <input type="hidden" name="action" value="sendOtp">
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name" class="mt-1 block w-full border border-gray-300 rounded-md p-2 focus:ring-red-500 focus:border-red-500" placeholder="Enter your name (Sender)" value="{{ old('name', $name ?? '') }}" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="tel" name="phone" id="phone" class="mt-1 block w-full border border-gray-300 rounded-md p-2 focus:ring-red-500 focus:border-red-500" placeholder="01XXXXXXXXX" value="{{ old('phone', $phone ?? '') }}" required>
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                SEND OTP (FORM SUBMIT)
            </button>
        </form>
        @else
        <h2 class="text-xl font-bold mb-4">Enter OTP</h2>
        <p class="text-gray-600 mb-6">Enter the code sent to {{ $phone }}</p>
        
        <!-- Debug: Show latest OTP for testing -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3 mb-4">
            <p class="text-sm text-yellow-800">
                <strong>For Testing:</strong> Latest OTP for {{ $phone }}: 
                <span class="font-mono font-bold">{{ Cache::get('otp:' . $phone) ?? 'EXPIRED - Generate New OTP' }}</span>
            </p>
        </div>
        
        @if(!Cache::get('otp:' . $phone))
        <div class="bg-red-50 border border-red-200 rounded-md p-3 mb-4">
            <p class="text-sm text-red-800">
                <strong>OTP Expired!</strong> Please go back and generate a new OTP.
            </p>
        </div>
        @endif

        <form action="{{ route('auth.post') }}" method="POST">
            @csrf
            <input type="hidden" name="action" value="verifyOtp">
            <input type="hidden" name="name" value="{{ $name }}">
            <input type="hidden" name="phone" value="{{ $phone }}">
            
            <div class="mb-4">
                <label for="otp" class="block text-sm font-medium text-gray-700">OTP</label>
                <input type="text" id="otp" name="otp" maxlength="6" class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-center tracking-widest" placeholder="Enter OTP" required>
                @if($error)
                    <span class="text-red-500 text-sm">{{ $error }}</span>
                @endif
            </div>

            <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 mb-4">
                VERIFY OTP (FORM SUBMIT)
            </button>
        </form>
        
        <!-- Back to Step 1 Button -->
        <form action="{{ route('auth') }}" method="GET" class="mt-4">
            <button type="submit" class="w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                ← Back to Enter Phone Number
            </button>
        </form>
        @endif
    </div>
</div>

<script>
document.addEventListener('livewire:init', function() {
    Livewire.on('tokenReceived', (token) => {
        localStorage.setItem('jwt_token', token);
    });
});
</script>
