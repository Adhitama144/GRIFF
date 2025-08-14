<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Auth extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function login_handle(Request $request) {}

    public function register()
    {
        return view('register');
    }

    public function register_handle(Request $request) {}

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
