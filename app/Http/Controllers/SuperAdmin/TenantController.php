<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::latest()->get();
        return view('super.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('super.tenants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'admin_name'   => 'required|string|max:255',
            'admin_email'  => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8',
        ]);

        $tenant = Tenant::create([
            'name' => $request->company_name,
            'slug' => Str::slug($request->company_name) . '-' . Str::random(6),
        ]);

        $admin = User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'password' => Hash::make($request->admin_password),
            'tenant_id' => $tenant->id,
        ]);

        $admin->assignRole('Admin');

        return redirect()->route('super.tenants.index')->with('success', 'Tenant + Admin created successfully.');
    }

    public function destroy(Tenant $tenant)
    {
        // Optional: delete tenant + users (your call)
        $tenant->delete();

        return redirect()->route('super.tenants.index')->with('success', 'Tenant deleted.');
    }
}