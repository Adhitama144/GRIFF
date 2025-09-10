<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use App\Models\Session;
use App\Models\Film;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Http;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Admin extends Controller
{
    public function session()
    {
        return view('session');
    }

    public function session_data()
    {
        $query = Session::select([
            'id',
            'name',
            'location',
            'room',
            'qty',
            'start_time',
            'end_time',
            'poster_url',
            'status',
        ])->orderBy('name', 'asc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('id', function ($session) {
                return $session->id;
            })
            ->editColumn('start_time', function ($session) {
                return Carbon::parse($session->start_time)
                    ->locale('id')
                    ->translatedFormat('d F Y H:i');
            })
            ->editColumn('end_time', function ($session) {
                return Carbon::parse($session->end_time)
                    ->locale('id')
                    ->translatedFormat('d F Y H:i');
            })
            ->addColumn('action', function ($session) {
                return '<div class="d-flex">
                            <button type="button" class="btn btn-primary btn-rounded" 
                                style="color: #ffffff; margin-right: 10px" 
                                data-toggle="modal" 
                                data-target="#PosterSessionModal" 
                                data-id="' . $session->poster_url . '">
                                <i class="fa fa-image"></i>
                            </button>
                            <button type="button" class="btn btn-warning btn-rounded" 
                                style="color: #ffffff; margin-right: 10px" 
                                data-toggle="modal" 
                                data-target="#EditSessionModal" 
                                data-id="' . $session->id . '">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-rounded" 
                                style="color: #ffffff" 
                                data-toggle="modal" 
                                data-target="#DeleteSessionModal" 
                                data-id="' . $session->id . '">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>';
            })
            ->make(true);
    }

    public function session_data_id($id)
    {
        return response()->json(Session::where('id', $id)->first());
    }

    public function session_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'room' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_date' => 'required|date',
            'end_time' => 'required|date_format:H:i',
            'poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $start_time = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->start_date . ' ' . $request->start_time
            )->format('Y-m-d H:i:s');

            $end_time = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->end_date . ' ' . $request->end_time
            )->format('Y-m-d H:i:s');

            $session = Session::create([
                'name' => $request->name,
                'location' => $request->location,
                'room' => $request->room,
                'qty' => $request->quantity,
                'start_time' => $start_time,
                'end_time' => $end_time
            ]);

            $poster = $request->file('poster');
            $reference_id = $session->id;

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
                'reference_id' => $reference_id,
            ]);

            if ($response->successful()) {
                $poster_url = $response->json()['data']['file_url'];
                $id_file_cdn = $response->json()['data']['id'];
                Session::where('id', $session->id)->update([
                    'poster_url' => $poster_url,
                    'id_file_cdn' => $id_file_cdn
                ]);
            } else {
                Session::where('id', $session->id)->delete();
                return back()->with('error', 'Failed to create session');
            }
        } catch (\Throwable $th) {
            Session::where('id', $session->id)->delete();
            return back()->with('error', 'Failed to create session');
        }

        return back()->with('success', 'Session created successfully');
    }

    public function session_update(Request $request)
    {
        if ($request->hasFile('edit_poster') && $request->file('edit_poster')->isValid()) {
            $validator = Validator::make($request->all(), [
                'edit_id' => 'required|string',
                'edit_name' => 'required|string|max:255',
                'edit_location' => 'required|string|max:255',
                'edit_room' => 'required|string|max:255',
                'edit_quantity' => 'required|integer|min:1',
                'edit_start_date' => 'required|date',
                'edit_start_time' => 'required|date_format:H:i',
                'edit_end_date' => 'required|date',
                'edit_end_time' => 'required|date_format:H:i',
                'edit_status' => 'required|string',
                'edit_poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'edit_id' => 'required|string',
                'edit_name' => 'required|string|max:255',
                'edit_location' => 'required|string|max:255',
                'edit_room' => 'required|string|max:255',
                'edit_quantity' => 'required|integer|min:1',
                'edit_start_date' => 'required|date',
                'edit_start_time' => 'required|date_format:H:i',
                'edit_end_date' => 'required|date',
                'edit_end_time' => 'required|date_format:H:i',
                'edit_status' => 'required|string',
            ]);
        }

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $start_time = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->edit_start_date . ' ' . $request->edit_start_time
            )->format('Y-m-d H:i:s');

            $end_time = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->edit_end_date . ' ' . $request->edit_end_time
            )->format('Y-m-d H:i:s');

            if ($request->hasFile('edit_poster') && $request->file('edit_poster')->isValid()) {
                $CDN_SOURCE = env('CDN_SOURCE');
                $CDN_API_KEY = env('CDN_API_KEY');

                $refference_id = $request->edit_id;
                Http::delete('https://cdn.spasimovingimage.com/api/v1/file-url/' . $CDN_SOURCE . '/' . $refference_id . '/image');

                $poster = $request->file('edit_poster');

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
                    Session::where('id', $request->edit_id)->update([
                        'poster_url' => $poster_url,
                        'id_file_cdn' => $id_file_cdn
                    ]);
                } else {
                    return back()->with('error', 'Failed to update poster');
                }
            }

            Session::where('id', $request->edit_id)->update([
                'name' => $request->edit_name,
                'location' => $request->edit_location,
                'room' => $request->edit_room,
                'qty' => $request->edit_quantity,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'status' => $request->edit_status
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to update session');
        }

        return back()->with('success', 'Session updated successfully');
    }

    public function session_delete(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'delete_id' => 'required|string',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $CDN_SOURCE = env('CDN_SOURCE');
            $refference_id = $request->delete_id;
            Http::delete('https://cdn.spasimovingimage.com/api/v1/file-url/' . $CDN_SOURCE . '/' . $refference_id . '/image');
            Session::where('id', $request->delete_id)->delete();
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to delete session');
        }

        return back()->with('success', 'Session deleted successfully');
    }

    public function film()
    {
        $sessions = Session::select(['id', 'name',])->orderBy('created_at', 'desc')->get();
        return view('film', ['sessions' => $sessions]);
    }

    public function film_cards(Request $request)
    {
        $perPage = 10;
        $query = Film::with('session')->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('session', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $films = $query->paginate($perPage);

        $films->getCollection()->transform(function ($film) {
            $film->description = Str::limit($film->description, 100);
            return $film;
        });

        return response()->json($films);
    }

    public function film_data_id($id)
    {
        return response()->json(Film::where('id', $id)->first());
    }

    public function film_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'trailer_url' => 'required|string',
            'session_id' => 'required|string|exists:sessions,id',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        if (!$request->hasFile('poster')) {
            return back()->with('error', 'Poster is required');
        }

        try {
            $film = Film::create([
                'title' => $request->title,
                'description' => $request->description,
                'trailer_url' => $request->trailer_url,
                'session_id' => $request->session_id,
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

        return back()->with('success', 'Film created successfully');
    }

    public function film_update(Request $request)
    {
        if ($request->hasFile('edit_poster') && $request->file('edit_poster')->isValid()) {
            $validator = Validator::make($request->all(), [
                'edit_id' => 'required|string',
                'edit_title' => 'required|string|max:255',
                'edit_description' => 'required|string',
                'edit_poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
                'edit_trailer_url' => 'required|string',
                'edit_session_id' => 'required|string|exists:sessions,id',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'edit_id' => 'required|string',
                'edit_title' => 'required|string|max:255',
                'edit_description' => 'required|string',
                'edit_trailer_url' => 'required|string',
                'edit_session_id' => 'required|string|exists:sessions,id',
            ]);
        }

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            if ($request->hasFile('edit_poster') && $request->file('edit_poster')->isValid()) {
                $CDN_SOURCE = env('CDN_SOURCE');
                $CDN_API_KEY = env('CDN_API_KEY');

                $refference_id = $request->edit_id;
                Http::delete('https://cdn.spasimovingimage.com/api/v1/file-url/' . $CDN_SOURCE . '/' . $refference_id . '/image');

                $poster = $request->file('edit_poster');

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
                    Film::where('id', $request->edit_id)->update([
                        'poster_url' => $poster_url,
                    ]);
                } else {
                    return back()->with('error', 'Failed to update poster');
                }
            }

            Film::where('id', $request->edit_id)->update([
                'title' => $request->edit_title,
                'description' => $request->edit_description,
                'trailer_url' => $request->edit_trailer_url,
                'session_id' => $request->edit_session_id,
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to update film');
        }

        return back()->with('success', 'Film updated successfully');
    }

    public function film_delete(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'delete_id' => 'required|string',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            $CDN_SOURCE = env('CDN_SOURCE');
            $refference_id = $request->delete_id;
            Http::delete('https://cdn.spasimovingimage.com/api/v1/file-url/' . $CDN_SOURCE . '/' . $refference_id . '/image');
            Film::where('id', $request->delete_id)->delete();
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to delete film');
        }

        return back()->with('success', 'Film deleted successfully');
    }

    public function user()
    {
        return view('user');
    }

    public function user_data()
    {
        $query = User::select([
            'id',
            'name',
            'whatsapp',
            'email',
            'role',
        ])
            ->where('role', 'checker')
            ->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('id', function ($user) {
                return $user->id;
            })
            ->addColumn('action', function ($user) {
                return '<div class="d-flex">
                            <button type="button" class="btn btn-warning btn-rounded" 
                                style="color: #ffffff; margin-right: 10px" 
                                data-toggle="modal" 
                                data-target="#EditUserModal" 
                                data-id="' . $user->id . '">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-rounded" 
                                style="color: #ffffff" 
                                data-toggle="modal" 
                                data-target="#DeleteUserModal" 
                                data-id="' . $user->id . '">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function user_data_id($id)
    {
        return response()->json(User::where('id', $id)->first());
    }

    public function user_create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            User::create([
                'name' => $request->name,
                'whatsapp' => $request->whatsapp,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'checker'
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to create user');
        }

        return back()->with('success', 'User created successfully');
    }

    public function user_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'edit_id' => 'required|string',
            'edit_name' => 'required|string|max:255',
            'edit_whatsapp' => 'required|string|max:20',
            'edit_email' => 'required|string|email|max:255|unique:users,email,' . $request->edit_id,
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            User::where('id', $request->edit_id)->update([
                'name' => $request->edit_name,
                'whatsapp' => $request->edit_whatsapp,
                'email' => $request->edit_email,
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to update user');
        }

        return back()->with('success', 'User updated successfully');
    }

    public function user_delete(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'delete_id' => 'required|string',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        try {
            User::where('id', $request->delete_id)->delete();
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to delete user');
        }

        return back()->with('success', 'User deleted successfully');
    }

    public function vote_session()
    {
        $sessions = Session::select(['id', 'name', 'status'])->orderBy('name', 'asc')->get();
        return view('vote_session', ['sessions' => $sessions]);
    }

    public function vote_qr($id)
    {
        $session = Session::where('id', $id)->first();
        $qr = QrCode::format('png')->size(500)->margin(2)->generate(route('vote', ['id' => $session->id]));

        return response($qr)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $session->name . '.png"');
    }
}
