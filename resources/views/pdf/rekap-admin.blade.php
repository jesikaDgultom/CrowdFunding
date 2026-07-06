<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <style>
        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#444;
            padding:30px;
        }

        .header {
            background:#2E8B57;
            color:white;
            text-align:center;
            padding:18px;
            margin-bottom:20px;
        }

        .header h2 {
            font-size:22px;
            margin-bottom:5px;
        }

        .header p {
            font-size:13px;
        }

        .info {
            border:1px solid #ddd;
            border-left:6px solid #2E8B57;
            background:#f9f9f9;
            padding:15px;
            margin-bottom:20px;
        }

        .info table {
            width:100%;
            border:none;
        }

        .info td {
            border:none;
            padding:4px;
        }

        h3 {
            margin-bottom:10px;
            color:#2E8B57;
        }

        table {
            width:100%;
            border-collapse:collapse;
        }

        thead {
            background:#2E8B57;
            color:white;
        }

        th {
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        td {
            border:1px solid #ddd;
            padding:8px;
        }

        tbody tr:nth-child(even) {
            background:#f5f5f5;
        }

        .center {
            text-align:center;
        }

        .right {
            text-align:right;
        }

        .summary {
            width:45%;
            margin-top:20px;
            float:right;
        }

        .summary table {
            border-collapse:collapse;
        }

        .summary td {
            border:1px solid #ddd;
            padding:8px;
        }

        .label {
            background:#eeeeee;
            font-weight:bold;
        }

        .value {
            background:#2E8B57;
            color:white;
            font-weight:bold;
            text-align:right;
        }

        .footer {
            clear:both;
            margin-top:60px;
            text-align:center;
            font-size:11px;
            color:#777;
        }

        .success {
            color:green;
            font-weight:bold;
        }

        .pending {
            color:orange;
            font-weight:bold;
        }

        .failed {
            color:red;
            font-weight:bold;
        }
    </style>

</head>

<body>

    <div class="header">
        <h2>LAPORAN REKAP DANA KAMPANYE</h2>
        <p>Sistem Crowdfunding</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="30%"><strong>Nama Kampanye</strong></td>
                <td>: {{ $kampanye->judul }}</td>
            </tr>

            <tr>
                <td><strong>Target Dana</strong></td>
                <td>: Rp {{ number_format($kampanye->target_dana,0,',','.') }}</td>
            </tr>

            <tr>
                <td><strong>Total Dana Terkumpul</strong></td>
                <td>: Rp {{ number_format($totalDana,0,',','.') }}</td>
            </tr>

            <tr>
                <td><strong>Jumlah Donasi</strong></td>
                <td>: {{ $donasis->count() }} Donasi</td>
            </tr>

            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>: {{ date('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <h3>Daftar Donatur</h3>

    <table>
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="28%">Nama Donatur</th>
                <th width="20%">Tanggal Donasi</th>
                <th width="22%">Nominal</th>
                <th width="22%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($donasis as $item)
                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->user->name ?? 'Unknown' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td class="center">
                        @if($item->status == 'diterima')
                            <span class="success">Diterima</span>
                        @elseif($item->status == 'pending')
                            <span class="pending">Pending</span>
                        @else
                            <span class="failed">Gagal</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">
                        Belum ada data donasi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td class="label">
                    Target Dana
                </td>

                <td class="value">
                    Rp {{ number_format($kampanye->target_dana,0,',','.') }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Dana Terkumpul
                </td>

                <td class="value">
                    Rp {{ number_format($totalDana,0,',','.') }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Persentase
                </td>

                <td class="value">
                    {{ number_format(($totalDana / $kampanye->target_dana) * 100, 2) }} %
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <hr>

        <p>
            Dokumen ini dibuat secara otomatis oleh Sistem Crowdfunding.
        </p>

        <p>
            Dicetak pada {{ date('d F Y H:i') }}
        </p>
    </div>

</body>

</html>