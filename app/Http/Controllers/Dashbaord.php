<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class Dashbaord extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return $this->DashboardAdmin();
        } else if (Auth::user()->role === 'checker') {
            return $this->DashboardChecker();
        } else {
            return $this->DashboardUser();
        }
    }

    private function DashboardAdmin()
    {
        return view('dashboard');
    }

    private function DashboardChecker()
    {
        return view('dashboard');
    }

    private function DashboardUser()
    {
        return view('dashboard');
    }
}
