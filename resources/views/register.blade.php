@extends('layouts.template-auth')

@section('title', 'Register')

@section('content')
<div class="min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card o-hidden border-0 shadow-lg my-5 w-100">
        <div class="card-body p-0">
            <div class="row">
                <div class="col-lg-5 d-none d-lg-block bg-register-image">
                    <img class="img-fluid h-100" src="/img/bgauth.webp" alt="register" loading="lazy">
                </div>
                <div class="col-lg-7">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h3 text-gray-900">Create an Account!</h1>
                            <p class="mb-4">Before you get started, you need to create an account!</p>
                        </div>
                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif
                        <form class="user" method="POST" action="{{ route('register.handle') }}">
                            @csrf
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <input type="text" class="form-control form-control-user" id="name" name="name" placeholder="Name" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control form-control-user" id="whatsapp" name="whatsapp" placeholder="WhatsApp" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Email Address" required>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0 position-relative">
                                    <input type="password" class="form-control form-control-user"
                                        id="password" name="password" placeholder="Password" required>
                                    <button type="button" class="btn position-absolute p-0 border-0 bg-transparent"
                                        style="right: 30px; top: 50%; transform: translateY(-50%);"
                                        onclick="togglePassword('password', 'iconPassword')">
                                        <i id="iconPassword" class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="col-sm-6 position-relative">
                                    <input type="password" class="form-control form-control-user"
                                        id="repeat_password" name="repeat_password" placeholder="Repeat Password" required>
                                    <button type="button" class="btn position-absolute p-0 border-0 bg-transparent"
                                        style="right: 30px; top: 50%; transform: translateY(-50%);"
                                        onclick="togglePassword('repeat_password', 'iconRepeat')">
                                        <i id="iconRepeat" class="fas fa-eye"></i>
                                    </button>
                                </div>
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
                            <input type="submit" value="Register New Account" class="btn btn-primary btn-user btn-block">
                        </form>
                        <hr>
                        <div class="d-flex justify-content-center align-items-center">
                            <p class="mb-0 mr-2">Already have an account?</p>
                            <a href="{{ route('login') }}">Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection