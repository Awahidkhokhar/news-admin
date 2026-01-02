<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.templates.login.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
        
            if (Auth::user()->status === 0) {
                return redirect()->back()->withErrors(['Your account is inactive, please contact to admin'])->withInput();
            }

            if (Auth::user()->role == 'admin') {
                return redirect()->intended(route('dashboard'));
            } else {
                return redirect()->intended(route('reporter.news.active'));
            }
        }

        return redirect()->back()->withErrors(['Invalid credentials'])->withInput();
    }
    public function logout(Request $request)
    {
        Auth::logout();


        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect()->route('admin.login');
    }
}