<x-app-layout>

<style>
    body {
        background-color: #f9fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container-box {
        background-color: white;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        padding: 32px;
    }

    .fw-bold {
        color: #1f2937;
        font-weight: 600;
    }

    /* ===============================
       HEADER TITLE
    =============================== */
    .trash-title {
        background: linear-gradient(135deg, #fff1e8, #f36118);
        padding: 20px;
        border-radius: 14px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(255,90,0,0.15);
        color: #842029;
    }

    /* ===============================
       TABLE
    =============================== */
    table thead {
        background: #fff4ec;
    }

    table th {
        color: #842029;
        font-weight: 600;
        font-size: 14px;
    }

    table tbody tr {
        transition: 0.2s ease;
    }

    table tbody tr:hover {
        background-color: #fff8f3;
    }

    /* ===============================
       BUTTONS
    =============================== */
    .btn-restore {
        background-color: #ff5a00;
        border-color: #ff5a00;
        color: white;
        box-shadow: 0 4px 10px rgba(255,90,0,0.22);
    }

    .btn-restore:hover {
        background-color: #e65100;
        border-color: #e65100;
        color: white;
    }

    .btn-delete {
        background-color: #dc2626;
        border-color: #dc2626;
        color: white;
    }

    .btn-delete:hover {
        background-color: #b91c1c;
        border-color: #b91c1c;
        color: white;
    }

    /* ===============================
       EMPTY STATE
    =============================== */
    .empty-box {
        text-align: center;
        padding: 50px;
        background: #fff8f3;
        border-radius: 14px;
        color: #6b7280;
        font-size: 15px;
        box-shadow: 0 6px 18px rgba(255,90,0,0.08);
    }

    .empty-box i {
        font-size: 2.5rem;
        color: #ff5a00;
    }

    /* ===============================
       RESPONSIVE (KEEPING YOUR LOGIC)
    =============================== */
    @media (max-width: 991px) {
        .container-box {
            padding: 20px !important;
            margin-top: 0 !important;
        }

        h2.fw-bold {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 767px) {

        table,
        thead,
        tbody,
        th,
        td,
        tr {
            display: block;
            width: 100%;
        }

        table thead {
            display: none;
        }

        table tbody tr {
            background: #ffffff;
            border: 1px solid #f1f1f1;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        table tbody td {
            padding: 6px 0;
            border: none;
        }

        table tbody td:first-child {
            font-weight: 600;
            color: #1f2937;
            font-size: 15px;
        }

        table tbody td:nth-child(2) {
            font-size: 13px;
            color: #6b7280;
        }

        table tbody td:last-child {
            margin-top: 10px;
        }

        table tbody td:last-child .d-flex {
            flex-direction: column;
            gap: 8px;
        }

        table tbody td:last-child .btn {
            width: 100%;
            font-size: 14px;
            padding: 8px 12px;
        }
    }

    @media (max-width: 375px) {
        h2.fw-bold {
            font-size: 1.25rem;
        }

        table tbody td:first-child {
            font-size: 14px;
        }
    }
</style>

<div class="d-flex">
    <div class="flex-grow-1">
        <div class="container-box my-5" style="margin-top:-25px !important;">

            <!-- Header -->
            <div class="trash-title">
                <h2 class="fw-bold mb-0">🗑️ Trash Bin</h2>
                <small>Recover deleted passwords within 30 days.</small>
            </div>

            @if(session('success'))
                <div class="alert alert-success mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if($trash->count())
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Deleted At</th>
                            <th style="width: 220px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trash as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td class="text-muted">{{ $item->deleted_at->diffForHumans() }}</td>
                            <td>
                                <div class="d-flex gap-2">

                                    <!-- Restore -->
                                    <form action="{{ route('passwords.restore', $item->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-restore btn-sm px-3">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                        </button>
                                    </form>

                                    <!-- Permanent Delete -->
                                    <form action="{{ route('passwords.forceDelete', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-delete btn-sm px-3"
                                            onclick="return confirm('This will permanently delete the entry. Continue?')">
                                            <i class="bi bi-trash3 me-1"></i> Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            @else
                <div class="empty-box">
                    <i class="bi bi-trash3"></i>
                    <p class="mt-3 mb-0">
                        Your trash bin is empty. Deleted passwords will appear here.
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>
  
</x-app-layout>