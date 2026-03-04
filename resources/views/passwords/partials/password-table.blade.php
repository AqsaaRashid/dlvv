@if(isset($passwords) && $passwords->count())
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Logo</th>
                    <th>Title</th>
                    <th>Username</th>
                    <th>URL</th>
                    <th>Category</th>
                    <th>Health</th>
                    <th>Updated</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($passwords as $entry)
                    <tr>
                        <td>
                            @if($entry->logo)
                                <img src="{{ asset('storage/' . $entry->logo) }}" alt="logo">
                            @else
                                <img src="https://via.placeholder.com/40x40.png?text=P" alt="placeholder">
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $entry->title }}</td>
                        <td>{{ $entry->username ?? '-' }}</td>
                        <td>
                            @if($entry->url)
                                <a href="{{ $entry->url }}" target="_blank" class="text-primary text-decoration-none">
                                    {{ Str::limit($entry->url, 25) }}
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="badge bg-secondary">{{ $entry->category->name ?? 'Uncategorized' }}</span>
                        </td>

                        <td>
                            @php $health = $entry->health ?? 'Needs Update'; @endphp
                            @if($health === 'Strong')
                                <span class="badge badge-strong">Strong</span>
                            @elseif($health === 'Weak')
                                <span class="badge badge-weak">Weak</span>
                            @else
                                <span class="badge badge-outdated">Needs Update</span>
                            @endif
                        </td>

                        <td>{{ \Carbon\Carbon::parse($entry->updated_at)->format('M d, Y') }}</td>

                        <td class="text-center">
                            <a href="{{ route('passwords.edit', $entry->id) }}" class="action-btn edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('passwords.destroy', $entry->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn delete" onclick="return confirm('Delete this entry?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $passwords->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-info">No passwords found for this filter.</div>
@endif
