<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Aset</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        /* ==================== KOP ==================== */

        .kop-container {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            float: left;
            width: 75px;
            height: auto;
            margin-right: 18px;
        }

        .kop-text {
            text-align: center;
            padding-top: 8px;
            line-height: 1.4;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 12px;
        }

        .clear {
            clear: both;
        }

        /* ==================== JUDUL ==================== */

        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 18px;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* ==================== TABEL ==================== */

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            page-break-inside: auto;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th {
            background: #eaeaea;
            text-align: center;
            font-weight: bold;
        }

        th,
        td {
            padding: 5px;
            vertical-align: middle;
        }

        td {
            text-align: center;
        }

        td:nth-child(3),
        td:nth-child(5),
        td:nth-child(6) {
            text-align: left;
        }

        /* ==================== TTD ==================== */

        .footer-ttd {
            width: 100%;
            margin-top: 25px;
        }

        .ttd-kanan {
            width: 300px;
            float: right;
            text-align: center;
        }

        .ttd-kanan p {
            margin: 0;
            line-height: 1.6;
        }

        .clear {
            clear: both;
        }
    </style>

</head>

<body>

    <!-- ==================== KOP ==================== -->

    <div class="kop-container">

        <img src="{{ public_path('images/kalsel.png') }}" class="kop-logo">

        <div class="kop-text">

            <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>

            <h2>KOTA BANJARBARU</h2>

            <p>Jl. Pangeran Suriansyah No. 5 Kecamatan Banjarbaru Utara</p>

            <p>Kota Banjarbaru, Kalimantan Selatan 70714</p>

        </div>

        <div class="clear"></div>

    </div>

    <!-- ==================== JUDUL ==================== -->

    <div class="title">
        LAPORAN PEMINJAMAN ASET
    </div>

    <!-- ==================== PERIODE ==================== -->

    <div class="periode">

        <strong>Periode :</strong>

        @if($tanggal_awal && $tanggal_akhir)

            {{ \Carbon\Carbon::parse($tanggal_awal)->translatedFormat('d F Y') }}
            s/d
            {{ \Carbon\Carbon::parse($tanggal_akhir)->translatedFormat('d F Y') }}

        @else

            Semua Data

        @endif

    </div>

    <!-- ==================== TABEL ==================== -->

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>No Peminjaman</th>
                <th>Jenis Aset</th>
                <th>Kode Aset</th>
                <th>Nama Aset</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->no_peminjaman }}</td>

                    <td>{{ ucfirst(str_replace('_', ' ', $item->jenis_aset)) }}</td>

                    <td>{{ $item->kode_aset ?? '-' }}</td>

                    <td>{{ $item->nama_aset ?? '-' }}</td>

                    <td>{{ $item->user->username ?? '-' }}</td>

                    <td>
                        {{ $item->tanggal_pinjam
                            ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $item->tanggal_kembali
                            ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>{{ $item->status }}</td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" style="text-align:center;">
                        Data belum tersedia
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <!-- ==================== TTD ==================== -->

    <div class="footer-ttd">

        <div class="ttd-kanan">

            <p>
                Banjarbaru,
                {{ now()->translatedFormat('d F Y') }}
            </p>

            <p style="margin-top:10px;">
                Kepala Dinas Komunikasi dan Informatika
            </p>

            <br><br><br><br>

            <strong>Muhammad Agus Adrian</strong><br>
            NIP. 123456789

        </div>

        <div class="clear"></div>

    </div>

</body>

</html>