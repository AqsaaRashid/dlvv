<style>
    html, body {
        overflow-x: hidden;
    }

    nav {
        overflow: visible;
    }

    nav .relative {
        position: relative;
    }

    nav .absolute {
        position: absolute !important;
        right: 0;
        top: 100%;
        margin-top: 18px;
        z-index: 9999;
    }

    /* =========================
       TOP NAV EXACT STYLE
    ========================= */
    .vault-topbar {
        background: #FFFFFF;
        height: 56px;
        width: 100%;
        display: flex;
        align-items: center;
        padding:  14px;
        padding-bottom: 45px;
        border-bottom: 1px solid #d8d8d8;

        justify-content: space-between;
        
    }

    .vault-topbar-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1;
        
    }

    .mobile-sidebar-btn {
        display: none;
        border: none;
        background: transparent;
        color: #060606;
        font-size: 18px;
        padding: 0;
        margin-right: 2px;
    }

    .vault-search-wrap {
        position: relative;
        width: 280px;
        max-width: 100%;
    }

    .vault-search-wrap input {
        width: 100%;
        height: 40px;
        border: 1px solid #FF4B00;
        border-radius: 2px;
        background: #FFFFFF;
        padding: 0 50px 0 28px;
        font-family: 'Inter', sans-serif;
        font-size: 16.5px;
        font-weight: 400;
        color: #b0b0b0;
        outline: none;
        box-shadow: none;
    }

    .vault-search-wrap input::placeholder {
        color: #b0b0b0;
        font-size: 11.5px;
        font-weight: 400;
    }

    .vault-search-icon {
        position: absolute;
        left: 9px;
        top: 50%;
        transform: translateY(-50%);
        color: #FF4B00;
        font-size: 11px;
        line-height: 1;
        pointer-events: none;
    }

    .vault-search-actions {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        gap: 6px;
        color: #FF4B00;
        font-size: 14px;
        line-height: 1;
    }

    .vault-search-actions .divider {
        width: 1px;
        height: 10px;
        background: #d9d9d9;
    }

    .vault-topbar-right {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-left: 16px;
        flex-shrink: 0;
    }

   .vault-bell-btn {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #060606;
    background: #FFFFFF;
    border: 1px solid #E6E6E6;
    padding: 0 !important;
    font-size: 12px;
    border-radius: 6px;
    position: relative;
}

.vault-bell-btn i {
    font-size: 12px;
    line-height: 1;
}

