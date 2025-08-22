@extends('layouts.template-auth')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center align-items-center min-vh-100 min-vh-lg-0 py-lg-5">
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-block bg-login-image">
                        <img class="img-fluid h-100" src="/img/bgauth.webp" alt="gambar" loading="lazy">
                    </div>
                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h3 text-gray-900">Welcome Back!</h1>
                                <p class="mb-4">Please login to your account.</p>
                            </div>
                            @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                            @endif
                            <form class="user" method="POST" action="{{ route('login.handle') }}">
                                @csrf
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user"
                                        id="email" name="email" placeholder="Email" required>
                                </div>
                                <div class="form-group position-relative">
                                    <input type="password" class="form-control form-control-user"
                                        id="password" name="password" placeholder="Password" required>
                                    <button type="button" class="btn position-absolute p-0 border-0 bg-transparent"
                                        style="right: 10px; top: 50%; transform: translateY(-50%);"
                                        onclick="togglePassword()">
                                        <i id="toggleIcon" class="fas fa-eye"></i>
                                    </button>
                                </div>

                                <script>
                                    function togglePassword() {
                                        const input = document.getElementById("password");
                                        const icon = document.getElementById("toggleIcon");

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
                                <input type="submit" value="Login" class="btn btn-primary btn-user btn-block">
                            </form>
                            <a class="mt-1 btn btn-link mb-0" href="">Forgot Password</a>
                            <hr class="my-1">
                            <div class="d-flex justify-content-center align-items-center">
                                <p class="mb-0 mr-2">Don't have an account?</p>
                                <a href="{{ route('register') }}">Register</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection