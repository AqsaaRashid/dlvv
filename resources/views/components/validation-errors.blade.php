@if ($errors->any() || session('two_factor_error'))
    <div {{ $attributes }}>
        <div class="mb-2 font-medium text-red-600">
            {{ __('Whoops! Something went wrong.') }}
        </div>

        <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
            {{-- Show normal validation errors --}}
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

            {{-- Show custom two-factor error if present --}}
            @if(session('two_factor_error'))
                <li>{{ session('two_factor_error') }}</li>
            @endif
        </ul>
    </div>
@endif
