<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginAdmin(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // cek kredensial
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

            // cek apakah superadmin
            if (Auth::user()->email == 'superadmin@gmail.com') {
                return redirect()->intended('/dashboard/admin/index');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function logout(): RedirectResponse
    {
        Session::flush();
        Auth::logout();

        return redirect()->route('index');
    }
}
