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
                            <a href="{{ route('oauth.google') }}" class="btn btn-light btn-block btn-lg shadow-lg mt-3">
                                <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Logo"
                                    class="me-2 mb-1" width="22" height="22"> Lanjutkan dengan Google
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection