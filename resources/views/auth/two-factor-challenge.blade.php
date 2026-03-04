<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <div class="mb-4 text-sm text-gray-600">
            {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
            <p class="text-red-500 text-sm mt-1">* Use either your OTP or a Recovery Code, not both at the same time.</p>
        </div>

        <!-- Show all validation errors -->
        <x-validation-errors class="mb-4" />

        <!-- Custom error messages -->
        @if(session('two_factor_error'))
            <div class="mb-4 text-red-500 text-sm">
                {{ session('two_factor_error') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/two-factor-challenge') }}">
            @csrf

            <div class="mb-4">
                <x-label for="code" value="{{ __('Code (OTP)') }}" />
                <x-input id="code" type="text" name="code" class="block mt-1 w-full"
                         autofocus value="{{ old('code') }}" />
            </div>

            <div class="mb-4">
                <x-label for="recovery_code" value="{{ __('Recovery Code (if lost)') }}" />
                <x-input id="recovery_code" type="text" name="recovery_code" class="block mt-1 w-full"
                         value="{{ old('recovery_code') }}" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Login') }}
                </x-button>
            </div>
        </form>
    </div>
</x-guest-layout>
