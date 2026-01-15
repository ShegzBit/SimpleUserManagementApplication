<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function users(Request $request) {
        $users = User::select([
                'id',
                'name',
                'email',
                'created_at'
            ])->get();

        return view('users', [
            'users' => $users
        ]);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return view('user', [
            'user' => $user
        ]);
    }


    public function create(Request $request) {
        return view('create_user');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
        ]);

        return redirect()->route('users')->with('success', 'User created successfully.');
    }

    public function edit($id) {
        $user = User::findOrFail($id);

        return view('edit_user', [
            'user' => $user
        ]);
    }
    public function update(Request $request) {
        $request->validate([
            'id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $request->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($request->id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('users')->with('success', 'User updated successfully.');
    }

    public function delete($id) {

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users')->with('success', 'User deleted successfully.');
    }
}