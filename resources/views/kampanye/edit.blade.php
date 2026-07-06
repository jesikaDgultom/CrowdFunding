@extends('layouts.app')
@section('title','Edit Kampanye')

@section('content')

    <style>
        .form-card {
            border:none;
            border-radius:22px;
            overflow:hidden;
        }

        .form-header {
            background:linear-gradient(135deg,#f59e0b,#f97316);
            color:white;
        }

        .form-control, .input-group-text {
            border-radius:12px;
            min-height:48px;
        }

        textarea.form-control {
            min-height:140px;
            resize:none;
        }

        .form-control:focus {
            border-color:#f59e0b;
            box-shadow:0 0 0 .2rem rgba(245,158,11,.15);
        }

        .image-box {
            border:2px dashed #d1d5db;
            border-radius:18px;
            overflow:hidden;
            background:#f8fafc;
            text-align:center;
            padding:15px;
        }

        .image-box img {
            width:100%;
            max-height:260px;
            object-fit:cover;
            border-radius:14px;
        }

        .preview-box {
            width:100%;
            height:260px;
            border:2px dashed #d1d5db;
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#f8fafc;
            overflow:hidden;
        }

        .preview-box img {
            width:100%;
            height:100%;
            object-fit:cover;
            display:none;
        }

        .preview-text {
            text-align:center;
            color:#6b7280;
        }

        .btn-custom {
            border-radius:12px;
            padding:10px 28px;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg form-card">
                <div class="form-header p-4">
                    <h3 class="fw-bold mb-2">
                        <i class="bi bi-pencil-square"></i>

                        Edit Kampanye
                    </h3>

                    <p class="mb-0 text-white-50">
                        Perbarui informasi kampanye yang telah dipublikasikan.
                    </p>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger shadow-sm border-0">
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

                    <form action="{{ route('kampanye.update',$kampanye->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-card-heading"></i>

                                Judul Kampanye
                            </label>

                            <input type="text" name="judul" class="form-control" value="{{ old('judul',$kampanye->judul) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph"></i>

                                Deskripsi Kampanye
                            </label>

                            <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi',$kampanye->deskripsi) }}</textarea>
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

                                        <input type="number" name="target_dana" class="form-control" value="{{ old('target_dana',$kampanye->target_dana) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-calendar-event"></i>

                                        Tanggal Berakhir
                                    </label>

                                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai',$kampanye->tanggal_selesai) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-image-fill"></i>

                                    Foto Saat Ini
                                </label>

                                <div class="image-box">
                                    @if($kampanye->foto)
                                        <img src="{{ asset('uploads/'.$kampanye->foto) }}">
                                    @else
                                        <div class="py-5">
                                            <i class="bi bi-image fs-1 text-secondary"></i>

                                            <p class="text-muted mt-3">
                                                Belum ada foto
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-upload"></i>

                                    Preview Foto Baru
                                </label>

                                <div class="preview-box">
                                    <img id="preview">

                                    <div class="preview-text" id="placeholder">
                                        <i class="bi bi-cloud-upload fs-1"></i>

                                        <h5 class="mt-3">
                                            Belum ada gambar
                                        </h5>

                                        <p>
                                            Pilih foto baru untuk melihat preview.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-camera"></i>
                                Ganti Foto (Opsional)
                            </label>

                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti foto.
                            </small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('kampanye.index') }}" class="btn btn-outline-secondary btn-custom">
                                <i class="bi bi-arrow-left"></i>

                                Kembali
                            </a>

                            <button type="submit" class="btn btn-warning text-white btn-custom">
                                <i class="bi bi-check-circle-fill"></i>

                                Update Kampanye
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