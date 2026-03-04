<x-guest-layout>

<div class="w-full max-w-md mx-auto bg-white rounded-2xl shadow-xl p-8 mt-12">

    <!-- Icon -->
    <div class="flex justify-center mb-6">
        <div class="w-20 h-20 flex items-center justify-center rounded-full bg-[#FDEDEE]">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-10 w-10 text-[#F38A8C]" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 11c0-1.104.896-2 2-2s2 .896 2 2v1h-4v-1z 
                         M17 11v1a5 5 0 01-10 0v-1" />
            </svg>
        </div>
    </div>

    <!-- Heading -->
    <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">
        Re-Authenticate
    </h2>
    <p class="text-gray-600 text-center mb-6">
        Enter your password to unlock the vault.
    </p>

    <!-- Form -->
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password Field -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Password
            </label>

            <div class="relative">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       placeholder="Enter your password"
                       class="w-full rounded-lg bg-gray-50 
                              px-4 py-3 pr-12 text-gray-900 
                              placeholder-gray-400 
                              focus:outline-none 
                              focus:ring-2 focus:ring-[#F38A8C] 
                              transition" />

                <!-- Eye Toggle -->
                <button type="button" 
                        onclick="togglePassword()" 
                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-[#F38A8C] transition">

                    <!-- Open Eye -->
                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" 
                         class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 
                                 8.268 2.943 9.542 7-1.274 4.057-5.064 
                                 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <!-- Closed Eye -->
                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" 
                         class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 
                                 0.691-2.203 2.078-4.013 3.917-5.126M9.88 9.88A3 3 0 0114.12 14.12"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M3 3l18 18"/>
                    </svg>

                </button>
            </div>

            @error('password')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Button -->
        <div>
            <button type="submit" 
                    class="w-full inline-flex items-center justify-center px-4 py-3 
                           bg-[#F38A8C] hover:bg-[#C96B6D] 
                           text-white rounded-lg font-semibold 
                           shadow-md transition duration-200">
                Unlock Vault
            </button>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClosed = document.getElementById("eyeClosed");

    if (input.type === "password") {
        input.type = "text";
        eyeOpen.classList.add("hidden");
        eyeClosed.classList.remove("hidden");
    } else {
        input.type = "password";
        eyeClosed.classList.add("hidden");
        eyeOpen.classList.remove("hidden");
    }
}
</script>

</x-guest-layout>