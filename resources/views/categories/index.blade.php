<x-app-layout>

<style>
    body {
        background-color: #fff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2c3e50;
        margin: 0;
    }
    /* General icon style */
.category-actions i {
    color: #6b7280; /* gray-500 by default */
    transition: all 0.2s ease-in-out;
    cursor: pointer;
}

.category-actions i:hover {
    transform: scale(1.2);
}

/* Subtle hover colors */
.view-icon i:hover {
    color: #2563eb; /* blue-600 */
}
.edit-icon i:hover {
    color: #059669; /* green-600 */
}
.delete-icon i:hover {
    color: #dc2626; /* red-600 */
}



    .fw-bold {
        color: #1b2a4e;
        font-size: 1.6rem;
        font-weight: 700;
    }

    .container-box {
        background: #fff;
        border-radius: 0 0 12px 12px; /* only bottom */
        padding: 30px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        width: 100%; /* full width like nav */
        margin-top: -1px; /* overlap with nav border */
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .category-card {
        border-radius: 8px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-3px);
    }

    .category-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-text h6 {
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 6px;
    }

    .category-text p {
        font-size: 0.85rem;
        color: #4b5563;
        margin: 0;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-actions a,
    .category-actions button {
        border: none;
        background: transparent;
        font-size: 16px;
        color: #4b5563;
        cursor: pointer;
        transition: all 0.2s;
    }

    .category-actions a:hover,
    .category-actions button:hover {
        color: #2563eb;
    }

    .category-actions .text-danger:hover {
        color: #dc2626 !important;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-primary {
        background-color: #2563eb;
        color: #fff;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-primary:hover {
        background-color: #1e40af;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37,99,235,0.3);
    }

    /* Pastel bg colors */
    .bg-blue { background-color: #f3f7fb; }
    .bg-pink { background-color: #fdf2f2; }
    .bg-purple { background-color: #f8f5ff; }
    .bg-yellow { background-color: #fefcf5; }
    .bg-green { background-color: #f6fdf6; }
</style>

<!-- ✅ remove extra px padding wrapper -->
<div class="w-full">
    <div class="container-box">
        <div class="top-bar">
            <h2 class="fw-bold">Categories</h2>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add New Category
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="category-grid">
            @forelse($categories as $index => $category)
                <div class="category-card 
                    @if($loop->index % 5 == 0) bg-blue 
                    @elseif($loop->index % 5 == 1) bg-pink
                    @elseif($loop->index % 5 == 2) bg-purple
                    @elseif($loop->index % 5 == 3) bg-yellow
                    @else bg-green @endif">

                    <div class="category-left">
                        @if($category->icon)
                            <i class="{{ $category->icon }}"></i>
                        @else
                            <i class="bi bi-folder"></i>
                        @endif

                        <div class="category-text">
    <h6>{{ $category->name }}</h6>
    <p>{{ $category->main_category }} — {{ $category->sub_category }}</p>
</div>


                    </div>

                   <div class="category-actions">
    <!-- View -->
    <a href="{{ route('categories.show', $category->id) }}" title="View" class="action-icon view-icon">
        <i class="bi bi-eye-fill fs-5"></i>
    </a>

    <!-- Edit -->
    <a href="{{ route('categories.edit', $category->id) }}" title="Edit" class="action-icon edit-icon">
        <i class="bi bi-pencil-fill fs-5"></i>
    </a>

    <!-- Delete -->
    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this category?');"
          style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-icon delete-icon bg-transparent border-0" title="Delete">
            <i class="bi bi-trash3-fill fs-5"></i>
        </button>
    </form>
</div>


                </div>
            @empty
                <p style="grid-column: 1 / -1; text-align:center; color:#6b7280;">No categories found.</p>
            @endforelse
        </div>
    </div>
</div>

</x-app-layout>
