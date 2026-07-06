@extends('layouts.app')
@section('title','Detail Kampanye')

@section('content')

    <style>
        .hero-image {
            position:relative;
            overflow:hidden;
            border-radius:24px 24px 0 0;
        }

        .hero-image img {
            height:430px;
            width:100%;
            object-fit:cover;
        }

        .hero-image::after {
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(to top,rgba(0,0,0,.75),rgba(0,0,0,.15));
        }

        .hero-content {
            position:absolute;
            left:40px;
            bottom:35px;
            z-index:2;
            color:white;
        }

        .hero-content h2 {
            font-weight:700;
        }

        .info-card {
            border:none;
            border-radius:18px;
            overflow:hidden;
            transition:.3s;
        }

        .info-card:hover {
            transform:translateY(-5px);
            box-shadow:0 18px 35px rgba(0,0,0,.12);
        }

        .progress {
            height:18px;
            border-radius:50px;
            overflow:hidden;
        }

        .progress-bar {
            font-weight:600;
        }

        .stat-icon {
            font-size:28px;
            opacity:.8;
        }

        .action-btn {
            border-radius:12px;
            padding:10px 22px;
        }

        .summary-box {
            background:#f8fafc;
            border-radius:18px;
            padding:22px;
            border:1px solid #e5e7eb;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                @if($kampanye->foto)
                    <div class="hero-image">
                        <img src="{{ asset('uploads/'.$kampanye->foto) }}">

                        <div class="hero-content">
                            <span class="badge bg-success mb-2 px-3 py-2">
                                Kampanye Aktif
                            </span>

                            <h2>{{ $kampanye->judul }}</h2>

                            <p class="mb-0 text-white-50">
                                Mari bersama membantu sesama melalui donasi.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:420px;">
                        <div class="text-center">   
                            <i class="bi bi-image fs-1 text-secondary"></i>

                            <p class="text-muted mt-3">
                                Tidak ada gambar
                            </p>
                        </div>
                    </div>
                @endif

                <div class="card-body p-4">
                    <p class="text-muted fs-6">
                        {{ $kampanye->deskripsi }}
                    </p>

                    <div class="row g-3 mt-2 mb-4">
                        <div class="col-md-4">
                            <div class="card info-card text-white" style="background:linear-gradient(135deg,#4f46e5,#6366f1);">
                                <div class="card-body">
                                    <div class="stat-icon mb-3">
                                        <i class="bi bi-wallet2"></i>
                                    </div>

                                    <small>Target Dana</small>

                                    <h4 class="fw-bold mt-2">
                                        Rp {{ number_format($kampanye->target_dana,0,',','.') }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card info-card text-white" style="background:linear-gradient(135deg,#16a34a,#22c55e);">
                                <div class="card-body">
                                    <div class="stat-icon mb-3">    
                                        <i class="bi bi-cash-stack"></i>
                                    </div>

                                    <small>Dana Terkumpul</small>

                                    <h4 class="fw-bold mt-2">
                                        Rp {{ number_format($totalDana,0,',','.') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card info-card" style="background:linear-gradient(135deg,#facc15,#f59e0b);">
                                <div class="card-body">
                                    <div class="stat-icon mb-3">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>

                                    <small>Tanggal Berakhir</small>

                                    <h5 class="fw-bold mt-2">
                                        {{ \Carbon\Carbon::parse($kampanye->tanggal_selesai)->format('d M Y') }}
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">
                                Progress Donasi
                            </span>

                            <span class="fw-bold text-success">
                                {{ round($persen,2) }}%
                            </span>
                        </div>

                        <div class="progress shadow-sm">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width:{{ min($persen,100) }}%;">
                                {{ round($persen,2) }}%
                            </div>
                        </div>
                    </div>

                    <div class="summary-box mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">
                                    Target Dana
                                </h6>

                                <h4 class="fw-bold">
                                    Rp {{ number_format($kampanye->target_dana,0,',','.') }}
                                </h4>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-muted">
                                    Sisa Dana Dibutuhkan
                                </h6>

                                <h4 class="fw-bold text-danger">
                                    Rp {{ number_format(max($kampanye->target_dana-$totalDana,0),0,',','.') }}
                                </h4>
                            </div>
                        </div>

                        <hr>

                        <p class="mb-0">
                            Kampanye ini telah berhasil mengumpulkan

                            <strong class="text-success">
                                Rp {{ number_format($totalDana,0,',','.') }}
                            </strong>

                            dari target

                            <strong>
                                Rp {{ number_format($kampanye->target_dana,0,',','.') }}
                            </strong>.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        @if(auth()->user()->role=='donatur')

                            <a href="{{ route('donasi.create',$kampanye->id) }}" class="btn btn-success action-btn">
                                <i class="bi bi-heart-fill"></i>
                                Donasi Sekarang
                            </a>

                        @endif

                        @if(auth()->user()->role=='admin')
                            <a href="{{ route('kampanye.pdf.admin',$kampanye->id) }}" class="btn btn-danger action-btn">
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                Export PDF
                            </a>
                        @else
                            <a href="{{ route('kampanye.pdf.donatur',$kampanye->id) }}" class="btn btn-danger action-btn">
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                Export PDF
                            </a>
                        @endif

                        <a href="{{ route('kampanye.index') }}" class="btn btn-outline-secondary action-btn">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection