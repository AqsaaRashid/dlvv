<x-app-layout>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2c3e50;
        }
        .container {
            background-color: #fff;
            border-radius: 12px;
            margin-left: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 30px;
        }
        .fw-bold { 
            color: #1b2a4e; 
            font-size: 1.5rem; 
            font-weight: 600; 
        }
        .alert {
            font-size: 0.95rem;
            padding: 0.9rem 1.2rem;
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .btn { 
            font-size: 0.8rem;
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }
        .password-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            overflow: hidden;
            transition: transform 0.2s;
            height: 100%;
        }
        .password-card:hover {
            transform: translateY(-3px);
        }
        .card-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .card-header {
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 8px;
            font-size: 1rem;
        }
        .meta-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-top: 8px;
        }
        .meta-value {
            font-size: 0.85rem;
            color: #4b5563;
        }
        .social-block {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 6px 10px;
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

    <div class="d-flex">
        <div class="flex-grow-1">
            <div class="container py-4" style="margin-left:-1px; margin-top:-12px !important;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">
                        <i class="{{ $category->icon }} me-2"></i> 
                        {{ $category->name }}
                    </h2>
                </div>

                <p class="text-muted">{{ $category->description }}</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($entries->count())

                    <!-- FIXED RESPONSIVE GRID -->
                    <div class="row g-4">
                        @foreach ($entries as $entry)
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">

                                <div class="password-card">
                                    <div class="card-body">

                                        <!-- Header -->
                                        <div class="card-header">
                                            {{ $entry->title }}
                                        </div>

                                        <!-- Username -->
                                        <div class="meta-label">Username</div>
                                        <div class="meta-value">{{ $entry->username ?? '-' }}</div>

                                        <!-- Password -->
                                        <div class="meta-label">Password</div>
                                        <div class="meta-value">
                                            <span id="masked-password-{{ $entry->id }}">********</span>
                                            <button class="btn btn-sm btn-link p-0 ms-1"onclick="showPasswordEntryModal({{ $entry->id }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>

                                        <!-- URL -->
                                        <div class="meta-label">URL</div>
                                        <div class="meta-value">
                                            @if ($entry->url)
                                                <a href="{{ $entry->url }}" target="_blank">{{ $entry->url }}</a>
                                            @else
                                                -
                                            @endif
                                        </div>

                                        <!-- Logo -->
                                        <div class="meta-label">Logo</div>
                                        <div class="meta-value">
                                            @if ($entry->logo)
                                                <img src="{{ asset('storage/' . $entry->logo) }}" 
                                                     alt="Logo" width="40" height="40"
                                                     style="object-fit: contain;">
                                            @else
                                                -
                                            @endif
                                        </div>

                                        <!-- Notes -->
                                        <div class="meta-label">Notes</div>
                                        <div class="meta-value">
                                            {{ is_array($entry->notes) ? json_encode($entry->notes) : ($entry->notes ?? '-') }}
                                        </div>

                                        <!-- Social Accounts -->
                                        <div class="meta-label">Social Accounts</div>
                                        @forelse ($entry->socialAccounts as $acc)
                                            <div class="social-block">
                                                <div>
                                                    <strong>{{ $acc->platform }}</strong><br>
                                                    <small class="text-muted">{{ $acc->username ?? '-' }}</small>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <span id="masked-social-{{ $acc->id }}">********</span>
                                                    <button type="button" class="btn btn-sm btn-link p-0 ms-1"onclick="showSocialPasswordModal({{ $entry->id }}, {{ $acc->id }})">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="meta-value">-</div>
                                        @endforelse

                                        <!-- Footer Actions -->
                                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                Updated: {{ $entry->updated_at->diffForHumans() }}
                                            </small>

                                            <div class="d-flex gap-2">
                                                <a href="{{ route('passwords.edit', $entry->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('passwords.destroy', $entry->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                                <button type="button" class="btn btn-sm btn-info text-white"
                                                        onclick="handleShareClick(this)"
                                                        data-id="{{ $entry->id }}"
                                                        data-title="{{ $entry->title }}">
                                                    <i class="bi bi-share"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>

                @else
                    <div class="alert alert-info">No passwords in this category yet.</div>
                @endif

            </div>
        </div>
    </div>

    @include('passwords.partials.password-confirm-modal')
    @include('passwords.partials.share-modal')
    @include('passwords.scripts.index-scripts')
</x-app-layout>
