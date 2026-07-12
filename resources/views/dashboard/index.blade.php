@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

    <style>
        .dashboard-header {
            background:linear-gradient(135deg,#4f46e5,#2563eb);
            color:white;
            border-radius:20px;

            position:relative;
            z-index:1;
        }

        .stat-card {
            border:none;
            border-radius:18px;
            overflow:hidden;
            transition:.3s;
        }

        .stat-card:hover {
            transform:translateY(-6px);
            box-shadow:0 15px 35px rgba(0,0,0,.15);
        }

        .stat-icon {
            width:65px;
            height:65px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            background:rgba(255,255,255,.2);
        }

        .donation-card {
            border:none;
            border-radius:18px;
            transition:.3s;
        }

        .donation-card:hover {
            transform:translateY(-4px);
            box-shadow:0 10px 25px rgba(0,0,0,.12);
        }

        .info-box {
            background:#f8fafc;
            border-radius:12px;
            padding:10px 15px;
        }

        .progress {
            height:8px;
            border-radius:20px;
        }
    </style>

    {{-- HEADER --}}
    <div class="card dashboard-header shadow-lg mb-4 border-0">
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">
                        Selamat Datang, {{ auth()->user()->name }}
                    </h2>

                    <p class="mb-3 opacity-75">
                        Dashboard Sistem Crowdfunding
                    </p>

                    <span class="badge rounded-pill px-4 py-2 fs-6 {{ auth()->user()->role=='admin' ? 'bg-danger' : 'bg-success' }}">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>

                    <p class="mt-3 mb-0">
                        @if(auth()->user()->role=='admin')
                            Kelola kampanye, validasi donasi, dan pantau seluruh aktivitas sistem.
                        @else
                            Pantau seluruh riwayat donasi yang telah masuk ke dalam sistem crowdfunding.
                        @endif
                    </p>
                </div>

                <div class="col-md-4 text-center">
                    <i class="bi bi-bar-chart-fill" style="font-size:90px;opacity:.25;"></i>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role=='admin')
        {{-- STATISTIK --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card stat-card shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">TOTAL KAMPANYE</small>

                            <h1 class="fw-bold mt-2">
                                {{ $totalKampanye }}
                            </h1>
                        </div>

                        <div class="stat-icon bg-primary text-white">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card stat-card shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                TOTAL DANA
                            </small>

                            <h3 class="fw-bold text-success mt-2">
                                Rp {{ number_format($totalDonasi,0,',','.') }}
                            </h3>
                        </div>

                        <div class="stat-icon bg-success text-white">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card stat-card shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                DONASI PENDING
                            </small>

                            <h1 class="fw-bold text-warning mt-2">
                                {{ $pending }}
                            </h1>
                        </div>

                        <div class="stat-icon bg-warning text-dark">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- INFO --}}
        <div class="card border-0 shadow">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    Ringkasan Sistem
                </h5>

                <div class="progress mb-3">
                    <div class="progress-bar bg-success" style="width:100%"></div>
                </div>

                <p class="text-muted mb-0">
                    Dashboard ini digunakan untuk memantau seluruh aktivitas crowdfunding, termasuk pengelolaan kampanye, validasi donasi, dan total dana yang telah terkumpul.
                </p>
            </div>
        </div>
    @else
        {{-- USER --}}
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0">
                <h4 class="fw-bold">
                    Riwayat Donasi
                </h4>

                <small class="text-muted">
                    Menampilkan seluruh riwayat donasi yang telah masuk ke dalam sistem crowdfunding.
                </small>
            </div>

            <div class="card-body">
                @forelse($riwayatDonasi as $d)
                    <div class="card donation-card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="fw-bold">
                                        {{ $d->kampanye->judul }}
                                    </h5>

                                    <h4 class="text-success fw-bold">
                                        Rp {{ number_format($d->nominal,0,',','.') }}
                                    </h4>
                                </div>

                                <div>
                                    @if($d->isDiterima())
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                            Pending
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box mb-2">
                                        <strong>Donatur</strong><br>

                                        {{ $d->isAnonim() ? 'Anonim' : $d->user->name }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box mb-2">
                                        <strong>Tanggal</strong><br>

                                        {{ $d->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                            </div>

                            <div class="info-box mt-3">
                                <strong>Pesan / Doa</strong>

                                <p class="mb-0 mt-2">
                                    {{ $d->pesanDoa() }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-heart-fill text-danger" style="font-size:70px;"></i>

                        <h4 class="mt-3">
                            Belum Ada Donasi
                        </h4>

                        <p class="text-muted">
                            Yuk mulai berdonasi dan bantu lebih banyak orang.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

@endsection