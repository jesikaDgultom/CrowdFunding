@extends('layouts.app')
@section('title', 'Kampanye')

@section('content')

    <style>
        .page-header {
            background:linear-gradient(135deg,#2563eb,#4f46e5);
            color:#fff;
            border-radius:22px;
            overflow:hidden;
        }

        .page-header h2 {
            font-weight:700;
        }

        .kampanye-card {
            border:none;
            border-radius:18px;
            overflow:hidden;
            transition:.35s;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .kampanye-card:hover {
            transform:translateY(-8px);
            box-shadow:0 20px 40px rgba(0,0,0,.15);
        }

        .kampanye-card img {
            height:240px;
            object-fit:cover;
            transition:.4s;
        }

        .kampanye-card:hover img {
            transform:scale(1.05);
        }

        .image-wrapper {
            overflow:hidden;
            position:relative;
        }

        .image-wrapper::after {
            content:"";
            position:absolute;
            inset:0;
            background:linear-gradient(to top,rgba(0,0,0,.45),transparent);
        }

        .badge-status {
            position:absolute;
            top:15px;
            right:15px;
            z-index:2;
            background:#198754;
            color:white;
            padding:8px 14px;
            border-radius:30px;
            font-size:12px;
            font-weight:600;
        }

        .progress {
            height:9px;
            border-radius:30px;
        }

        .btn-action {
            border-radius:12px;
        }

        .empty-card {
            border:none;
            border-radius:20px;
        }

        .empty-icon {
            font-size:70px;
            color:#d1d5db;
        }

        .card-title {
            font-weight:700;
            min-height:55px;
        }

        .card-text {
            color:#6c757d;
            min-height:72px;
        }
    </style>

    {{-- HEADER --}}
    <div class="page-header p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-2">
                    <i class="bi bi-megaphone-fill"></i>
                    Daftar Kampanye
                </h2>

                <p class="mb-0 text-white-50">
                    Kelola dan pantau seluruh kampanye penggalangan dana.
                </p>
            </div>

            @if(auth()->user()->role=='admin')
                <a href="{{ route('kampanye.create') }}" class="btn btn-light fw-semibold px-4 py-2">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Kampanye
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        @forelse($kampanyes as $item)
            <div class="col-lg-4 col-md-6">
                <div class="card kampanye-card h-100">
                    <div class="image-wrapper">
                        @if($item->foto)
                            <img src="{{ asset('uploads/'.$item->foto) }}" class="card-img-top">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:240px;">
                                <div class="text-center">
                                    <i class="bi bi-image fs-1 text-secondary"></i>

                                    <p class="text-muted mt-2">
                                        Tidak ada gambar
                                    </p>
                                </div>
                            </div>
                        @endif

                        <span class="badge-status">
                            Aktif
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            {{ $item->judul }}
                        </h5>

                        <p class="card-text">
                            {{ Str::limit($item->deskripsi,120) }}
                        </p>

                        @if(method_exists($item,'persentase_dana'))
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">
                                        Progress Dana
                                    </small>

                                    <small class="fw-bold text-primary">
                                        {{ $item->persentase_dana }}%
                                    </small>
                                </div>

                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width:{{ $item->persentase_dana }}%"></div>
                                </div>
                            </div>  
                        @endif

                        <div class="mt-auto">
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('kampanye.show',$item->id) }}" class="btn btn-success btn-sm btn-action">
                                    <i class="bi bi-eye-fill"></i>
                                    Detail
                                </a>

                                @if(auth()->user()->role=='admin')
                                    <a href="{{ route('kampanye.edit',$item->id) }}" class="btn btn-warning btn-sm btn-action">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('kampanye.destroy',$item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin ingin menghapus kampanye ini?')">
                                            <i class="bi bi-trash-fill"></i>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card empty-card shadow">
                    <div class="card-body text-center py-5">
                        <div class="empty-icon">
                            <i class="bi bi-folder-x"></i>
                        </div>

                        <h3 class="mt-3 fw-bold">
                            Belum Ada Kampanye
                        </h3>

                        <p class="text-muted mb-4">
                            Kampanye yang dibuat akan muncul di sini.
                        </p>

                        @if(auth()->user()->role=='admin')
                            <a href="{{ route('kampanye.create') }}" class="btn btn-primary px-4">
                                <i class="bi bi-plus-circle"></i>
                                Buat Kampanye Pertama
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforelse
    </div>

@endsection