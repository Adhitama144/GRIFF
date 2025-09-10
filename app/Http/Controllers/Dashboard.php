<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use App\Models\Film;
use App\Models\Session;
use App\Models\Ticket;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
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
        $totalUsers      = User::count();
        $totalFilms      = Film::count();
        $totalSessions   = Session::count();
        $totalTickets    = Ticket::count();
        $TicketPresence = Ticket::where('status', 'checked_in')->count();
        $TotalVotes      = Vote::count();

        $tickets = DB::table('sessions')
            ->select(
                'sessions.id',
                'sessions.name as title',
                DB::raw('COUNT(tickets.id) as total_tickets')
            )
            ->leftJoin('tickets', 'sessions.id', '=', 'tickets.session_id')
            ->groupBy('sessions.id', 'sessions.name')
            ->orderBy('sessions.name')
            ->get();

        $ticketChart = [
            'labels' => $tickets->pluck('title'),
            'data'   => $tickets->pluck('total_tickets'),
        ];

        $votes = Film::select('films.id', 'films.title', DB::raw('COUNT(votes.id) as total_votes'))
            ->leftJoin('votes', 'films.id', '=', 'votes.film_id')
            ->groupBy('films.id', 'films.title')
            ->orderBy('total_votes', 'desc')
            ->get();

        $voteChart = [
            'labels' => $votes->pluck('title'),
            'data'   => $votes->pluck('total_votes'),
        ];

        return view('dashboard-admin', [
            'totalUsers'     => $totalUsers,
            'totalFilms'     => $totalFilms,
            'totalSessions'  => $totalSessions,
            'totalTickets'   => $totalTickets,
            'TicketPresence' => $TicketPresence,
            'TotalVotes'     => $TotalVotes,
            'ticketChart'    => $ticketChart,
            'voteChart'      => $voteChart,
        ]);
    }

    private function DashboardChecker()
    {
        $totalTickets    = Ticket::count();
        $TicketPresence = Ticket::where('status', 'checked_in')->count();
        return view('dashboard-checker', compact('totalTickets', 'TicketPresence'));
    }

    private function DashboardUser()
    {
        $mytotaltickets = Ticket::where('user_id', Auth::user()->id)->count();
        return view('dashboard-user', compact('mytotaltickets'));
    }

    public function profile()
    {
        $user = User::where('id', Auth::user()->id)->first();
        return view('profile', compact('user'));
    }

    public function profile_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|max:255',
            'whatsapp'              => 'required|string|max:20',
            'email'                 => 'required|string|email|max:255|unique:users,email,' . Auth::user()->id,
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            User::where('id', Auth::user()->id)->update([
                'name'     => $request->name,
                'whatsapp' => $request->whatsapp,
                'email'    => $request->email
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to update profile, please try again');
        }

        return back()->with('success', 'Profile updated successfully');
    }

    public function change_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'OldPassword' => 'required',
            'NewPassword' => [
                'required',
                'string',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'ConfirmPassword' => 'required|same:NewPassword',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $user = User::where('id', Auth::user()->id)->first();
            $user->password = $request->NewPassword;
            $user->save();
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to update password, please try again');
        }

        return back()->with('success', 'Password updated successfully');
    }
}
