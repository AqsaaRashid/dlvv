<x-app-layout>

<div class="flex items-center justify-center min-h-screen bg-gray-100">

    <form action="{{ route('vault.unlock') }}" method="POST" class="bg-white p-8 rounded-xl shadow-md w-96">
        @csrf
        <h2 class="text-xl font-bold text-gray-900 mb-4 text-center">Vault Locked</h2>

        <p class="text-gray-600 text-center mb-6">
            Please re-enter your password to continue.
        </p>

        <input type="password" name="password" required
               class="w-full border px-4 py-2 rounded-lg mb-4" placeholder="Enter Password">

        <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
            Unlock Vault
        </button>
    </form>

</div>

</x-app-layout>
