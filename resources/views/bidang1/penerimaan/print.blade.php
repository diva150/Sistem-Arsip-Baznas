<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penerimaan ZIS Bulanan - BAZNAS Kota Gorontalo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #000;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h3 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
        }
        .header h4 {
            margin: 3px 0;
            font-size: 12pt;
        }
        .header p {
            margin: 0;
            font-size: 9pt;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th {
            background-color: #f0f0f0;
            padding: 8px 6px;
            font-size: 10pt;
            text-align: center;
        }
        td {
            padding: 6px;
            font-size: 9.5pt;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer-sig {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            width: 45%;
            text-align: center;
            float: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #164D3A; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Cetak Dokumen
        </button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #6c757d; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h3>BADAN AMIL ZAKAT NASIONAL (BAZNAS)</h3>
        <h4>KOTA GORONTALO</h4>
        <p>Jl. Nani Wartabone, Kota Gorontalo &bull; Email: baznas.kotagorontalo@baznas.go.id</p>
    </div>

    <div style="text-align: center; margin-bottom: 15px;">
        <h4 style="margin: 0; text-decoration: underline;">REKAPITULASI ARSIP PENERIMAAN ZIS BULANAN</h4>
        <p style="margin: 3px 0 0; font-size: 10pt;">
            Periode: {{ $bulan ? \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') . ' ' . $tahun : 'Tahun ' . $tahun }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 80px;">Tanggal</th>
                <th style="width: 110px;">No. Bukti</th>
                <th>Keterangan / Uraian</th>
                <th style="width: 95px;">Zakat Maal</th>
                <th style="width: 90px;">Infak/Sedekah</th>
                <th style="width: 90px;">Infak Terikat</th>
                <th style="width: 105px;">Total (Rp)</th>
                <th style="width: 50px;">Muzaki</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penerimaans as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $row->tanggal_penerimaan->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $row->nomor_bukti }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td class="text-right">{{ number_format($row->jumlah_zakat, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->jumlah_infak, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->jumlah_infak_terikat, 0, ',', '.') }}</td>
                    <td class="text-right" style="font-weight: bold;">{{ number_format($row->total_penerimaan, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $row->jumlah_muzaki }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-3">Tidak ada data penerimaan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f7f7f7;">
                <td colspan="4" class="text-center">TOTAL REKAPITULASI</td>
                <td class="text-right">{{ number_format($totalZakat, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalInfak, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalInfakTerikat, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                <td class="text-center">{{ number_format($totalMuzaki, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table style="border: none; margin-top: 40px;">
        <tr style="border: none;">
            <td style="border: none; width: 50%; text-align: center;">
                Mengetahui,<br>
                <strong>Wakil Ketua I (Pengumpulan)</strong><br><br><br><br><br>
                <u>( ............................................ )</u><br>
                NIP.
            </td>
            <td style="border: none; width: 50%; text-align: center;">
                Kota Gorontalo, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                <strong>Pelaksana Pengumpulan</strong><br><br><br><br><br>
                <u>( ............................................ )</u><br>
                NIP.
            </td>
        </tr>
    </table>
</body>
</html>