.vault-bell-dot {
    position: absolute;
    top: 6px;
    right: 7px;
    width: 6px;
    height: 6px;
    background: #FF4B00;
    border-radius: 50%;
    border: 1px solid #FFFFFF;
}

    .vault-user-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0;
        border: none;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        color: #060606;
        line-height: 1;
    }

    .vault-user-trigger:hover,
    .vault-user-trigger:focus {
        background: transparent !important;
        color: #060606 !important;
        box-shadow: none !important;
    }

    .vault-user-avatar {
        width: 24px;
        height: 24px;
        min-width: 24px;
        min-height: 24px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid #d0d0d0;
        box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        flex-shrink: 0;
    }

    .vault-user-name {
        color: #060606;
        font-size: 11.5px;
        font-weight: 500;
        white-space: nowrap;
    }

    .vault-user-arrow {
        font-size: 10px;
        color: #060606;
        margin-left: 1px;
    }

    /* dropdown content polish */
    .vault-topbar .absolute .rounded-md,
    .vault-topbar .absolute .shadow-lg,
    .vault-topbar .absolute {
        min-width: 180px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .mobile-sidebar-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .vault-search-wrap {
            width: 100%;
            max-width: 220px;
        }

        .vault-topbar {
            padding: 0 10px;
            gap: 8px;
        }

        .vault-topbar-right {
            gap: 10px;
            padding-left: 8px;
        }

        .vault-user-name {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .vault-search-wrap {
            width: 100%;
            max-width: none;
        }

        .vault-topbar-left {
            flex: 1;
        }

        .vault-topbar-right {
            gap: 8px;
        }
    }
</style>

<nav x-data="{ open: false }" class="sticky top-0 z-50 w-full">
    <div class="vault-topbar">
        <!-- Left -->
        <div class="vault-topbar-left">
            <button
                type="button"
                class="mobile-sidebar-btn"
                onclick="
                    document.querySelector('.sidebar').classList.toggle('open');
                    document.getElementById('sidebarOverlay').style.display =
                    document.querySelector('.sidebar').classList.contains('open') ? 'block' : 'none';
                ">
                <i class="bi bi-list"></i>
            </button>

            <form method="GET" action="{{ route('dashboard') }}" class="m-0">
                <div class="vault-search-wrap">
                    <span class="vault-search-icon">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search"
                    >

                    <div class="vault-search-actions">
                        <span>⌘</span>
                        <span>F</span>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right -->
        <div class="vault-topbar-right">
         <div class="relative">
    <button type="button" class="vault-bell-btn" onclick="toggleNotificationDropdown()">
        <i class="bi bi-bell"></i>
@if(($unreadCount ?? 0) > 0)
    <span class="vault-bell-dot"></span>
@endif
    </button>

    <!-- DROPDOWN -->
    <div id="notificationDropdown"
         style="display:none; position:absolute; right:0; top:40px; width:260px; background:#fff; border:1px solid #eee; border-radius:6px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:9999;">

       @forelse(($notifications ?? collect()) as $note)
    <div class="p-2 border-bottom text-sm {{ $note->is_read ? 'text-gray-500' : 'font-semibold' }}">
        {{ $note->title }}
    </div>
@empty
    <div class="p-2 text-gray-500 text-sm">No notifications</div>
@endforelse

        <div class="p-2 text-center">
            <a href="#" onclick="markAllRead()" class="text-xs text-blue-500">Mark all as read</a>
        </div>
    </div>
</div>

            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="vault-user-trigger">
                            @if(Auth::check())
                                <img
                                    src="{{ Auth::user()->avatar
                                        ? asset('storage/' . Auth::user()->avatar)
                                        : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                                    alt="Avatar"
                                    class="vault-user-avatar"
                                >
                                <span class="vault-user-name">{{ Auth::user()->name }}</span>
                            @else
                                <img
                                    src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    alt="Avatar"
                                    class="vault-user-avatar"
                                >
                                <span class="vault-user-name">Guest</span>
                            @endif

                            <i class="bi bi-chevron-down vault-user-arrow"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile user menu -->
            <div class="sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-1 rounded-md text-[#060606] bg-transparent border-0 shadow-none">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile dropdown -->
    <div
        x-show="open"
        x-transition
        class="sm:hidden bg-white border-t border-gray-200">

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex items-center gap-3">
                @if(Auth::check())
                    <img
                        src="{{ Auth::user()->avatar
                            ? asset('storage/' . Auth::user()->avatar)
                            : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                        alt="Avatar"
                        class="w-10 h-10 min-w-[40px] min-h-[40px] rounded-full object-cover border border-gray-300 shadow-sm flex-shrink-0"
                    >
                    <div>
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    </div>
                @else
                    <div class="font-medium text-base text-gray-800">Guest</div>
                @endif
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>

    <div id="sidebarOverlay"
         onclick="
            document.querySelector('.sidebar').classList.remove('open');
            this.style.display='none';
         "
         style="
            position:fixed;
            inset:0;
            background:rgba(0,0,0,0.25);
            z-index:9998;
            display:none;">
    </div>
</nav>
<script>
function toggleNotificationDropdown() {
    let el = document.getElementById('notificationDropdown');
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
}

function markAllRead() {
    fetch("{{ route('notifications.read') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        }
    }).then(() => location.reload());
}
</script>