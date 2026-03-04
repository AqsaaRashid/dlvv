<form action="{{ route('security.ip.update') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label class="font-semibold text-sm">Enable IP Restriction</label>
        <input type="checkbox" name="enabled" value="1"
               {{ auth()->user()->ip_restriction_enabled ? 'checked' : '' }}>
    </div>

    <div>
        <label class="font-semibold text-sm">Allowed IP Addresses</label>
        <textarea name="allowed_ips" class="w-full border p-2 rounded text-sm"
            placeholder="102.22.40.11, 192.168.1.2">
            {{ auth()->user()->allowed_ips ? implode(', ', auth()->user()->allowed_ips) : '' }}
        </textarea>
    </div>

    <button class="mt-3 px-4 py-2 bg-blue-600 text-white rounded">
        Save Settings
    </button>
</form>
