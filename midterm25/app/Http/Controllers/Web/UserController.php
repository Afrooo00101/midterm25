<?php
// app/Http/Controllers/Web/UserController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    public function listCustomers()
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('view customers')) {
            abort(403, 'Unauthorized access.');
        }

        $customers = User::role('Customer')->get();
        return view('users.customers', compact('customers'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function createEmployee()
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('manage employees')) {
            abort(403, 'Unauthorized access.');
        }

        return view('users.create_employee');
    }

    public function saveEmployee(Request $request)
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('manage employees')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'credit' => 0,
        ]);

        $user->assignRole('Employee');

        return redirect()->route('customers_list')->with('success', 'Employee created successfully!');
    }

    public function listRolesAndPermissions()
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('manage roles')) {
            abort(403, 'Unauthorized access.');
        }

        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        
        return view('users.roles_permissions', compact('roles', 'permissions'));
    }
}