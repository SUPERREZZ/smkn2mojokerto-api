<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
        }

        .title {
            font-size: 13px;
            font-weight: 700;
        }

        .muted {
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 5px;
        }

        thead {
            display: table-header-group;
        }

        /* biar header tabel ngulang tiap halaman */
        .right {
            text-align: right;
        }

        .nowrap {
            white-space: nowrap;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="title">Laporan Pembayaran SPP per Kelas</div>
    <div class="muted">
        Periode: {{ $periode[0] }} s/d {{ $periode[1] }} |
        Dicetak: {{ $generatedAt->format('d-m-Y H:i') }}
    </div>

    <table style="margin-top:8px;">
        <thead>
            <tr>
                <th class="nowrap">NIS</th>
                <th>Nama</th>
                <th class="nowrap">Kelas</th>
                @foreach ($months as $m)
                    <th class="nowrap">{{ $m }}</th>
                @endforeach
                <th class="nowrap">Total Bayar</th>
                <th class="nowrap">Total Tunggak</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $r)
                <tr>
                    <td class="nowrap">{{ $r['nis'] }}</td>
                    <td>{{ $r['nama'] }}</td>
                    <td class="nowrap">{{ $r['kelas'] }}</td>
                    @foreach ($r['per_bulan'] as $b)
                        <td class="nowrap">{{ $b['status'] }}</td>
                    @endforeach
                    <td class="right nowrap">Rp {{ number_format($r['total_bayar'], 0, ',', '.') }}</td>
                    <td class="right nowrap">Rp {{ number_format($r['total_tunggak'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
