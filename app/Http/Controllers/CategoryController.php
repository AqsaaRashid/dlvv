<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function __construct()
{
    // Protect all routes with authentication only
    $this->middleware('auth');
}


    // Show all categories belonging to the logged-in user
   public function index()
{
    $categories = Category::visibleForUser()
    ->orderBy('is_default', 'desc')
    ->orderBy('name')
    ->orderBy('main_category')
    ->orderBy('sub_category')
    ->get();


    return view('categories.index', compact('categories'));
}


    // Show form to create a category
    public function create()
    {
        return view('categories.create');
    }

    // Store a new category for the logged-in user
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255|unique:categories,name',
    //         'description' => 'nullable|string',
    //         'icon' => 'nullable|string|max:255',
    //     ]);

        // Category::create([
        //     'name' => $request->name,
        //     'description' => $request->description,
        //     'icon' => $request->icon,
        //     'user_id' => Auth::id(), // assign to logged-in user
        // ]);
//         $entry = Category::create([
//     'name' => $request->main_category . " — " . $request->sub_category,
//     'main_category' => $request->main_category,
//     'sub_category' => $request->sub_category,
//     'description' => $request->description,
//     'icon' => $request->icon,
// ]);


    //     return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    // }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'main_category' => 'required|string',
        'sub_category' => 'required|string',
        'description' => 'nullable|string',
        'icon' => 'nullable|string|max:255',
    ]);

    Category::create([
        'name'          => $request->name,
        'main_category' => $request->main_category,
        'sub_category'  => $request->sub_category,
        'description'   => $request->description,
        'icon'          => $request->icon,
        'user_id'       => Auth::id(),
    ]);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category created successfully.');
}



    // Show a specific category (only if it belongs to the logged-in user)
    public function show(Category $category)
{
    // Show only the logged-in user's passwords inside this category
    $entries = $category->passwordEntries()
        ->where('user_id', Auth::id())
        ->with('socialAccounts')
        ->get();

    return view('categories.show', compact('category', 'entries'));
}


    // Show form to edit category (only if owned by the logged-in user)
    public function edit(Category $category)
    {
        $this->authorizeCategory($category);

        return view('categories.edit', compact('category'));
    }

    // Update category (only if owned by the logged-in user)
    // public function update(Request $request, Category $category)
    // {
    //     $this->authorizeCategory($category);

    //     $request->validate([
    //         'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
    //         'description' => 'nullable|string',
    //         'icon' => 'nullable|string|max:255',
    //     ]);

    //     $category->update($request->only('name', 'description', 'icon'));

    //     return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    // }
    public function update(Request $request, Category $category)
{
    $this->authorizeCategory($category);

    $request->validate([
        'name' => 'required|string|max:255',
        'main_category' => 'required|string',
        'sub_category' => 'required|string',
        'description' => 'nullable|string',
        'icon' => 'nullable|string|max:255',
    ]);

    $category->update([
        'name'          => $request->name,
        'main_category' => $request->main_category,
        'sub_category'  => $request->sub_category,
        'description'   => $request->description,
        'icon'          => $request->icon,
    ]);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category updated successfully.');
}


    // Delete category (only if owned by the logged-in user)
    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    // Helper method to ensure category belongs to the logged-in user
    // protected function authorizeCategory(Category $category)
    // {
    //     if ($category->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized action.');
    //     }
    // }

   protected function authorizeCategory(Category $category)
{
    // ❌ Default categories cannot be edited/deleted
    if ($category->is_default) {
        abort(403, 'Default categories cannot be modified.');
    }

    if ($category->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }
}

}


