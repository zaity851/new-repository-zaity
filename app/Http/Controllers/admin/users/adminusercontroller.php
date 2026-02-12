<?php

namespace App\Http\Controllers\admin\users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class adminusercontroller extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::all();
        return view('dashboard.admin.admin-users.admin-users-actions.admin-users-main', compact('users'));
    }

    public function create()
    {
        return view('dashboard.admin.admin-users.admin-users-actions.admin-users-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:65',
            'last_name' => 'required|string|max:65',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'user_type' => 'required|integer|in:1,2,3',
            'gender' => 'required|string|in:male,female',
            'dob' => 'required|date',
            'race' => 'required|string|max:25',
            'religion' => 'required|string|max:25',
            'address' => 'required|string',
            'phone' => 'required|string|max:15',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'user_type' => $request->user_type,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'race' => $request->race,
            'religion' => $request->religion,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('dashboard.admin.admin-users.admin-users-actions.admin-users-edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:65',
            'last_name' => 'required|string|max:65',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'user_type' => 'required|integer|in:1,2,3',
            'gender' => 'required|string|in:male,female',
            'dob' => 'required|date',
            'race' => 'required|string|max:25',
            'religion' => 'required|string|max:25',
            'address' => 'required|string',
            'phone' => 'required|string|max:15',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
