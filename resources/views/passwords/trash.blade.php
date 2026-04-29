<x-app-layout>

<style>
    body {
        background: #F9F9F9;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        color: #111827;
    }

    .container-box {
        background: #FFFFFF;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.04);
        border: 1px solid #f1f1f1;
    }

    /* HEADER */
    .trash-title {
        background: #ffffff;
        border-left: 5px solid #FF4B00;
        padding: 18px 20px;
        border-radius: 14px;
        margin-bottom: 22px;
    }

    .trash-title h2 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
    }

    .trash-title small {
        color: #6b7280;
    }

    /* CARD ITEM */
    .trash-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 14px;
        border: 1px solid #f3f4f6;
        box-shadow: 0 4px 14px rgba(0,0,0,0.03);
        transition: 0.25s ease;
    }

    .trash-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }

    .trash-title-text {
        font-weight: 600;
        font-size: 15px;
        color: #111827;
    }

    .trash-meta {
        font-size: 12.5px;
        color: #6b7280;
        margin-top: 4px;
    }

    /* ACTIONS */
    .action-group {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .btn-restore {
        background: #FF4B00;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn-restore:hover {
        background: #e24300;
    }

    .btn-delete {
        background: transparent;
        color: #ef4444;
        border: 1px solid #ef4444;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }

    /* EMPTY STATE */
    .empty-box {
        text-align: center;
        padding: 60px 20px;
        background: #ffffff;
        border-radius: 18px;
        border: 1px dashed #e5e7eb;
    }

    .empty-box i {
        font-size: 2.5rem;
        color: #FF4B00;
        margin-bottom: 10px;
    }

    .empty-box p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .container-box {
            padding: 18px;
        }

        .action-group {
            flex-direction: column;
        }

        .btn-restore,
        .btn-delete {
            width: 100%;
        }

        .trash-title h2 {
            font-size: 1.3rem;
        }
    }
</style>

<div class="d-flex">
    <div class="flex-grow-1">

        <div class="container-box my-5" style="margin-top:-20px !important;">

            <!-- HEADER -->
            <div class="trash-title">
                <h2>🗑️ Trash Bin</h2>
                <small>Recover deleted passwords within 30 days</small>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="alert alert-success mb-3">
                    {{ session('success') }}
                </div>
            @endif

            <!-- CONTENT -->
            @if($trash->count())

                @foreach ($trash as $item)
                    <div class="trash-card">

                        <div class="trash-title-text">
                            {{ $item->title }}
                        </div>

                        <div class="trash-meta">
                            Deleted {{ $item->deleted_at->diffForHumans() }}
                        </div>

                        <div class="action-group">

                            <!-- RESTORE -->
                            <form action="{{ route('passwords.restore', $item->id) }}" method="POST">
                                @csrf
                                <button class="btn-restore" type="submit">
                                    Restore
                                </button>
                            </form>

                            <!-- DELETE -->
                            <form action="{{ route('passwords.forceDelete', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete"
                                    onclick="return confirm('This will permanently delete this item. Continue?')">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>
                @endforeach

            @else

                <div class="empty-box">
                    <i class="bi bi-trash3"></i>
                    <p>Your trash bin is empty. Deleted items will appear here.</p>
                </div>

            @endif

        </div>
    </div>
</div>

</x-app-layout>