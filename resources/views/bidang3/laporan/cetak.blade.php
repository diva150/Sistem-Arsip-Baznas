<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan BAZNAS Kota Gorontalo - Tahun {{ $tahun }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background: #fff;
            font-size: 11pt;
        }
        .header-title {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table-custom th, .table-custom td {
            border: 1px solid #000 !important;
            padding: 6px 10px;
        }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10mm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container my-3">
        <!-- Floating Print Button for Non-Print -->
        <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-light p-3 border rounded">
            <div>
                <strong>Cetak Laporan Keuangan Resmi</strong>
                <div class="small text-muted">Gunakan opsi print browser untuk mencetak langsung atau simpan sebagai PDF.</div>
            </div>
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                Cetak Dokumen
            </button>
        </div>

        <!-- Kop Surat BAZNAS Kota Gorontalo -->
        <div class="header-title">
            <h4 class="mb-0 fw-bold" style="letter-spacing: 1px;">BADAN AMIL ZAKAT NASIONAL (BAZNAS)</h4>
            <h3 class="mb-0 fw-bold">KOTA GORONTALO</h3>
            <div class="small mt-1">Alamat: Jl. Jamaludin Malik No. 12, Kota Gorontalo &bull; Telp/Fax: (0435) 821xxx</div>
            <div class="small fst-italic">Website: kotagorontalo.baznas.go.id &bull; Email: baznas.kotagorontalo@baznas.go.id</div>
        </div>

        <!-- Judul Laporan -->
        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1 text-uppercase text-decoration-underline">LAPORAN REKAPITULASI KEUANGAN ZIS KOMPREHENSIF</h5>
            <div class="fw-semibold">
                Periode: {{ $bulan ? \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') . ' ' : 'Tahun Anggaran ' }}{{ $tahun }}
            </div>
        </div>

        <!-- Tabel Rekapitulasi -->
        <table class="table table-custom w-100 mb-4">
            <thead>
                <tr class="table-light text-center fw-bold">
                    <th style="width: 8%;">No</th>
                    <th style="width: 62%;">Uraian Pos Penerimaan & Penyaluran</th>
                    <th style="width: 30%;">Jumlah (Rupiah)</th>
                </tr>
            </thead>
            <tbody>
                <!-- BAGIAN 1: PENERIMAAN -->
                <tr class="fw-bold bg-light">
                    <td class="text-center">I</td>
                    <td colspan="2">PENERIMAAN PENGUMPULAN ZIS (BIDANG 1)</td>
                </tr>
                <tr>
                    <td class="text-center">1.1</td>
                    <td>Penerimaan Zakat Maal & Penghasilan ASN / Umum</td>
                    <td class="text-end">Rp {{ number_format($totZakatMaal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">1.2</td>
                    <td>Penerimaan Infak & Sedekah Terikat/Tidak Terikat</td>
                    <td class="text-end">Rp {{ number_format($totInfak, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">1.3</td>
                    <td>Penerimaan Infak Terikat (Amanah Khusus Bencana / Palestina)</td>
                    <td class="text-end">Rp {{ number_format($totInfakTerikat, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">1.4</td>
                    <td>Penerimaan Zakat Fitrah (Uang Tunai)</td>
                    <td class="text-end">Rp {{ number_format($totFitrah, 0, ',', '.') }}</td>
                </tr>
                <tr class="fw-bold table-light">
                    <td colspan="2" class="text-center">SUBTOTAL PENERIMAAN (A)</td>
                    <td class="text-end">Rp {{ number_format($totPenerimaan, 0, ',', '.') }}</td>
                </tr>

                <!-- BAGIAN 2: PENYALURAN 5 PROGRAM -->
                <tr class="fw-bold bg-light">
                    <td class="text-center">II</td>
                    <td colspan="2">PENYALURAN 5 PROGRAM BAZNAS (BIDANG 2)</td>
                </tr>
                <tr>
                    <td class="text-center">2.1</td>
                    <td>Gorontalo Peduli (Kemanusiaan, Logistik & Tanggap Bencana)</td>
                    <td class="text-end">Rp {{ number_format($progPeduli, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">2.2</td>
                    <td>Gorontalo Sehat (Kesehatan Darurat & Pencegahan Stunting)</td>
                    <td class="text-end">Rp {{ number_format($progSehat, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">2.3</td>
                    <td>Gorontalo Cerdas (Bantuan Pendidikan & Beasiswa Dhuafa)</td>
                    <td class="text-end">Rp {{ number_format($progCerdas, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">2.4</td>
                    <td>Gorontalo Makmur (Ekonomi Produktif UMKM, Z-Mart, Z-Chicken)</td>
                    <td class="text-end">Rp {{ number_format($progMakmur, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-center">2.5</td>
                    <td>Gorontalo Taqwa (Dakwah & Advokasi Keagamaan)</td>
                    <td class="text-end">Rp {{ number_format($progTaqwa, 0, ',', '.') }}</td>
                </tr>
                <tr class="fw-bold table-light">
                    <td colspan="2" class="text-center">SUBTOTAL PENYALURAN PROGRAM (B)</td>
                    <td class="text-end">Rp {{ number_format($totPenyaluran, 0, ',', '.') }}</td>
                </tr>

                <!-- BAGIAN 3: HAK AMIL -->
                <tr class="fw-bold bg-light">
                    <td class="text-center">III</td>
                    <td colspan="2">PENGELUARAN OPERASIONAL & HAK AMIL (BIDANG 3)</td>
                </tr>
                <tr>
                    <td class="text-center">3.1</td>
                    <td>Beban Operasional Pengelolaan & Hak Amil</td>
                    <td class="text-end">Rp {{ number_format($totAmilKeluar, 0, ',', '.') }}</td>
                </tr>
                <tr class="fw-bold table-light">
                    <td colspan="2" class="text-center">SUBTOTAL AMIL (C)</td>
                    <td class="text-end">Rp {{ number_format($totAmilKeluar, 0, ',', '.') }}</td>
                </tr>

                <!-- SURPLUS / DEFISIT -->
                <tr class="fw-bold fs-6">
                    <td colspan="2" class="text-center">SURPLUS / (DEFISIT) DANA ZIS (A - B)</td>
                    <td class="text-end">Rp {{ number_format($surplusDefisit, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Lembar Tanda Tangan Resmi -->
        <div class="row mt-5">
            <div class="col-4 text-center">
                <div>Mengetahui,</div>
                <div class="fw-bold">Ketua BAZNAS Kota Gorontalo</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold text-decoration-underline">( KH. ... )</div>
                <div class="small">NIP/ID: ....................</div>
            </div>
            <div class="col-4 text-center">
                <div>Menyetujui,</div>
                <div class="fw-bold">Wakil Ketua III (Keuangan)</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold text-decoration-underline">( .............................. )</div>
                <div class="small">NIP/ID: ....................</div>
            </div>
            <div class="col-4 text-center">
                <div>Kota Gorontalo, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
                <div class="fw-bold">Pelaksana Keuangan</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold text-decoration-underline">( {{ Auth::user()->name }} )</div>
                <div class="small">NIP/ID: {{ Auth::user()->nip ?? 'Amil BAZNAS' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
