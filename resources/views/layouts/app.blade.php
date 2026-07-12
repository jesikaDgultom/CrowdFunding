<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:
            radial-gradient(circle at top,#eef2ff,#f8fafc 60%);
            min-height:100vh;
        }

        /* Scrollbar */

        ::-webkit-scrollbar{
            width:8px;
        }

        ::-webkit-scrollbar-thumb{
            background:#6366f1;
            border-radius:20px;
        }

        /* Navbar */

        .navbar-custom{
            background: rgba(79,70,229,.88);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
            padding: 14px 0;

            position: relative;
            z-index: 9999;
        }

        .brand-logo{
            color:white !important;
            text-decoration:none;
            font-size:22px;
            font-weight:700;
            letter-spacing:.4px;
        }

        .nav-link-custom{
            color:white !important;
            padding:10px 18px;
            border-radius:12px;
            transition:.3s;
            font-weight:500;
        }

        .nav-link-custom:hover{
            background:rgba(255,255,255,.15);
            transform:translateY(-2px);
        }

        .card{
            border:none;
            border-radius:22px;
            box-shadow:0 15px 35px rgba(0,0,0,.08);
        }

        .btn{
            border-radius:12px;
            transition:.3s;
        }

        .btn:hover{
            transform:translateY(-2px);
        }

        .dropdown-menu{
            border:none;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 12px 30px rgba(0,0,0,.12);
        }

        .role-admin{
            background:linear-gradient(135deg,#dc2626,#ef4444);
        }

        .role-donatur{
            background:linear-gradient(135deg,#16a34a,#22c55e);
        }

        .role-admin,
        .role-donatur{
            color:white;
            padding:7px 18px;
            border-radius:30px;
            font-size:12px;
            font-weight:700;
        }

        .content-wrapper{
            padding:35px 0;
            animation:fadeUp .5s ease;
        }

        .alert{
            border:none;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        @keyframes fadeUp{
            from{
                opacity:0;
                transform:translateY(20px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        footer{
            margin-top:60px;
            color:#6b7280;
            font-size:14px;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a href="{{ url('/') }}" class="brand-logo">
                <i class="bi bi-heart-pulse-fill"></i>
                Crowdfunding
            </a>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                @auth
                    @php($user=auth()->user())

                    @if($user->role=='admin')
                        <a href="{{ url('/dashboard') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>

                        <a href="{{ url('/kampanye') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-megaphone"></i>
                            Kampanye
                        </a>

                        <a href="{{ url('/donasi') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-wallet2"></i>
                            Donasi
                        </a>
                    @endif

                    @if($user->role=='donatur')
                        <a href="{{ url('/dashboard') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>

                        <a href="{{ url('/kampanye') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-megaphone"></i>
                            Kampanye
                        </a>

                        <a href="{{ url('/riwayat-donasi') }}" class="nav-link-custom text-decoration-none">
                            <i class="bi bi-clock-history"></i>
                            Riwayat
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-light fw-semibold dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            {{ $user->name }}
                        </button>
                        
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="text-center py-3">
                                <span class="{{ $user->role=='admin' ? 'role-admin':'role-donatur' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li class="px-3 pb-3">

                                <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="button" id="btnLogout" class="btn btn-danger w-100">
                                        <i class="bi bi-box-arrow-right"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-light">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <div class="container content-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

        <footer class="text-center">
            <hr>

            <p>
                © {{ date('Y') }} Crowdfunding System • Loop Group (JDNL)
            </p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('btnLogout').addEventListener('click', function () {
            Swal.fire({
                title: 'Apakah Anda yakin ingin logout?',
                text: 'Anda harus login kembali untuk mengakses sistem.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
                background: '#fff',
                borderRadius: '20px',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Berhasil Logout',
                        text: 'Sampai jumpa kembali!',
                        icon: 'success',
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        document.getElementById('logoutForm').submit();
                    });
                }
            });
        });
    </script>

    <script>
        document.querySelectorAll('.btn-delete').forEach(function(button){
            button.addEventListener('click', function(){
                let form = this.closest('.form-delete');

                Swal.fire({
                    title: 'Hapus Kampanye?',
                    text: 'Data kampanye yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    allowOutsideClick: false
                }).then((result)=>{
                    if(result.isConfirmed){
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Kampanye berhasil dihapus.',
                            icon: 'success',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(()=>{
                            form.submit();
                        });
                    }
                });
            });
        });
    </script>

    <script>
        document.querySelectorAll('.form-validasi').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Donasi?',
                    text: 'Donasi yang telah divalidasi akan diterima dan dana akan masuk ke total kampanye.',
                    showCancelButton: true,
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Terima',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#16a34a'
            });
        </script>
    @endif

</body>

</html>