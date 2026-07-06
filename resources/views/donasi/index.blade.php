@extends('layouts.app')
@section('title','Data Donasi')

@section('content')

<style>
    .page-card {
        border:none;
        border-radius:22px;
        overflow:hidden;
    }

    .page-header {
        background:linear-gradient(135deg,#2563eb,#4f46e5);
        color:white;
    }

    .table thead th {
        border:none;
        background:#f8fafc;
        font-weight:700;
        color:#374151;
        padding:18px;
    }

    .table tbody td {
        padding:18px;
        vertical-align:middle;
    }

    .table tbody tr {
        transition:.25s;
    }

    .table tbody tr:hover {
        background:#f8fafc;
    }

    .avatar {
        width:45px;
        height:45px;
        border-radius:50%;
        background:linear-gradient(135deg,#4f46e5,#6366f1);
        color:white;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:700;
        font-size:18px;
    }

    .money {
        font-weight:700;
        color:#16a34a;
    }

    .badge {
        padding:8px 14px;
        border-radius:30px;
        font-size:12px;
    }

    .btn-custom {
        border-radius:10px;
    }

    .empty-box {
        padding:60px 20px;
        text-align:center;
        color:#9ca3af;
    }

    .empty-box i {
        font-size:60px;
    }

    </style>

    <div class="card shadow-lg page-card">
        <div class="page-header p-4">
            <h3 class="fw-bold mb-2">
                <i class="bi bi-patch-check-fill"></i>
                Validasi Donasi
            </h3>

            <p class="mb-0 text-white-50">
                Kelola dan validasi seluruh donasi yang telah dikirim oleh para donatur.
            </p>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Donatur</th>
                            <th>Kampanye</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Bukti Transfer</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($donasis as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar">
                                            {{ strtoupper(substr($item->user->name,0,1)) }}
                                        </div>
                                    <div>

                                    <div class="fw-bold">
                                        {{ $item->user->name }}
                                    </div>

                                    <small class="text-muted">
                                        Donatur
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->kampanye->judul }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="money">
                                        <i class="bi bi-cash-stack"></i>

                                        Rp {{ number_format($item->nominal,0,',','.') }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->isPending())
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-hourglass-split"></i>

                                            Pending
                                        </span>
                                    @elseif($item->isDiterima())
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle-fill"></i>

                                            Diterima
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->bukti_transfer)
                                        <a href="{{ asset('bukti/'.$item->bukti_transfer) }}" target="_blank" class="btn btn-info btn-sm btn-custom">
                                            <i class="bi bi-image-fill"></i>

                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">
                                            Tidak Ada
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($item->isPending())
                                        <form action="{{ route('donasi.validasi',$item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <button class="btn btn-success btn-sm btn-custom" onclick="return confirm('Validasi donasi ini?')">
                                                <i class="bi bi-check-circle-fill"></i>

                                                Terima
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-box">
                                        <i class="bi bi-inbox"></i>
                                        <h5 class="mt-3">
                                            Belum Ada Donasi
                                        </h5>

                                        <p>
                                            Data donasi yang masuk akan muncul di halaman ini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection