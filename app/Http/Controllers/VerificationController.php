<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class VerificationController extends Controller
{
    /**
     * Tampilkan halaman ambil foto.
     */
    public function show()
    {
        return view('verification');
    }

    /**
     * Proses foto yang dikirim.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'image' => 'required|string', // Pastikan ini string base64
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            // --- PROSES BASE64 ---
            $base64String = $request->input('image');

            // Deteksi Mime Type dan bersihkan header "data:image/xyz;base64,"
            // Jika string menyertakan header, kita perlu memisahkannya
            if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
                $base64String = substr($base64String, strpos($base64String, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif
                $mimeType = 'image/' . $type;
            } else {
                // Default jika tidak ada header, asumsikan jpeg
                $mimeType = 'image/jpeg';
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
                                'text' => "Ekstrak data dari kartu identitas ini. Ambil field: Nama, Tempat Lahir, Tanggal Lahir, Jenis Kelamin. \n\nKembalikan HANYA format JSON valid. Struktur key JSON: nama, tempat_lahir, tanggal_lahir (format YYYY-MM-DD), jenis_kelamin (L/P)."
                            ],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $base64String // Data bersih tanpa header
                                ]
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
            $rawJson = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$rawJson) {
                return back()->with('error', 'Verification failed. Please try again.');
            }

            // Convert ke Array PHP
            $dataSiswa = json_decode($rawJson, true);

            // --- SIMPAN KE DATABASE ---
            $siswa = auth()->user();
            $siswa->name = $dataSiswa['nama'];
            $siswa->tempat_lahir = $dataSiswa['tempat_lahir'];
            $siswa->tanggal_lahir = $dataSiswa['tanggal_lahir'];

            if ($dataSiswa['jenis_kelamin'] == 'L') {
                $siswa->jenis_kelamin = 'Laki-laki';
            } else {
                $siswa->jenis_kelamin = 'Perempuan';
            }

            $siswa->save();

            return redirect()->route('dashboard')
                ->with('success', 'Identity verification successful.');
        } catch (\Exception $e) {
            Log::error("OCR Error: " . $e->getMessage());
            return back()->with('error', 'Verification failed. Please try again.');
        }
    }
}
