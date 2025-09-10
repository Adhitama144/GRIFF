<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Ticket;

class Checker extends Controller
{
    public function CheckIn()
    {
        $sessions = Session::orderBy('name', 'asc')->get();
        return view('checkin', compact('sessions'));
    }

    public function Scan($id)
    {
        $session = Session::where('id', $id)->first();
        if (!$session) {
            return redirect()->route('checkin');
        }
        return view('scan', compact('session'));
    }

    public function CheckInUpdate($session = null, $user = null)
    {
        if (!$session || !$user) {
            return response()->json(['message' => 'Tiket tidak valid'], 404);
        }

        $ticket = Ticket::where('session_id', $session)->where('user_id', $user)->first();

        if (!$ticket) {
            return response()->json(['message' => 'Tiket tidak valid'], 404);
        }

        if ($ticket->status == 'checked_in') {
            return response()->json(['message' => 'Tiket sudah check-in'], 400);
        }

        $ticket->status = 'checked_in';
        $ticket->save();

        $nama = $ticket->user->name;

        return response()->json(['message' =>  $nama . ' berhasil check-in'], 200);
    }
}
