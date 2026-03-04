<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Shared Password View
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold">Website: {{ $passwordEntry->website }}</h3>
                <p><strong>Username:</strong> {{ $passwordEntry->username }}</p>
                <p><strong>Password:</strong> {{ decrypt($passwordEntry->password) }}</p>
                <p><strong>Notes:</strong> {{ $passwordEntry->notes }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
