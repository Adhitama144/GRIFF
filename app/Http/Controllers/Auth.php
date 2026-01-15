<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth as Session;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Socialite;

class Auth extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        try {
            $user = Socialite::driver('google')->user();

            $existingUser = User::where('email', $user->email)->first();

            if ($existingUser) {
                Session::login($existingUser);

                if ($user->role === 'user') {
                    return redirect('/#jadwal');
                }

                return redirect()->route('dashboard');
            }

            $newUser = User::create([
                'email' => $user->email,
            ]);

            Session::login($newUser);
            return redirect('/#jadwal');
        } catch (Exception $e) {
            Log::error('Gagal lanjut dengan Google: ' . $e->getMessage());
            return back()->with('error', 'Gagal lanjut dengan Google');
        }
    }

    public function logout()
    {
        Session::logout();
        return redirect('/');
    }
}
