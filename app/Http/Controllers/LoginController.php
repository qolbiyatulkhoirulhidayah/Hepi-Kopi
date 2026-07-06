<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function showLogin()
    {
        $users = User::all(); // ambil semua user dari database
        return view('login', compact('users'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'pin' => 'required|string',
        ]);

        $user = User::where('nama', $request->nama)->first();

        if (!$user || $user->pin !== $request->pin) {
            return back()->withErrors(['PIN yang anda masukkan salah.'])->withInput();
        }

        session(['user' => [
            'id' => $user->id,
            'nama' => $user->nama,
            'role' => $user->role,
        ]]);

        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/');
    }
}
