<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // GET /login
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/biodata');
        }
        return view('auth.login');
    }

    // POST /login
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email atau NIM wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Input boleh berupa email ATAU NIM. Jika bukan email, cari akun lewat NIM.
        $login = trim($request->input('email'));
        if (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $biodata = Biodata::with('user')->where('nim', $login)->first();
            $login   = $biodata?->user?->email ?? $login;
        }

        if (Auth::attempt(['email' => $login, 'password' => $request->input('password')], $request->boolean('remember'))) {
            $request->session()->regenerate();   // cegah session fixation
            return redirect('/biodata');
        }

        // Gagal: kembali ke form, pertahankan input email lewat old()
        return back()
            ->withErrors(['email' => 'Email/NIM atau kata sandi salah. Periksa kembali lalu coba lagi.'])
            ->onlyInput('email');
    }

    // POST /logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Anda telah keluar.');
    }
}
