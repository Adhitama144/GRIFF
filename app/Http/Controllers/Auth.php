<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth as Session;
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
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::login($user);

            if ($user->role === 'user') {
                return redirect('/#jadwal');
            }
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid email or password');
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
            'password'              => [
                'required',
                'string',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'repeat_password'       => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $user = User::create([
                'name'     => $request->name,
                'whatsapp' => $request->whatsapp,
                'email'    => $request->email,
                'password' => $request->password,
                'role'     => 'user',
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to register, please try again');
        }

        if (!$user) {
            return back()->with('error', 'Failed to register, please try again');
        }

        Session::login($user);

        if ($user->role === 'user') {
            return redirect('/#jadwal');
        }

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Session::logout();
        return redirect('/');
    }
}
