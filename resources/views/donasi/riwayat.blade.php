@extends('layouts.app')
@section('title', 'Riwayat Donasi')

@section('content')

    <div class="card border-0 shadow-lg">
        <div class="card-header border-0 text-white py-4" style="background: linear-gradient(135deg,#4f46e5,#7c3aed);">
            <h3 class="fw-bold mb-1">Riwayat Donasi</h3>

            <p class="mb-0 opacity-75">
                Daftar seluruh donasi yang pernah Anda lakukan.
            </p>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kampanye</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($donasis as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->kampanye->judul }}</strong>
                                </td>

                                <td>
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($item->nominal,0,',','.') }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($item->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    Anda belum pernah melakukan donasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection