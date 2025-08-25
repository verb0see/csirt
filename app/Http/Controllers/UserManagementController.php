<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profil;
use App\Models\ImageProperty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index()
    {
        return view('dashboard.users.index', [
            'profils' => Profil::latest()->get(),
            'users' => User::all(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('dashboard.users.create', [
            'profils' => Profil::latest()->get(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([   
            'name' => 'required|max:255',
            'username' => 'required|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        $validatedData['password'] = bcrypt($validatedData['password']);
        $validatedData['is_admin'] = $request->has('is_admin') ? 1 : 0;
        $validatedData['is_superadmin'] = $request->has('is_superadmin') ? 1 : 0;

        User::create($validatedData);

        return redirect('/dashboard/users')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('dashboard.users.edit', [
            'profils' => Profil::latest()->get(),
            'user' => $user,
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
            'users' => User::all()
        ]);
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|max:255'
        ];

        if ($request->username != $user->username) {
            $rules['username'] = ['required', 'min:3', 'max:255', 'unique:users', 'regex:/^([a-zA-Z0-9_\-\.]+)$/'];
        }

        if ($request->email != $user->email) {
            $rules['email'] = 'required|email:dns|unique:users';
        }

        // Password optional saat update
        if ($request->filled('password')) {
            $rules['password'] = [
                'confirmed',
                Password::min(8)->mixedCase()->letters()->numbers()->symbols()->uncompromised(),
            ];
        }

        $validatedData = $request->validate($rules);

        // Update role dari form checkbox
        $validatedData['is_admin'] = $request->has('is_admin');
        $validatedData['is_superadmin'] = $request->has('is_superadmin');

        // Jika password diisi, update password
        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($request->password);
        }

        $user->update($validatedData);

        return redirect('/dashboard/users')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->id === $user->id) {
            return redirect('/dashboard/users')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        User::destroy($user->id);

        return redirect('/dashboard/users')->with('success', 'User berhasil dihapus!');
    }
}
