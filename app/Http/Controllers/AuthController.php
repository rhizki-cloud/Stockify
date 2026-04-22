<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityLogService;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $credentials = $request->only('email', 'password');
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
    
            ActivityLogService::log(
                'Login',
                'User berhasil login ke sistem.'
            );
    
            return redirect()->route('dashboard')
                ->with('success', 'Login berhasil.');
        }
    
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }
    
    public function logout(Request $request)
    {
        $user = auth()->user();
    
        if ($user) {
            ActivityLogService::log(
                'Logout',
                'User logout dari sistem.',
                $user->id
            );
        }
    
        Auth::logout();
    
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('login');
    }
}