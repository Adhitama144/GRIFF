<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;

class Landing extends Controller
{
    public function Home()
    {
        $session = Session::select([
            'id',
            'name',
            'location',
            'room',
            'qty',
            'start_time',
            'poster_url',
        ])
            ->orderBy('start_time', 'asc')
            ->get()
            ->map(function ($item) {
                $item->date = $item->start_time->format('d M Y');
                $item->time = $item->start_time->format('H:i');
                return $item;
            });

        return view('home', compact('session'));
    }
}
