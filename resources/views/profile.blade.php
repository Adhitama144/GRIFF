@extends('layouts.template-dashboard')

@section('title', 'profile')

@section('content')
@if (session('success'))
<div class="mb-3 alert alert-success">
    {{ session('success') }}
</div>
@endif
@if (session('error'))
<div class="mb-3 alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Personal Information</h6>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label for="name">WhatsApp</label>
                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ $user->whatsapp }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('change.password') }}">
            @csrf

            <div class="form-group position-relative">
                <label for="OldPassword">Current Password</label>
                <input type="password" class="form-control pr-5" id="OldPassword" name="OldPassword" required>
                <span class="position-absolute" style="top: 40px; right: 10px; cursor: pointer;"
                    onclick="togglePassword('OldPassword', 'iconOld')">
                    <i id="iconOld" class="fa fa-eye"></i>
                </span>
            </div>

            <div class="form-group position-relative">
                <label for="NewPassword">New Password</label>
                <input type="password" class="form-control pr-5" id="NewPassword" name="NewPassword" required>
                <span class="position-absolute" style="top: 40px; right: 10px; cursor: pointer;"
                    onclick="togglePassword('NewPassword', 'iconNew')">
                    <i id="iconNew" class="fa fa-eye"></i>
                </span>
            </div>

            <div class="form-group position-relative">
                <label for="ConfirmPassword">Confirm Password</label>
                <input type="password" class="form-control pr-5" id="ConfirmPassword" name="ConfirmPassword" required>
                <span class="position-absolute" style="top: 40px; right: 10px; cursor: pointer;"
                    onclick="togglePassword('ConfirmPassword', 'iconConfirm')">
                    <i id="iconConfirm" class="fa fa-eye"></i>
                </span>
            </div>

            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</div>
@endsection