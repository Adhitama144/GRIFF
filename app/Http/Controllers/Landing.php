<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Session;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

    public function film_submission()
    {
        return view('film-submission');
    }

    public function film_submission_post(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'team_name' => 'required|string|max:255',
            'members' => 'required|string|max:255',
            'poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'trailer_url' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        if (!$request->hasFile('poster')) {
            return back()->with('error', 'Poster is required');
        }

        // --- PANGGIL GEMINI API ---
        $apiKey = env('GEMINI_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key={$apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => "Analisis konten ini apakah melanggar peraturan. peraturanna 1. spam (teks kacau atau tidak jelas)\n2. pornografi. \n\nKembalikan HANYA biner, jika melanggar 1 jika tidak 0 tanpa teks lain."
                        ],
                        [
                            'text' => $request->title . "\n\n" . $request->description
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json'
            ]
        ]);

        // Cek jika API gagal
        if ($response->failed()) {
            Log::error("API Error: " . $response->body());
            return back()->with('error', 'Verification failed. Please try again.');
        }

        // --- AMBIL HASIL JSON ---
        $result = $response->json();
        $klasifikasi = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if ($klasifikasi != '0') {
            return back()->with('error', 'Judul atau deskripsi melanggar peraturan. Silahkan coba lagi.')->withInput();
        }

        try {
            $film = Film::create([
                'title' => $request->title,
                'description' => $request->description,
                'team_name' => $request->team_name,
                'members' => $request->members,
                'trailer_url' => $request->trailer_url,
            ]);

            $refference_id = $film->id;
            $poster = $request->file('poster');

            $CDN_SOURCE = env('CDN_SOURCE');
            $CDN_API_KEY = env('CDN_API_KEY');

            $response = Http::attach(
                'file',
                file_get_contents($poster->getRealPath()),
                $poster->getClientOriginalName()
            )->post('https://cdn.spasimovingimage.com/api/v1/file-url', [
                'categories' => 'image',
                'source' => $CDN_SOURCE,
                'api_key' => $CDN_API_KEY,
                'reference_id' => $refference_id,
            ]);

            if ($response->successful()) {
                $poster_url = $response->json()['data']['file_url'];
                $id_file_cdn = $response->json()['data']['id'];
                Film::where('id', $film->id)->update([
                    'poster_url' => $poster_url,
                    'id_file_cdn' => $id_file_cdn
                ]);
            } else {
                Film::where('id', $film->id)->delete();
                return back()->with('error', 'Failed to create poster');
            }
        } catch (\Throwable $th) {
            Film::where('id', $film->id)->delete();
            return back()->with('error', 'Failed to create film');
        }

        return back()->with('success', 'Film submitted successfully');
    }
}
