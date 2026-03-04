<x-guest-layout>

<style>
    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6b7280;
        font-size: 1.1rem;
    }

    .toggle-eye:hover {
        color: #F38A8C;
    }
</style>

<div class="bg-white w-full max-w-sm min-h-[calc(100vh-40px)] flex flex-col justify-center px-12 py-16 shadow-lg my-[20px] rounded-lg">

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
    <h2 class="text-2xl font-bold text-gray-900 mb-8 text-start">Register</h2>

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

    <!-- Register Form -->
    <form method="POST" action="{{ route('register') }}" class="flex-grow flex flex-col justify-center">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   placeholder="Full Name"
                   class="w-full px-4 py-2 border border-gray-300 rounded-md 
                          focus:ring-2 focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Email -->
        <div class="mb-4">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   placeholder="Email Address"
                   class="w-full px-4 py-2 border border-gray-300 rounded-md 
                          focus:ring-2 focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div class="mb-4 relative">
            <input id="password" 
                   type="password" 
                   name="password" 
                   required
                   placeholder="Password"
                   class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-md 
                          focus:ring-2 focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />

            <i class="bi bi-eye-slash toggle-eye" onclick="togglePassword('password', this)"></i>

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6 relative">
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   required
                   placeholder="Confirm Password"
                   class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-md 
                          focus:ring-2 focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />

            <i class="bi bi-eye-slash toggle-eye" onclick="togglePassword('password_confirmation', this)"></i>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Register Button -->
        <div class="mb-3">
            <button type="submit"
                    class="w-full bg-[#F38A8C] hover:bg-[#C96B6D] text-white font-semibold py-2 rounded-md transition">
                Register
            </button>
        </div>

        <!-- Already have an account -->
        <div class="text-center text-sm text-gray-700 mb-8">
            Already have an account?
            <a href="{{ route('login') }}" 
               class="text-[#F38A8C] hover:text-[#C96B6D] hover:underline font-medium">
                Login
            </a>
        </div>
    </form>
</div>

<!-- Password Toggle Script -->
<script>
    function togglePassword(fieldId, icon) {
        const input = document.getElementById(fieldId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }
</script>

</x-guest-layout>