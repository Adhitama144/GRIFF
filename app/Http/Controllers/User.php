<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Session;
use App\Models\Film;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class User extends Controller
{
    public function Ticket()
    {
        $tickets = Ticket::with('session')->where('user_id', Auth::user()->id)->get();
        return view('ticket', compact('tickets'));
    }

    public function BuyTicket(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|string|exists:sessions,id',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            // if user already have active session
            $activeSession = Ticket::with('session')
                ->where('user_id', Auth::id())
                ->whereHas('session', function ($q) {
                    $q->where('status', 'active');
                })
                ->first();

            if ($activeSession) {
                return back()->with('error', 'Anda masih memiliki tiket aktif.');
            }

            // if session is non active
            if (Session::where('id', $request->id)->first()->status != 'active') {
                return back()->with('error', 'Maaf, sesi ini sudah tutup.');
            }

            // if all seats are sold
            $jumlahKursi = Session::where('id', $request->id)->first()->qty;
            $jumlahTiketTerjual = Ticket::where('session_id', $request->id)->count();
            if ($jumlahTiketTerjual >= $jumlahKursi) {
                return back()->with('error', 'Maaf, semua kursi untuk sesi ini sudah penuh.');
            }

            // if user already bought a ticket
            $alreadyBooked = Ticket::where('session_id', $request->id)
                ->where('user_id', Auth::user()->id)
                ->first();

            if ($alreadyBooked) {
                return back()->with('error', 'Anda sudah membeli tiket untuk sesi ini.');
            }

            $seatNumber = $jumlahTiketTerjual + 1;

            Ticket::create([
                'user_id' => Auth::user()->id,
                'session_id' => $request->id,
                'seat' => $seatNumber,
                'qr_code' => $request->id . '/' . Auth::user()->id,
                'status' => 'booked',
            ]);

            return redirect()->route('ticket')->with('success', 'Berhasil membeli tiket');
        } catch (\Throwable $th) {
            return back()->with('error', 'Gagal membeli tiket');
        }
    }

    public function Vote()
    {
        return view('vote');
    }

    public function VoteFilm($id)
    {
        $films = Film::where('session_id', $id)->get();
        return view('vote-film', compact('films'));
    }
}
