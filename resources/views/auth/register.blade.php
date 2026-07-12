@extends('layouts.app')
@section('title', 'Register')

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
            filter:blur(70px);
            opacity:.25;
            z-index:0;
        }

        .shape1 {
            width:260px;
            height:260px;
            background:#ffffff;
            top:-70px;
            left:-70px;
        }

        .shape2 {
            width:320px;
            height:320px;
            background:#60a5fa;
            bottom:-80px;
            right:-80px;
        }

        .register-wrapper {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            position:relative;
            z-index:2;
        }

        .register-card {
            width:100%;
            max-width:1080px;
            border:none;
            border-radius:30px;
            overflow:hidden;
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(20px);
            box-shadow:0 25px 60px rgba(0,0,0,.25);
        }

        .register-left {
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
            border:2px solid rgba(255,255,255,.3);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:40px;
            margin-bottom:25px;
        }

        .register-left h2 {
            font-weight:700;
            margin-bottom:20px;
        }

        .register-left p {
            line-height:1.8;
            opacity:.9;
            font-size:15px;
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

        .register-right {
            background:rgba(255,255,255,.95);
            padding:60px;
        }

        .title {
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
            background:#eef2ff;
            border:1px solid #d1d5db;
            border-radius:14px 0 0 14px;
        }

        .form-control {
            border-radius:0 14px 14px 0;
            border:1px solid #d1d5db;
            padding:12px;
        }

        .form-control:focus {
            border-color:#7c3aed;
            box-shadow:0 0 0 .2rem rgba(124,58,237,.15);
        }

        .btn-register {
            width:100%;
            border:none;
            border-radius:14px;
            padding:13px;
            color:white;
            font-weight:600;
            background:linear-gradient(135deg,#4338ca,#7c3aed);
            transition:.3s;
        }

        .btn-register:hover {
            color:white;
            transform:translateY(-3px);
            box-shadow:0 15px 25px rgba(124,58,237,.3);
        }

        .login-link {
            color:#7c3aed;
            text-decoration:none;
            font-weight:600;
        }

        .login-link:hover {
            color:#4338ca;
        }

        .footer-text {
            margin-top:35px;
            text-align:center;
            color:#9ca3af;
            font-size:13px;
        }

        @media(max-width:768px) {
            .register-right {
                padding:35px;
            }

            .register-card {
                margin:20px;
            }
        }

    </style>

    <div class="bg-shape shape1"></div>

    <div class="bg-shape shape2"></div>

    <div class="container register-wrapper">
        <div class="card register-card">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="register-left">
                        <div class="logo-circle">
                            ❤
                        </div>

                        <h2>Bergabung Bersama Kami</h2>

                        <p>
                            Jadilah bagian dari ribuan donatur yang telah membantu banyak orang melalui berbagai kampanye sosial.
                        </p>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Registrasi Cepat & Mudah
                        </div>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Donasi Aman & Transparan
                        </div>

                        <div class="feature">
                            <i class="bi bi-check-circle-fill"></i>
                            Pantau Riwayat Donasi
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="register-right">
                        <h2 class="title">
                            Buat Akun Baru
                        </h2>

                        <p class="subtitle">
                            Lengkapi data di bawah ini untuk mulai berdonasi.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.process') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person-fill"></i>
                                    </span>

                                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Email
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>

                                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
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

                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-register">
                                Daftar Sekarang
                            </button>

                            <div class="text-center mt-4">
                                Sudah punya akun?

                                <a href="{{ route('login') }}" class="login-link">
                                    Login Sekarang
                                </a>
                            </div>
                        </form>

                        <div class="footer-text">
                            © {{ date('Y') }} Crowdfunding Platform - Loop Group (JDNL)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection