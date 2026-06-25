<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.pages.home');
    }

    public function showLogin()
    {
        return view('admin.pages.login'); 
    }

    public function login(LoginRequest $request)
    {
        $request->authenticate();

        return redirect()->intended(route('admin.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}