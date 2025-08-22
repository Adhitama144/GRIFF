<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Session;
use App\Models\Film;
use App\Models\Vote;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class User extends Controller
{
    public function Ticket()
    {
        $tickets = Ticket::with('session')->where('user_id', Auth::user()->id)->get();
        return view('ticket', compact('tickets'));
    }

    public function TicketDetail($id)
    {
        $ticket = Ticket::with('session')->where('id', $id)->first();

        $totalfilm = Film::where('session_id', $ticket->session_id)->count();

        return response()->json([
            'ticket'    => $ticket,
            'totalfilm' => $totalfilm,
        ]);
    }

    public function TicketQR($id)
    {
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::user()->id)->first();

        $qr = QrCode::size(500)->margin(2)->generate($ticket->id);

        return response($qr)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $ticket->id . '.svg"');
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
        if (!Session::where('id', $id)->where('status', 'active')->exists()) {
            return redirect()->route('dashboard');
        }

        $user_id = Auth::user()->id;

        $ticket = Ticket::where('session_id', $id)->where('user_id', $user_id)->where('status', 'checked_in')->first();

        if (!$ticket) {
            return redirect()->route('dashboard');
        }

        $films = Film::where('session_id', $id)->get();
        return view('vote-film', compact('films', 'id'));
    }

    public function VoteFilmHandle(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'session_id' => 'required|string|exists:sessions,id',
                'film_id'    => 'required|string|exists:films,id',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $alreadyVoted = Vote::whereHas('ticket', function ($q) use ($request) {
                $q->where('session_id', $request->session_id)
                    ->where('user_id', Auth::id());
            })->first();

            if ($alreadyVoted) {
                return back()->with('error', 'Anda sudah voting untuk sesi ini');
            }

            $ticket = Ticket::where('session_id', $request->session_id)
                ->where('user_id', Auth::user()->id)->first();

            if (!$ticket) {
                return back()->with('error', 'Anda tidak punya tiket untuk sesi ini');
            }

            if ($ticket->status != 'checked_in') {
                return back()->with('error', 'Anda belum check-in untuk sesi ini');
            }

            Vote::create([
                'ticket_id' => $ticket->id,
                'session_id' => $request->session_id,
                'film_id'   => $request->film_id,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return back()->with('error', 'Gagal voting');
        }

        return back()->with('success', 'Berhasil voting');
    }
}
