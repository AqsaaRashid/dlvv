<x-app-layout>
    <style>
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }

        .fw-bold {
            color: #1b2a4e;
        }

        .password-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* ✅ only 2 per row */
            gap: 20px;
            margin-top: 20px;
        }

        .password-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-radius: 12px;
            height: 150px; /* ✅ equal height for all cards */
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            transition: transform 0.2s ease-in-out;
        }

        .password-card:hover {
            transform: translateY(-3px);
        }

        .password-text h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #111827;
        }

        .password-text p {
            font-size: 0.85rem;
            color: #374151;
            margin: 0;
        }

        .edit-icon a {
            font-size: 20px;
            color: #374151;
            transition: all 0.2s;
        }

        .edit-icon a:hover {
            color: #2563eb;
            transform: scale(1.2);
        }

        /* ✅ Light pastel background colors */
        .bg-blue { background-color: #f3f7fb; }
        .bg-pink { background-color: #fdf2f2; }
        .bg-purple { background-color: #f8f5ff; }
        .bg-yellow { background-color: #fefcf5; }
        .bg-green { background-color: #f6fdf6; }
        /* =========================
   RESPONSIVE FIXES
========================= */

/* Tablet (≤ 991px) */
@media (max-width: 991px) {
    .password-grid {
        grid-template-columns: repeat(2, 1fr); /* still 2 per row */
        gap: 16px;
    }

    .password-card {
        height: 160px; /* a bit more breathing room */
        padding: 18px;
    }
}

/* Mobile (≤ 576px) */
@media (max-width: 576px) {
    .password-grid {
        grid-template-columns: 1fr; /* ✅ single column */
        gap: 14px;
    }

    .password-card {
        height: auto; /* ✅ VERY IMPORTANT */
        padding: 16px;
        align-items: flex-start;
    }

    .password-text h3 {
        font-size: 1rem;
    }

    .password-text p {
        font-size: 0.8rem;
    }

    .edit-icon {
        align-self: flex-end;
        margin-top: 10px;
    }
}

    </style>

    <div class="d-flex">
        <div class="flex-grow-1">
            <div class="container my-5" style="margin-top: -20px !important;">
                <h2 class="fw-bold mb-4">Weak Passwords</h2>

                @if($weakPasswords->count())
                    <div class="password-grid">
                        @foreach($weakPasswords as $index => $entry)
                            <div class="password-card 
                                @if($loop->index % 5 == 0) bg-blue
                                @elseif($loop->index % 5 == 1) bg-pink
                                @elseif($loop->index % 5 == 2) bg-purple
                                @elseif($loop->index % 5 == 3) bg-yellow
                                @else bg-green @endif">

                                <div class="password-text">
                                    <h3>{{ $entry->title }}</h3>
                                    <p>This password is weak. Please update it with uppercase letters, numbers, and symbols.</p>
                                </div>

                                <div class="edit-icon">
                                    <a href="{{ route('passwords.edit', $entry->id) }}" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 bg-green-50 border-l-4 border-green-500 rounded-lg shadow">
                        <p class="text-green-700 font-medium"> All your passwords are strong.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
