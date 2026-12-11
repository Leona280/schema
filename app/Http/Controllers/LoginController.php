<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function form()
    {
        return Auth::check() ? redirect()->route('admin.dashboard') : view('auth.login');
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'akun' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'akun.required' => 'Isi nama atau email Anda.',
            'password.required' => 'Isi kata sandi Anda.',
        ]);

        $user = User::where('email', $data['akun'])->orWhere('name', $data['akun'])->first();

        if (!$user || !Hash::check($data['password'], $user->password) || !in_array($user->peran, ['guru', 'admin'], true)) {
            return back()
                ->withErrors(['akun' => 'Nama atau kata sandi tidak cocok. Periksa lagi, lalu coba masuk kembali.'])
                ->onlyInput('akun');
        }

        Auth::login($user, $request->boolean('ingat'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
