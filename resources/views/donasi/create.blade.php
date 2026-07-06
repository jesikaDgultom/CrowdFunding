@extends('layouts.app')
@section('title','Donasi Kampanye')

@section('content')

    <style>
        .donation-card {
            border:none;
            border-radius:22px;
            overflow:hidden;
        }

        .donation-header {
            background:linear-gradient(135deg,#16a34a,#22c55e);
            color:white;
        }

        .form-control, .input-group-text {
            border-radius:12px;
            min-height:48px;
        }

        textarea.form-control {
            resize:none;
            min-height:120px;
        }

        .form-control:focus {
            border-color:#16a34a;
            box-shadow:0 0 0 .2rem rgba(34,197,94,.15);
        }

        .info-box {
            background:#f8fafc;
            border:1px solid #e5e7eb;
            border-radius:18px;
            padding:20px;
        }

        .preview-box {
            margin-top:15px;
            height:260px;
            border:2px dashed #d1d5db;
            border-radius:18px;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            background:#f9fafb;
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

        .form-check {
            background:#f8fafc;
            padding:15px 20px 15px 45px;
            border-radius:12px;
            border:1px solid #e5e7eb;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg donation-card">
                <div class="donation-header p-4">
                    <h3 class="fw-bold mb-2">
                        <i class="bi bi-heart-fill"></i>
                        Donasi Kampanye
                    </h3>

                    <p class="mb-0 text-white-50">
                        Terima kasih telah ikut berbagi dan membantu sesama.
                    </p>
                </div>

                <div class="card-body p-4">
                    <div class="info-box mb-4">
                        <h5 class="fw-bold">
                            {{ $kampanye->judul }}
                        </h5>

                        <p class="text-muted mb-0">
                            Silakan isi formulir berikut untuk menyelesaikan proses donasi.
                        </p>
                    </div>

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

                    <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="kampanye_id" value="{{ $kampanye->id }}">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-cash-stack"></i>
                                Nominal Donasi
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number" name="nominal" class="form-control" placeholder="100000" value="{{ old('nominal') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-chat-heart"></i>
                                Pesan / Doa
                            </label>

                            <textarea name="pesan_doa" class="form-control" placeholder="Tuliskan doa atau pesan terbaikmu (opsional)">{{ old('pesan_doa') }}</textarea>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="anonim" value="1" id="anonim" {{ old('anonim') ? 'checked' : '' }}>
                            <label class="form-check-label" for="anonim">
                                Sembunyikan nama saya sebagai donatur (Anonim)
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-image-fill"></i>
                                Upload Bukti Transfer
                            </label>

                            <input type="file" name="bukti_transfer" id="bukti" class="form-control" accept="image/*" required>

                            <small class="text-muted">
                                Format: JPG, JPEG, PNG.
                            </small>

                            <div class="preview-box">
                                <img id="preview">

                                <div class="preview-text" id="placeholder">
                                    <i class="bi bi-cloud-arrow-up fs-1"></i>

                                    <h5 class="mt-3">
                                        Preview Bukti Transfer
                                    </h5>
                                    
                                    <p>
                                        Pilih gambar untuk melihat preview.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('kampanye.show',$kampanye->id) }}" class="btn btn-outline-secondary btn-custom">

                            <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-success btn-custom">
                                <i class="bi bi-heart-fill"></i>
                                Kirim Donasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const bukti=document.getElementById('bukti');
        const preview=document.getElementById('preview');
        const placeholder=document.getElementById('placeholder');

        bukti.addEventListener('change',function(e){
            const file=e.target.files[0];

            if(file){
                preview.src=URL.createObjectURL(file);
                preview.style.display='block';
                placeholder.style.display='none';
            }
        });
    </script>

@endsection