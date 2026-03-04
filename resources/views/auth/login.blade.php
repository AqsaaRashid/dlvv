<x-guest-layout>
    @if(session('success'))
<div class="alert alert-success text-center">
    {{ session('success') }}
</div>
@endif

<div class="bg-white w-full max-w-sm min-h-[calc(100vh-40px)] flex flex-col justify-center px-12 py-16 shadow-lg my-[10px] rounded-lg">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="flex justify-center items-center mb-2">
<i class="bi bi-shield-lock-fill text-[#F38A8C] text-4xl me-2"></i>                <h1 class="text-xl font-bold text-gray-900">
                    Digital legacy Vault
                </h1>
            </div>
        </div>

        <!-- Heading -->
        <h2 class="text-2xl font-bold text-gray-900 mb-2 text-start">Login</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="flex-grow flex flex-col justify-center">
            @csrf

            <!-- Email -->
<div class="mb-4">
    <input id="email" type="email" name="email" :value="old('email')" required autofocus
           placeholder="Email Address"
           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-[#F38A8C] focus:border-[#F38A8C] text-black" />
    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
</div>

<!-- Password -->
<!-- Password -->
<!-- Password -->
<div class="mb-6 relative">
    <input id="password" 
           type="password" 
           name="password" 
           required
           placeholder="Password"
           class="w-full px-4 py-2 border border-gray-300 rounded-md 
                  focus:ring-[#F38A8C] focus:border-[#F38A8C] 
                  text-black pr-12 h-[42px]" />

    <!-- Centered Eye Icon -->
    <i class="bi bi-eye-slash-fill text-gray-500 text-lg 
              absolute right-3 inset-y-0 flex items-center 
              cursor-pointer"
       id="togglePassword"></i>

    <x-input-error :messages="$errors->get('password')" 
                   class="mt-2 text-sm text-red-600" />
</div>


            <!-- Login Button -->
            <div class="mb-3">
                <button type="submit"
class="w-full bg-[#F38A8C] hover:bg-[#e27275] text-white font-semibold py-2 rounded-md transition">
                    Login
                </button>
            </div>

            <!-- Sign Up -->
            <div class="text-center text-sm text-gray-700 mb-8">
                New here? 
                <a href="{{ route('register') }}" class="text-[#F38A8C] hover:underline font-medium">
                    Sign Up
                </a>
            </div>

            <!-- Forgot Password -->
            <div class="text-center border-t border-gray-200 pt-4">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-[#F38A8C] hover:underline font-medium">
                       Forgot Password?
                    </a>
                @endif
            </div>
        </form>
    </div>
<style>
/* =========================
   LOGIN CARD RESPONSIVE FIX
   (CSS ONLY – NO HTML CHANGES)
   ========================= */

/* Tablets */
@media (max-width: 1024px) {
    .bg-white.max-w-sm {
        padding-left: 40px;
        padding-right: 40px;
        padding-top: 56px;
        padding-bottom: 56px;
        min-height: auto;
    }
}

/* Mobile */
@media (max-width: 640px) {
    .bg-white.max-w-sm {
        max-width: 100%;
        margin: 12px;
        padding-left: 24px;
        padding-right: 24px;
        padding-top: 40px;
        padding-bottom: 40px;
        min-height: auto;
    }

    /* Headings scale down */
    .bg-white.max-w-sm h1 {
        font-size: 1.1rem;
    }

    .bg-white.max-w-sm h2 {
        font-size: 1.4rem;
    }
}

/* Very small phones */
@media (max-width: 375px) {
    .bg-white.max-w-sm {
        padding-left: 16px;
        padding-right: 16px;
        padding-top: 32px;
        padding-bottom: 32px;
    }
}    
</style>
    <script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle icon (eye / eye-slash)
        togglePassword.classList.toggle('bi-eye-fill');
        togglePassword.classList.toggle('bi-eye-slash-fill');
    });
</script>


</x-guest-layout>
