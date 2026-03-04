<x-app-layout>

<div class="container my-4">

    <h3 class="fw-bold mb-3">Edit Social Account</h3>

    <form action="{{ route('social.update', $account->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="form-label">Platform</label>
        <input type="text" name="platform" class="form-control mb-2"
               value="{{ $account->platform }}">

        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control mb-2"
               value="{{ $account->username }}">

        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-2">

        <label class="form-label">URL</label>
        <input type="text" name="url" class="form-control mb-2"
               value="{{ $account->url }}">

        <label class="form-label">Notes</label>
        <textarea class="form-control mb-3" name="notes">{{ $account->notes }}</textarea>

        <button class="btn btn-primary">Update</button>
    </form>

</div>

</x-app-layout>
