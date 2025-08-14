<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Auth extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function login_handle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors(['login' => $validator->errors()->first()])
                ->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('login', 'Invalid email or password');
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function register()
    {
        return view('register');
    }

    public function register_handle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|max:255',
            'whatsapp'              => 'required|string|max:20',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|string|min:6',
            'repeat_password'       => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors(['register' => $validator->errors()->first()])
                ->withInput();
        }

        $user = User::create([
            'name'     => $request->name,
            'whatsapp' => $request->whatsapp,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        if (!$user) {
            return back()->with('register', 'Failed to register, please try again');
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
