<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;
use App\Models\User;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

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
            'qty',
            'start_time',
            'end_time',
        ])->orderBy('created_at', 'desc');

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
            'quantity' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_date' => 'required|date',
            'end_time' => 'required|date_format:H:i',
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

            Session::create([
                'name' => $request->name,
                'location' => $request->location,
                'qty' => $request->quantity,
                'start_time' => $start_time,
                'end_time' => $end_time
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to create session');
        }

        return back()->with('success', 'Session created successfully');
    }

    public function session_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'edit_id' => 'required|string',
            'edit_name' => 'required|string|max:255',
            'edit_location' => 'required|string|max:255',
            'edit_quantity' => 'required|integer|min:1',
            'edit_start_date' => 'required|date',
            'edit_start_time' => 'required|date_format:H:i',
            'edit_end_date' => 'required|date',
            'edit_end_time' => 'required|date_format:H:i',
        ]);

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

            Session::where('id', $request->edit_id)->update(
                [
                    'name' => $request->edit_name,
                    'location' => $request->edit_location,
                    'qty' => $request->edit_quantity,
                    'start_time' => $start_time,
                    'end_time' => $end_time
                ]
            );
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
            Session::where('id', $request->delete_id)->delete();
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to delete session');
        }

        return back()->with('success', 'Session deleted successfully');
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
            'role'
        ])->orderBy('created_at', 'desc');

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
            'role' => 'required|string',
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
                'role' => $request->role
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
            'edit_role' => 'required|string',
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
                'role' => $request->edit_role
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
}
