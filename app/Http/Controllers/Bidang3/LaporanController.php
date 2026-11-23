<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\TransaksiAmil;
use App\Models\LaporanKeuanganArsip;
use App\Models\ActivityLog;
use App\Support\Docx\DocxGenerator;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|between:1,9999',
            'bulan' => 'nullable|integer|between:1,12',
        ]);
        $tahun = $request->filled('tahun') ? $request->integer('tahun') : (int) date('Y');
        $bulan = $request->filled('bulan') ? $request->integer('bulan') : null;

        // 1. Data Penerimaan (B1)
        $qTerima = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qTerima->whereMonth('tanggal_penerimaan', $bulan);
            $qFitrah->whereMonth('tanggal', $bulan);
        }

        $totZakatMaal = (float) (clone $qTerima)->sum('jumlah_zakat');
        $totInfak = (float) (clone $qTerima)->sum('jumlah_infak');
        $totInfakTerikat = (float) (clone $qTerima)->sum('jumlah_infak_terikat');
        $totFitrah = (float) (clone $qFitrah)->sum('nominal_uang');
        $totPenerimaan = $totZakatMaal + $totInfak + $totInfakTerikat + $totFitrah;

        // 2. Data Penyaluran (B2, termasuk seluruh data RLHB)
        $qDist = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDaya->whereMonth('tanggal_penyerahan', $bulan);
        }

        $totDistribusi = (float) (clone $qDist)->sum('total_anggaran');
        $totDayaguna = (float) (clone $qDaya)->sum('nominal_bantuan');
        $totPenyaluran = $totDistribusi + $totDayaguna;

        // 3. Hak Amil & Operasional
        $qAmil = TransaksiAmil::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qAmil->whereMonth('tanggal', $bulan);
        }
        $totAmilMasuk = (float) (clone $qAmil)->where('jenis_transaksi', 'debit')->sum('nominal');
        $totAmilKeluar = (float) (clone $qAmil)->where('jenis_transaksi', 'kredit')->sum('nominal');

        // Saldo
        $surplusDefisit = $totPenerimaan - $totPenyaluran;

        // Arsip riwayat laporan tersimpan
        $arsipLaporans = LaporanKeuanganArsip::with('generator')
            ->where('periode_tahun', $tahun)
            ->latest()
            ->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat ikhtisar laporan keuangan komprehensif Tahun {$tahun}");

        return view('bidang3.laporan.index', compact(
            'tahun',
            'bulan',
            'totZakatMaal',
            'totInfak',
            'totInfakTerikat',
            'totFitrah',
            'totPenerimaan',
            'totDistribusi',
            'totDayaguna',
            'totPenyaluran',
            'totAmilMasuk',
            'totAmilKeluar',
            'surplusDefisit',
            'arsipLaporans'
        ));
    }

    public function cetak(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|between:1,9999',
            'bulan' => 'nullable|integer|between:1,12',
        ]);
        $tahun = $request->filled('tahun') ? $request->integer('tahun') : (int) date('Y');
        $bulan = $request->filled('bulan') ? $request->integer('bulan') : null;

        // Query penerimaan
        $qTerima = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qTerima->whereMonth('tanggal_penerimaan', $bulan);
            $qFitrah->whereMonth('tanggal', $bulan);
        }

        $totZakatMaal = (float) (clone $qTerima)->sum('jumlah_zakat');
        $totInfak = (float) (clone $qTerima)->sum('jumlah_infak');
        $totInfakTerikat = (float) (clone $qTerima)->sum('jumlah_infak_terikat');
        $totFitrah = (float) (clone $qFitrah)->sum('nominal_uang');
        $totPenerimaan = $totZakatMaal + $totInfak + $totInfakTerikat + $totFitrah;

        // Query penyaluran per program (termasuk seluruh data RLHB)
        $qDist = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDaya->whereMonth('tanggal_penyerahan', $bulan);
        }

        $programTotals = [];
        foreach (['kemanusiaan', 'kesehatan', 'pendidikan', 'ekonomi', 'dakwah_advokasi'] as $program) {
            $programTotals[$program] = (float) (clone $qDist)->where('program_rkat', $program)->sum('total_anggaran')
                + (float) (clone $qDaya)->where('program_rkat', $program)->sum('nominal_bantuan');
        }
        $progPeduli = $programTotals['kemanusiaan'];
        $progSehat = $programTotals['kesehatan'];
        $progCerdas = $programTotals['pendidikan'];
        $progMakmur = $programTotals['ekonomi'];
        $progTaqwa = $programTotals['dakwah_advokasi'];
        $totPenyaluran = $progPeduli + $progSehat + $progCerdas + $progMakmur + $progTaqwa;

        // Amil
        $qAmil = TransaksiAmil::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qAmil->whereMonth('tanggal', $bulan);
        }
        $totAmilKeluar = (float) (clone $qAmil)->where('jenis_transaksi', 'kredit')->sum('nominal');

        $surplusDefisit = $totPenerimaan - $totPenyaluran;

        ActivityLog::record('print', 'bidang_3', null, "Mencetak laporan keuangan resmi Tahun {$tahun}");

        return view('bidang3.laporan.cetak', compact(
            'tahun',
            'bulan',
            'totZakatMaal',
            'totInfak',
            'totInfakTerikat',
            'totFitrah',
            'totPenerimaan',
            'progPeduli',
            'progSehat',
            'progCerdas',
            'progMakmur',
            'progTaqwa',
            'totPenyaluran',
            'totAmilKeluar',
            'surplusDefisit'
        ));
    }

    public function exportWord(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|between:1,9999',
            'bulan' => 'nullable|integer|between:1,12',
        ]);
        $tahun = $request->filled('tahun') ? $request->integer('tahun') : (int) date('Y');
        $bulan = $request->filled('bulan') ? $request->integer('bulan') : null;

        // 1. Data Penerimaan (B1)
        $qTerima = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qTerima->whereMonth('tanggal_penerimaan', $bulan);
            $qFitrah->whereMonth('tanggal', $bulan);
        }

        $totZakatMaal = (float) (clone $qTerima)->sum('jumlah_zakat');
        $totInfak = (float) (clone $qTerima)->sum('jumlah_infak');
        $totInfakTerikat = (float) (clone $qTerima)->sum('jumlah_infak_terikat');
        $totFitrah = (float) (clone $qFitrah)->sum('nominal_uang');
        $totPenerimaan = $totZakatMaal + $totInfak + $totInfakTerikat + $totFitrah;

        // 2. Data Penyaluran (B2, termasuk seluruh data RLHB)
        $qDist = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDaya->whereMonth('tanggal_penyerahan', $bulan);
        }

        $totDistribusi = (float) (clone $qDist)->sum('total_anggaran');
        $totDayaguna = (float) (clone $qDaya)->sum('nominal_bantuan');
        $totPenyaluran = $totDistribusi + $totDayaguna;

        // 3. Hak Amil & Operasional
        $qAmil = TransaksiAmil::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qAmil->whereMonth('tanggal', $bulan);
        }
        $totAmilKeluar = (float) (clone $qAmil)->where('jenis_transaksi', 'kredit')->sum('nominal');

        $surplusDefisit = $totPenerimaan - $totPenyaluran;

        $periodeStr = ($bulan ? \Carbon\Carbon::create()->month((int)$bulan)->isoFormat('MMMM') . ' ' : 'Setahun Penuh ') . $tahun;

        $fields = [
            ['label' => 'Nama Dokumen', 'value' => 'Laporan Rekapitulasi Arus Kas ZIS Komprehensif'],
            ['label' => 'Periode Laporan', 'value' => $periodeStr],
            ['label' => 'Standar Akuntansi', 'value' => 'PSAK 109 (Akuntansi Zakat dan Infak/Sedekah)'],
            ['label' => 'A.1. Penerimaan Zakat Maal & Penghasilan', 'value' => 'Rp ' . number_format($totZakatMaal, 0, ',', '.')],
            ['label' => 'A.2. Penerimaan Infak & Sedekah Umum', 'value' => 'Rp ' . number_format($totInfak, 0, ',', '.')],
            ['label' => 'A.3. Penerimaan Infak Terikat (Khusus)', 'value' => 'Rp ' . number_format($totInfakTerikat, 0, ',', '.')],
            ['label' => 'A.4. Penerimaan Zakat Fitrah (Uang Tunai)', 'value' => 'Rp ' . number_format($totFitrah, 0, ',', '.')],
            ['label' => 'TOTAL PENERIMAAN PENGUMPULAN (A)', 'value' => 'Rp ' . number_format($totPenerimaan, 0, ',', '.')],
            ['label' => 'B.1. Realisasi Pendistribusian (Bidang 2)', 'value' => 'Rp ' . number_format($totDistribusi, 0, ',', '.')],
            ['label' => 'B.2. Realisasi Pendayagunaan (Bidang 2)', 'value' => 'Rp ' . number_format($totDayaguna, 0, ',', '.')],
            ['label' => 'TOTAL PENYALURAN PROGRAM ZIS (B)', 'value' => 'Rp ' . number_format($totPenyaluran, 0, ',', '.')],
            ['label' => 'C. Beban Operasional & Hak Amil (B3)', 'value' => 'Rp ' . number_format($totAmilKeluar, 0, ',', '.')],
            ['label' => 'SURPLUS / (DEFISIT) BERSIH KAS', 'value' => 'Rp ' . number_format($surplusDefisit, 0, ',', '.')],
        ];

        $docData = [
            'title'      => 'LAPORAN REKAPITULASI ARUS KAS ZIS BAZNAS KOTA GORONTALO',
            'fields'     => $fields,
            'creator'    => $request->user()->name ?? 'Pelaksana Pelaporan Keuangan',
            'created_at' => now()->isoFormat('D MMMM Y, HH:mm'),
        ];

        $generator = new DocxGenerator();
        $tempDocx = $generator->create($docData);

        ActivityLog::record('export', 'bidang_3', null, "Ekspor Word laporan arus kas ZIS Tahun {$tahun}");

        $downloadFilename = 'Laporan_Arus_Kas_ZIS_' . $tahun . ($bulan ? '_' . str_pad($bulan, 2, '0', STR_PAD_LEFT) : '') . '_' . date('Ymd_His') . '.docx';

        return response()->download($tempDocx, $downloadFilename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
