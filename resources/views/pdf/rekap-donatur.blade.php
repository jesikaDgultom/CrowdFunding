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
            color:#fff;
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
            width:40%;
            margin-top:20px;
            float:right;
        }

        .summary td {
            border:1px solid #ddd;
            padding:8px;
        }

        .summary .label {
            background:#eeeeee;
            font-weight:bold;
        }

        .summary .value {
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
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN RIWAYAT DONASI</h2>
        <p>Sistem Crowdfunding</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="25%"><strong>Nama Kampanye</strong></td>
                <td>: {{ $kampanye->judul }}</td>
            </tr>

            <tr>
                <td><strong>Nama Donatur</strong></td>
                <td>: {{ auth()->user()->name }}</td>
            </tr>

            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>: {{ date('d F Y') }}</td>
            </tr>

            <tr>
                <td><strong>Jumlah Donasi</strong></td>
                <td>: {{ $donasis->count() }} Donasi</td>
            </tr>
        </table>
    </div>

    <h3>Detail Riwayat Donasi</h3>

    <table>
        <thead>
            <tr>
                <th width="7%">No</th>
                <th width="20%">Nama Donatur</th>
                <th width="18%">Tanggal Donasi</th>
                <th width="35%">Pesan / Doa</th>
                <th width="20%">Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($donasis as $item)
                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->user->name }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ $item->preferensi['pesan_doa'] ?? '-' }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">
                        Belum ada riwayat donasi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td class="label">
                    Total Donasi
                </td>

                <td class="value">
                    Rp {{ number_format($totalDana,0,',','.') }}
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