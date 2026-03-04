<div class="w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white p-6 flex flex-col justify-between min-h-screen">
    <div>
        <div class="text-2xl font-bold mb-10">Dashboard</div>
        <nav class="flex flex-col gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 hover:text-blue-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.75L12 3l9 6.75V21a.75.75 0 01-.75.75h-5.25a.75.75 0 01-.75-.75v-6.75H9v6.75a.75.75 0 01-.75.75H3.75A.75.75 0 013 21V9.75z" />
                </svg>
                Dashboard
            </a>
             <!-- admin -->
             <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 hover:text-blue-300 transition">
                        <!-- Home Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l9 4.5v6.75c0 5.25-4.5 9-9 9s-9-3.75-9-9V7.5L12 3z" />
</svg>

                        Admin
                    </a>
            <a href="{{ route('passwords.index') }}" class="flex items-center gap-3 hover:text-blue-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 10V7a4 4 0 10-8 0v3m-2 0a2 2 0 00-2 2v7a2 2 0 002 2h12a2 2 0 002-2v-7a2 2 0 00-2-2H6z" />
                </svg>
                Saved Passwords
            </a>
            
            
        
        </nav>
    </div>
</div>
