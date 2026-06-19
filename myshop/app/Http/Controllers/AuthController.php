<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function slider()
    {
        return view('slider');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fio' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'login' => 'required|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users,login',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'fio' => $request->fio,
            'phone' => $request->phone,
            'email' => $request->email,
            'login' => $request->login,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->route('home');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['login' => $request->login, 'password' => $request->password])) {
            return redirect()->route('home');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}
