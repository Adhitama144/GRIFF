<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Ticket;
use Carbon\Carbon;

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

    public function SessionDetail($id)
    {
        if (!Session::where('id', $id)->exists()) {
            return redirect()->route('home');
        }

        $session = Session::where('id', $id)->first();
        $session->date = Carbon::parse($session->start_time)->format('d M Y');
        $session->time = Carbon::parse($session->start_time)->format('H:i');

        $films = $session->films()->get();

        $jumlahKursi = Session::where('id', $id)->first()->qty;
        $jumlahTiketTerjual = Ticket::where('session_id', $id)->count();
        $available = $jumlahKursi - $jumlahTiketTerjual;

        $ready = true;
        if ($jumlahTiketTerjual >= $jumlahKursi) {
            $ready = false;
        }

        if ($session->status != 'active') {
            $ready = false;
        }

        return view('session-detail', compact('session', 'films', 'available', 'ready', 'jumlahKursi'));
    }
}
