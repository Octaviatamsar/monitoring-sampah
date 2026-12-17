<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('login_admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin || !Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password admin tidak cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'login_admin' => true,
            'admin_id' => $admin->id,
            'admin_nama' => $admin->name,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['login_admin', 'admin_id', 'admin_nama']);
        $request->session()->regenerate();

        return redirect()->route('admin.login')->with('success', 'Anda telah keluar dari panel admin.');
    }
}
