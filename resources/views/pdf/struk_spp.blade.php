<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Struk Pembayaran SPP</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
            margin: 0;
            padding: 0;
        }

        .page {
            padding: 18px 22px;
        }

        /* Header sekolah */
        .header {
            border-bottom: 2px solid #111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-left {
            width: 65%;
            vertical-align: top;
        }

        .header-right {
            width: 35%;
            vertical-align: top;
            text-align: right;
        }

        .school-name {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .school-meta {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
            line-height: 1.4;
        }

        .doc-title {
            font-size: 13px;
            font-weight: 700;
        }

        .doc-meta {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
            line-height: 1.4;
        }

        /* Box */
        .box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            margin: 0 0 8px 0;
        }

        .hr {
            border-top: 1px solid #e5e5e5;
            margin: 10px 0;
        }

        /* Two columns */
        .cols {
            width: 100%;
            border-collapse: collapse;
        }

        .cols td {
            vertical-align: top;
            padding: 0;
        }

        .col {
            width: 50%;
        }

        .col-inner {
            padding-right: 10px;
        }

        .col-inner.right {
            padding-right: 0;
            padding-left: 10px;
        }

        /* Key-value table */
        .kv {
            width: 100%;
            border-collapse: collapse;
        }

        .kv td {
            padding: 3px 0;
            vertical-align: top;
        }

        .kv .label {
            width: 34%;
            color: #666;
        }

        .kv .sep {
            width: 2%;
            color: #666;
        }

        .kv .value {
            width: 64%;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border: 1px solid #ddd;
            border-radius: 999px;
            font-size: 10px;
            color: #333;
        }

        /* Payment table */
        .pay {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .pay th,
        .pay td {
            padding: 8px 8px;
            border: 1px solid #e5e5e5;
        }

        .pay th {
            background: #f7f7f7;
            text-align: left;
            font-weight: 700;
            font-size: 10px;
        }

        .pay td {
            font-size: 11px;
        }

        .right {
            text-align: right;
        }

        .total-row td {
            font-weight: 700;
            font-size: 12px;
        }

        /* Notes */
        .note {
            margin-top: 10px;
            font-size: 10px;
            color: #555;
            line-height: 1.4;
        }

        .note strong {
            color: #111;
        }

        /* Sign */
        .sign-wrap {
            margin-top: 14px;
            width: 100%;
            border-collapse: collapse;
        }

        .sign-wrap td {
            vertical-align: top;
        }

        .sign-box {
            width: 50%;
            text-align: center;
        }

        .sign-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 6px;
        }

        .sign-space {
            height: 54px;
        }

        .sign-name {
            font-weight: 700;
        }

        /* Footer line */
        .footer {
            margin-top: 12px;
            border-top: 1px solid #e5e5e5;
            padding-top: 8px;
            font-size: 9.5px;
            color: #666;
            text-align: center;
        }
    </style>
</head>

<body>
    @php
        $tagihan = $p->tagihan ?? null;
        $siswa = $tagihan?->siswa ?? null;
        $kelas = $siswa?->kelas ?? null;

        $tglBayar = $p->tanggal_bayar ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d-m-Y') : '-';

        $bulan = $tagihan?->bulan ? str_pad((int) $tagihan->bulan, 2, '0', STR_PAD_LEFT) : '--';
        $tahun = $tagihan?->tahun ?? '----';

        $nominal = (int) ($p->jumlah_bayar ?? 0);
        $metode = strtoupper((string) ($p->metode ?? '-'));
        $catatan = $p->catatan ?? null;

        $staffNama = $p->staff->nama ?? ($p->staff->name ?? 'Petugas');

        // Fallback nama kelas
        $namaKelas = $kelas->nama_kelas ?? ($kelas->nama ?? '-');
    @endphp

    <div class="page">

        <!-- HEADER -->
        <div class="header">
            <table class="header-table">
                <tr>
                    <td class="header-left">
                        <div class="school-name">SMKN 2 KOTA MOJOKERTO</div>
                        <div class="school-meta">
                            JL. PULOREJO, Pulorejo, Kec. Prajurit Kulon, Kota Mojokerto, Jawa Timur.<br>
                            Telp: (0000) 000000 • Email:smkn2mjk@sch.id
                        </div>
                    </td>
                    <td class="header-right">
                        <div class="doc-title">STRUK PEMBAYARAN SPP</div>
                        <div class="doc-meta">
                            No: <strong>SPP-{{ $p->id }}</strong><br>
                            Tanggal: <strong>{{ $tglBayar }}</strong>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- CONTENT -->
        <div class="box">
            <table class="cols">
                <tr>
                    <td class="col">
                        <div class="col-inner">
                            <div class="section-title">Data Siswa</div>
                            <table class="kv">
                                <tr>
                                    <td class="label">NIS</td>
                                    <td class="sep">:</td>
                                    <td class="value">{{ $siswa->nis ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Nama</td>
                                    <td class="sep">:</td>
                                    <td class="value">{{ $siswa->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kelas</td>
                                    <td class="sep">:</td>
                                    <td class="value">{{ $namaKelas }}</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                    <td class="col">
                        <div class="col-inner right">
                            <div class="section-title">Informasi Pembayaran</div>
                            <table class="kv">
                                <tr>
                                    <td class="label">Periode SPP</td>
                                    <td class="sep">:</td>
                                    <td class="value"><strong>{{ $bulan }}/{{ $tahun }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="label">Metode</td>
                                    <td class="sep">:</td>
                                    <td class="value"><span class="badge">{{ $metode }}</span></td>
                                </tr>
                                <tr>
                                    <td class="label">Petugas</td>
                                    <td class="sep">:</td>
                                    <td class="value">{{ $staffNama }}</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="hr"></div>

            <!-- DETAIL TABLE -->
            <table class="pay">
                <thead>
                    <tr>
                        <th style="width:55%;">Keterangan</th>
                        <th style="width:20%;" class="right">Nominal</th>
                        <th style="width:25%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pembayaran SPP Periode {{ $bulan }}/{{ $tahun }}</td>
                        <td class="right">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                        <td>{{ $catatan ? $catatan : 'Pembayaran' }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="right" colspan="1">TOTAL</td>
                        <td class="right" colspan="2">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($catatan)
                <div class="note" style="margin-top:10px;">
                    <strong>Catatan:</strong> {{ $catatan }}
                </div>
            @endif

            <div class="note">
                <strong>Penting:</strong> Struk ini diterbitkan oleh sistem eSchool dan merupakan bukti pembayaran yang
                sah.
                Simpan struk ini untuk keperluan administrasi.
            </div>

            <!-- SIGN -->
            <table class="sign-wrap">
                <tr>
                    <td class="sign-box">
                        <div class="sign-label">Penerima (Orang Tua/Wali)</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">(_____________________)</div>
                    </td>
                    <td class="sign-box">
                        <div class="sign-label">Petugas</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $staffNama }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Dicetak pada {{ now()->format('d-m-Y H:i') }} • eSchool
        </div>

    </div>
</body>

</html>
