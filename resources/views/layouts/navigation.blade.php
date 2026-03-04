<!-- Thin Blue Strip on Top -->
<style>
html, body {
    overflow-x: hidden;
}

/* Prevent horizontal scroll */
nav {
    overflow: visible;
}

/* Make dropdown float (not push layout) */
nav .relative {
    position: relative;
}

nav .absolute {
    position: absolute !important;
    right: 0;
    top: 100%;
    margin-top: 8px;
    z-index: 9999;
}
</style>
<div style="background-color: #F38A8C; height:7px; width:100%;"></div>

<nav x-data="{ open: false }"
     class="bg-white border-b border-gray-200 sticky top-0 z-50 w-full">
  <button 
    onclick="
        document.querySelector('.sidebar').classList.toggle('open');
        open = false;
    "
    class="d-md-none btn btn-dark" style="margin-left:20px; margin-top:10px; ">
    ☰
</button> 
<!-- Primary Navigation Menu -->
<div class="w-full px-4">
<div class="flex items-center h-16 w-full">
            <!-- Hello User -->
<div class="flex items-center flex-shrink-0 pr-4">                    <div class="shrink-0 flex items-center text-gray-800 font-medium">
                    @if(Auth::check())
                        Hello, {{ Auth::user()->name }}
                    @else
                        Hello, Guest
                    @endif
                </div>
            </div>
         



            <!-- DESKTOP SEARCH BAR -->
<div class="hidden md:flex items-center flex-grow justify-center">
                        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">

                    <!-- Search Input -->
                    <input 
                        type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search title, username, URL..."
                        class="px-3 py-2 w-72 max-w-full rounded-lg border border-gray-300
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               text-sm"
                    >

                    <!-- Category Dropdown -->
                  <select name="category_id" class="px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
    <option value="">All</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}" 
            {{ (int) request('category_id') === $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
    @endforeach
</select>


                    <!-- Search Button -->
                    <button 
                        type="submit"
                        class="px-4 py-2 bg-[#F38A8C] text-white rounded-lg font-semibold hover:bg-[#C96B6D] text-sm"
                    >
                        Search
                    </button>

                    <!-- Reset -->
                    <a 
                        href="{{ route('dashboard') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 text-sm"
                    >
                        Reset
                    </a>
                </form>
            </div>


            <!-- Settings Dropdown -->
<div class="hidden sm:flex sm:items-center flex-shrink-0 pl-4">
                    <x-dropdown align="right" width="48">
                   <x-slot name="trigger">
    <button class="inline-flex items-center px-3 py-2 
            text-sm leading-4 font-medium rounded-md text-gray-700 
            bg-white hover:text-gray-900 hover:bg-gray-100 
            focus:outline-none transition ease-in-out duration-150">

        @if(Auth::check())
            <div class="flex items-center">
               <img 
    src="{{ Auth::user()->avatar 
        ? asset('storage/' . Auth::user()->avatar) 
        : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
    alt="Avatar"
class="w-9 h-9 min-w-[36px] min-h-[36px] rounded-full object-cover shadow-sm flex-shrink-0"/>

            </div>
        @else
            <div>
                <img 
                    src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                    class="w-8 h-8 rounded-full  shadow-sm"
                >
            </div>
        @endif

        <div class="ms-1">
            <svg class="fill-current h-4 w-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a 1 1 0 01-1.414 0l-4-4a 1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </div>

    </button>
</x-slot>


                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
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

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" 
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 
                        hover:text-gray-900 hover:bg-gray-100 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" 
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round" 
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" 
                              class="hidden" stroke-linecap="round" stroke-linejoin="round" 
                              stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- RESPONSIVE NAV MENU -->
<div 
  x-show="open"
  x-transition
  class="sm:hidden bg-white border-t border-gray-200">

        <!-- Responsive hello user -->
        <div class="pt-2 pb-3 space-y-1 px-4 text-gray-800 font-medium">
            @if(Auth::check())
                Hello, {{ Auth::user()->name }}
            @else
                Hello, Guest
            @endif
        </div>

        <!-- RESPONSIVE SEARCH BAR -->
        <div class="px-4 py-3 border-t border-gray-200">
            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col gap-2">
                
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search..."
                    class="px-3 py-2 rounded-lg border border-gray-300 
                           focus:ring-blue-500"
                    value="{{ request('search') }}"
                >

                <select name="category_id" class="px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
    <option value="">All</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}" 
            {{ (int) request('category_id') === $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
    @endforeach
</select>


                <button type="submit" 
                        class="px-4 py-2 bg-[#F38A8C] text-white rounded-lg">
                    Search
                </button>
            </form>
        </div>


        <!-- PROFILE (responsive) -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex items-center gap-3">
                @if(Auth::check())
                   <img 
    src="{{ Auth::user()->avatar 
        ? asset('storage/' . Auth::user()->avatar) 
        : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
    alt="Avatar"
class="w-10 h-10 min-w-[40px] min-h-[40px] rounded-full object-cover border border-gray-300 shadow-sm flex-shrink-0"
/>

                    <div>
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <!-- <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div> -->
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
     onclick="document.querySelector('.sidebar').classList.remove('open')"
     style="
        position:fixed;
        inset:0;
        background:rgba(39, 4, 235, 0.4) !important;
        z-index:9998;
        display:none;">
</div>

<script>
const sidebar = document.querySelector('.sidebar');
const overlay = document.getElementById('sidebarOverlay');

const toggle = () => {
  sidebar.classList.toggle('open');
  overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
};
</script>

</nav>
