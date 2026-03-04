<x-guest-layout>
    <div class="bg-white w-full max-w-sm min-h-[calc(100vh-40px)] flex flex-col justify-center px-12 py-16 shadow-lg my-[10px] rounded-lg">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="flex justify-center items-center mb-2">
<i class="bi bi-shield-lock-fill text-[#F38A8C] text-4xl me-2"></i>
                <h1 class="text-xl font-bold text-gray-900">
                   Digital Legacy Vault
                </h1>
            </div>
        </div>

        <!-- Heading -->
        <h2 class="text-2xl font-bold text-gray-900 mb-8 text-start">Forgot Password</h2>

        <!-- Description -->
        <div class="mb-6 text-sm text-gray-700 text-start">
            {{ __('Forgot your password? No problem. Just enter your email address and we’ll send you a password reset link.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-md">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Forgot Password Form -->
        <form method="POST" action="{{ route('password.email') }}" class="flex-grow flex flex-col justify-center">
            @csrf

            <!-- Email -->
            <div class="mb-6">
                <input id="email" type="email" name="email" :value="old('email')" required autofocus
                       placeholder="Email Address"
                      class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <!-- Send Link Button -->
            <div class="mb-3">
                <button type="submit"
                     class="w-full bg-[#F38A8C] hover:bg-[#C96B6D] text-white font-semibold py-2 rounded-md transition">
                    Send Reset Link
                </button>
            </div>

            <!-- Back to Login -->
            <div class="text-center text-sm text-gray-700 mb-8">
                Remember your password?
                <a href="{{ route('login') }}" class="text-[#F38A8C] hover:text-[#C96B6D] hover:underline font-medium">
                    Login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
