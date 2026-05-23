<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = Employee::latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'FName'   => 'required|string|max:255',
            'MName'   => 'nullable|string|max:255',
            'LName'   => 'required|string|max:255',
            'email'   => 'required|email|unique:employees,email',
            'password'=> ['required', 'confirmed', Rules\Password::defaults()],
            'role'    => 'required|in:admin,cashier',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Employee::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully!');
    }

    public function edit(Employee $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, Employee $user)
    {
        $validated = $request->validate([
            'FName' => 'required|string|max:255',
            'MName' => 'nullable|string|max:255',
            'LName' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $user->id,
            'role'  => 'required|in:admin,cashier',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy(Employee $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }
}