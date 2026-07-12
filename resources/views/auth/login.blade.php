@extends('layouts.app')
@section('title', 'Login')

@section('content')

    <style>
        body {
            min-height:100vh;
            background:linear-gradient(135deg,#4338ca,#7c3aed,#a855f7);
            background-size:300% 300%;
            animation:bgMove 10s ease infinite;
            overflow-x:hidden;
        }

        @keyframes bgMove {
            0%{background-position:0% 50%;}
            50%{background-position:100% 50%;}
            100%{background-position:0% 50%;}
        }

        .bg-shape {
            position:fixed;
            border-radius:50%;
            filter:blur(60px);
            opacity:.25;
            z-index:0;
        }

        .shape1 {
            width:250px;
            height:250px;
            background:#fff;
            top:-60px;
            left:-60px;
        }

        .shape2 {
            width:300px;
            height:300px;
            background:#60a5fa;
            right:-80px;
            bottom:-80px;
        }

        .login-wrapper {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            position:relative;
            z-index:2;
        }

        .login-card {
            width:100%;
            max-width:1050px;
            border:none;
            border-radius:30px;
            overflow:hidden;
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(20px);
            box-shadow:0 20px 60px rgba(0,0,0,.25);
        }

        .login-left {
            height:100%;
            padding:60px 50px;
            background:linear-gradient(160deg,#4338ca,#7c3aed,#9333ea);
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .logo-circle {
            width:90px;
            height:90px;
            border-radius:50%;
            background:rgba(255,255,255,.18);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:40px;
            margin-bottom:25px;
            border:2px solid rgba(255,255,255,.3);
        }

        .login-left h2 {
            font-weight:700;
            margin-bottom:20px;
        }

        .login-left p {
            font-size:15px;
            line-height:1.8;
            opacity:.9;
        }

        .feature {
            display:flex;
            align-items:center;
            margin-top:18px;
            font-size:14px;
        }

        .feature i {
            margin-right:10px;
            color:#facc15;
        }

        .login-right {
            padding:60px;
            background:rgba(255,255,255,.95);
        }

        .login-title {
            font-weight:700;
            color:#312e81;
        }

        .subtitle {
            color:#6b7280;
            margin-bottom:35px;
        }

        .form-label {
            font-weight:600;
            color:#374151;
        }

        .input-group-text {
            border-radius:14px 0 0 14px;
            background:#eef2ff;
            border:1px solid #d1d5db;
        }

        .form-control {
            border-radius:0 14px 14px 0;
            padding:12px;
            border:1px solid #d1d5db;
        }

        .form-control:focus {
            border-color:#7c3aed;
            box-shadow:0 0 0 .2rem rgba(124,58,237,.15);
        }

        .btn-login {
            width:100%;
            border:none;
            border-radius:14px;
            padding:13px;
            font-weight:600;
            background:linear-gradient(135deg,#4338ca,#7c3aed);
            color:white;
            transition:.3s;
        }

        .btn-login:hover {
            transform:translateY(-3px);
            box-shadow:0 15px 25px rgba(124,58,237,.3);
            color:white;
        }

        .register-link {
            color:#7c3aed;
            text-decoration:none;
            font-weight:600;
        }

        .register-link:hover {
            color:#4338ca;
        }

        .footer-text {
            font-size:13px;
            color:#9ca3af;
            margin-top:35px;
        }

        @media(max-width:768px) {
            .login-right {
                padding:35px;
            }

            .login-card {
                margin:20px;
            }
        }
    </style>

    <div class="bg-shape shape1"></div>

    <div class="bg-shape shape2"></div>

    <div class="container login-wrapper">
        <div class="card login-card">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-left">
                        <div class="logo-circle">
                            ❤
                        </div>

                        <h2>Crowdfunding Platform</h2>

                        <p>
                            Mari bersama menciptakan perubahan. Setiap donasi yang diberikan
                            akan membantu mereka yang membutuhkan dan membawa harapan baru.
                        </p>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Donasi Aman & Transparan
                        </div>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Pantau Progress Kampanye
                        </div>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Kelola Riwayat Donasi
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="login-right">
                        <h2 class="login-title">
                            Selamat Datang
                        </h2>

                        <p class="subtitle">
                            Silakan login untuk melanjutkan ke akun Anda.
                        </p>

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">
                                    Email
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>

                                    <input type="email" class="form-control" name="email" placeholder="Masukkan Email" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Password
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>

                                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password" required>
                                </div>
                            </div>

                            <button class="btn btn-login">
                                Login
                            </button>

                            <div class="text-center mt-4">
                                Belum punya akun?

                                <a href="{{ route('register') }}" class="register-link">
                                    Daftar Sekarang
                                </a>
                            </div>
                        </form>

                        <div class="text-center footer-text">
                            © {{ date('Y') }} Crowdfunding Platform - Loop Group (JDNL)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection