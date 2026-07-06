@extends('layouts.app')
@section('title', 'Tambah Kampanye')

@section('content')

    <style>
        .form-card {
            border:none;
            border-radius:22px;
            overflow:hidden;
        }

        .form-header {
            background:linear-gradient(135deg,#2563eb,#4f46e5);
            color:white;
        }

        .form-control,
        .input-group-text {
            border-radius:12px;
            min-height:48px;
        }

        textarea.form-control {
            min-height:140px;
            resize:none;
        }

        .form-control:focus {
            border-color:#4f46e5;
            box-shadow:0 0 0 .2rem rgba(79,70,229,.15);
        }

        .preview-box {
            width:100%;
            height:260px;
            border:2px dashed #d1d5db;
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            background:#f8fafc;
            cursor:pointer;
        }

        .preview-box img {
            width:100%;
            height:100%;
            object-fit:cover;
            display:none;
        }

        .preview-text {
            color:#6b7280;
            text-align:center;
        }

        .btn-custom {
            border-radius:12px;
            padding:10px 28px;
        }

        .section-title {
            font-weight:700;
            color:#374151;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg form-card">
                <div class="form-header p-4">
                    <h3 class="fw-bold mb-2">
                        <i class="bi bi-megaphone-fill"></i>
                        Tambah Kampanye Baru
                    </h3>

                    <p class="mb-0 text-white-50">
                        Lengkapi informasi kampanye yang akan dipublikasikan kepada para donatur.
                    </p>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <h6 class="fw-bold">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Terjadi Kesalahan
                            </h6>

                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('kampanye.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-card-heading"></i>
                                Judul Kampanye
                            </label>

                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Bantuan Renovasi Rumah Ibadah" value="{{ old('judul') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph"></i>

                                Deskripsi Kampanye
                            </label>

                            <textarea name="deskripsi" class="form-control" placeholder="Jelaskan tujuan kampanye secara lengkap..." required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-cash-stack"></i>
                                        Target Dana
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text">
                                            Rp
                                        </span>

                                        <input type="number" name="target_dana" class="form-control" placeholder="10000000" value="{{ old('target_dana') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-calendar-event"></i>
                                        Tanggal Berakhir
                                    </label>

                                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-image"></i>
                                Foto Kampanye
                            </label>

                            <input type="file" name="foto" class="form-control" accept="image/*" id="foto" required>

                            <small class="text-muted">
                                Format yang didukung: JPG, JPEG, PNG.
                            </small>
                        </div>

                        <div class="mb-4">
                            <div class="preview-box">
                                <img id="preview">
                                
                                <div class="preview-text" id="placeholder">
                                    <i class="bi bi-cloud-arrow-up fs-1"></i>

                                    <h5 class="mt-3">
                                        Preview Gambar
                                    </h5>

                                    <p class="mb-0">
                                        Pilih gambar untuk melihat preview.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('kampanye.index') }}" class="btn btn-outline-secondary btn-custom">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="bi bi-check-circle-fill"></i>
                                Simpan Kampanye
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const foto=document.getElementById('foto');
        const preview=document.getElementById('preview');
        const placeholder=document.getElementById('placeholder');

        foto.addEventListener('change',function(e){
            const file=e.target.files[0];

            if(file){
                preview.src=URL.createObjectURL(file);
                preview.style.display='block';
                placeholder.style.display='none';
            }
        });
    </script>

@endsection