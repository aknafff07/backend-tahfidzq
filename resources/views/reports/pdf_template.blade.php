<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hafalan TahfidzQ</title>
    <style>
        /* CSS Manual untuk PDF (Karena Dompdf tidak support Tailwind penuh) */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
        }

        /* Kop Surat */
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #D4B996; /* Warna Gold Aplikasi */
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1F1F1F;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        /* Info Kelas */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }

        /* Tabel Data Utama */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        /* Styling Header Tabel (Tema Gold) */
        .data-table th {
            background-color: #D4B996; /* Gold */
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }

        /* Zebra Striping (Baris Belang-belang Cream) */
        .data-table tr:nth-child(even) {
            background-color: #F3EFE9; /* Cream lembut */
        }

        /* Status Badge Text */
        .status-lulus { color: green; font-weight: bold; }
        .status-koreksi { color: orange; font-weight: bold; }
        .status-pending { color: gray; font-style: italic; }

        /* Tanda Tangan */
        .footer {
            margin-top: 50px;
            width: 100%;
            text-align: right;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 70px;
            border-bottom: 1px solid #333;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>TahfidzQ Report</h1>
        <p>Laporan Perkembangan Hafalan Al-Qur'an Santri</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Halaqoh</td>
            <td>: <strong>{{ $halaqoh->name }}</strong></td>
        </tr>
        <tr>
            <td class="label">Ustadz Pembimbing</td>
            <td>: {{ $halaqoh->ustadz->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Periode Laporan</td>
            <td>: {{ date('d M Y', strtotime($start_date)) }} s/d {{ date('d M Y', strtotime($end_date)) }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 25%">Nama Santri</th>
                <th style="width: 30%">Hafalan</th>
                <th style="width: 10%">Nilai</th>
                <th style="width: 15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($setorans as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->created_at->format('d/m/Y') }}</td>
                <td style="font-weight: bold;">{{ $s->santri->name }}</td>
                <td>
                    {{ $s->surah->name_latin }} <br>
                    <small style="color: #666;">Ayat {{ $s->ayat_start }}-{{ $s->ayat_end }}</small>
                </td>
                <td style="text-align: center; font-weight: bold;">{{ $s->score ?? '-' }}</td>
                <td>
                    @if($s->status == 'approved')
                        <span class="status-lulus">Mumtaz</span>
                    @elseif($s->status == 'correction_needed')
                        <span class="status-koreksi">Perbaikan</span>
                    @else
                        <span class="status-pending">Menunggu</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px; font-style: italic; color: #888;">
                    Tidak ada data setoran hafalan pada periode tanggal ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Jakarta, {{ date('d F Y') }}</p>
            <p>Mengetahui, Administrator</p>

            <div class="signature-line"></div>
            <p style="font-weight: bold; margin-top: 5px;">Admin TahfidzQ</p>
        </div>
    </div>

</body>
</html>
