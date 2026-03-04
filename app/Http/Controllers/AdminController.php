<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Display dashboard with list of users (Tenant Isolated)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tenantId = auth()->user()->tenant_id;

        $query = User::with('roles')
            ->where('tenant_id', $tenantId)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc');

        $users = $query->get();

        $totalUsers = User::where('tenant_id', $tenantId)->count();

        $adminCount = User::where('tenant_id', $tenantId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Admin'))
            ->count();

        $editorCount = User::where('tenant_id', $tenantId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Editor'))
            ->count();

        $viewerCount = User::where('tenant_id', $tenantId)
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['Viewer', 'User']))
            ->count();

        return view('admin.index', compact(
            'users', 'totalUsers', 'adminCount', 'editorCount', 'viewerCount'
        ));
    }

    /**
     * Show list of users (tenant filtered)
     */
    public function user()
    {
        $tenantId = auth()->user()->tenant_id;

        $users = User::with('roles')
            ->where('tenant_id', $tenantId)
            ->get();

        return view('users', compact('users'));
    }

    /**
     * Show form for creating new user
     */
    public function createUserForm()
    {
        // Admin cannot assign SuperAdmin
        $roles = Role::whereNotIn('name', ['SuperAdmin'])->get();

        return view('admin.create_user', compact('roles'));
    }

    /**
     * Store a newly created user (Tenant Safe)
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'exists:roles,name'],
        ]);

        // Block SuperAdmin assignment
        if ($validated['role'] === 'SuperAdmin') {
            abort(403, 'Unauthorized role assignment.');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'tenant_id' => auth()->user()->tenant_id,
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('admin.dashboard')
                         ->with('success', '✅ User added successfully with role.');
    }

    /**
     * Show edit password form (Tenant Safe)
     */
    public function editUserPassword($id)
    {
        $user = User::where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($id);

        return view('admin.edit_password', compact('user'));
    }

    /**
     * Update user password (Tenant Safe)
     */
    public function updateUserPassword(Request $request, $id)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($id);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.dashboard')
                         ->with('success', "🔑 Password updated successfully for {$user->name}");
    }

    /**
     * Delete a user (Tenant Safe)
     */
    public function destroyUser($id)
    {
        $user = User::where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($id);

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', '⚠️ You cannot delete yourself.');
        }

        $user->delete();

        return redirect()->route('admin.dashboard')
                         ->with('success', '🗑️ User deleted successfully.');
    }
}