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
    private function parsePeriod(Request $request): array
    {
        $request->validate([
            'tahun' => 'nullable|integer|between:1,9999',
            'bulan' => 'nullable|integer|between:1,12',
        ]);

        return [
            $request->filled('tahun') ? $request->integer('tahun') : (int) date('Y'),
            $request->filled('bulan') ? $request->integer('bulan') : null,
        ];
    }

    private function summarize(int $tahun, ?int $bulan, bool $includePrograms = false): array
    {
        $qTerima = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qTerima->whereMonth('tanggal_penerimaan', $bulan);
            $qFitrah->whereMonth('tanggal', $bulan);
        }

        $terimaTotals = (clone $qTerima)->toBase()
            ->selectRaw('COALESCE(SUM(jumlah_zakat), 0) as zakat, COALESCE(SUM(jumlah_infak), 0) as infak, COALESCE(SUM(jumlah_infak_terikat), 0) as terikat')
            ->first();
        $totZakatMaal = (float) ($terimaTotals->zakat ?? 0);
        $totInfak = (float) ($terimaTotals->infak ?? 0);
        $totInfakTerikat = (float) ($terimaTotals->terikat ?? 0);
        $totFitrah = (float) (clone $qFitrah)->sum('nominal_uang');
        $totPenerimaan = $totZakatMaal + $totInfak + $totInfakTerikat + $totFitrah;

        $qDist = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDaya->whereMonth('tanggal_penyerahan', $bulan);
        }

        $totDistribusi = (float) (clone $qDist)->sum('total_anggaran');
        $totDayaguna = (float) (clone $qDaya)->sum('nominal_bantuan');
        $totPenyaluran = $totDistribusi + $totDayaguna;

        $qAmil = TransaksiAmil::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qAmil->whereMonth('tanggal', $bulan);
        }
        $amilTotals = TransaksiAmil::sumDebitKredit($qAmil);
        $totAmilMasuk = $amilTotals['debit'];
        $totAmilKeluar = $amilTotals['kredit'];

        $summary = [
            'tahun'           => $tahun,
            'bulan'           => $bulan,
            'totZakatMaal'    => $totZakatMaal,
            'totInfak'        => $totInfak,
            'totInfakTerikat' => $totInfakTerikat,
            'totFitrah'       => $totFitrah,
            'totPenerimaan'   => $totPenerimaan,
            'totDistribusi'   => $totDistribusi,
            'totDayaguna'     => $totDayaguna,
            'totPenyaluran'   => $totPenyaluran,
            'totAmilMasuk'    => $totAmilMasuk,
            'totAmilKeluar'   => $totAmilKeluar,
            'surplusDefisit'  => $totPenerimaan - $totPenyaluran,
        ];

        if ($includePrograms) {
            $distByProgram = (clone $qDist)->toBase()
                ->selectRaw('program_rkat, COALESCE(SUM(total_anggaran), 0) as total')
                ->groupBy('program_rkat')
                ->pluck('total', 'program_rkat');
            $dayaByProgram = (clone $qDaya)->toBase()
                ->selectRaw('program_rkat, COALESCE(SUM(nominal_bantuan), 0) as total')
                ->groupBy('program_rkat')
                ->pluck('total', 'program_rkat');

            $programTotals = [];
            foreach (['kemanusiaan', 'kesehatan', 'pendidikan', 'ekonomi', 'dakwah_advokasi'] as $program) {
                $programTotals[$program] = (float) ($distByProgram[$program] ?? 0) + (float) ($dayaByProgram[$program] ?? 0);
            }
            $summary['progPeduli'] = $programTotals['kemanusiaan'];
            $summary['progSehat'] = $programTotals['kesehatan'];
            $summary['progCerdas'] = $programTotals['pendidikan'];
            $summary['progMakmur'] = $programTotals['ekonomi'];
            $summary['progTaqwa'] = $programTotals['dakwah_advokasi'];
            $summary['totPenyaluran'] = array_sum($programTotals);
            $summary['surplusDefisit'] = $totPenerimaan - $summary['totPenyaluran'];
        }

        return $summary;
    }

    public function index(Request $request)
    {
        [$tahun, $bulan] = $this->parsePeriod($request);
        $data = $this->summarize($tahun, $bulan);

        $data['arsipLaporans'] = LaporanKeuanganArsip::with('generator')
            ->where('periode_tahun', $tahun)
            ->latest()
            ->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat ikhtisar laporan keuangan komprehensif Tahun {$tahun}");

        return view('bidang3.laporan.index', $data);
    }

    public function cetak(Request $request)
    {
        [$tahun, $bulan] = $this->parsePeriod($request);
        $data = $this->summarize($tahun, $bulan, true);

        ActivityLog::record('print', 'bidang_3', null, "Mencetak laporan keuangan resmi Tahun {$tahun}");

        return view('bidang3.laporan.cetak', $data);
    }

    public function exportWord(Request $request)
    {
        [$tahun, $bulan] = $this->parsePeriod($request);
        $s = $this->summarize($tahun, $bulan);

        $periodeStr = ($bulan ? \Carbon\Carbon::create()->month((int)$bulan)->isoFormat('MMMM') . ' ' : 'Setahun Penuh ') . $tahun;

        $fields = [
            ['label' => 'Nama Dokumen', 'value' => 'Laporan Rekapitulasi Arus Kas ZIS Komprehensif'],
            ['label' => 'Periode Laporan', 'value' => $periodeStr],
            ['label' => 'Standar Akuntansi', 'value' => 'PSAK 109 (Akuntansi Zakat dan Infak/Sedekah)'],
            ['label' => 'A.1. Penerimaan Zakat Maal & Penghasilan', 'value' => 'Rp ' . number_format($s['totZakatMaal'], 0, ',', '.')],
            ['label' => 'A.2. Penerimaan Infak & Sedekah Umum', 'value' => 'Rp ' . number_format($s['totInfak'], 0, ',', '.')],
            ['label' => 'A.3. Penerimaan Infak Terikat (Khusus)', 'value' => 'Rp ' . number_format($s['totInfakTerikat'], 0, ',', '.')],
            ['label' => 'A.4. Penerimaan Zakat Fitrah (Uang Tunai)', 'value' => 'Rp ' . number_format($s['totFitrah'], 0, ',', '.')],
            ['label' => 'TOTAL PENERIMAAN PENGUMPULAN (A)', 'value' => 'Rp ' . number_format($s['totPenerimaan'], 0, ',', '.')],
            ['label' => 'B.1. Realisasi Pendistribusian (Bidang 2)', 'value' => 'Rp ' . number_format($s['totDistribusi'], 0, ',', '.')],
            ['label' => 'B.2. Realisasi Pendayagunaan (Bidang 2)', 'value' => 'Rp ' . number_format($s['totDayaguna'], 0, ',', '.')],
            ['label' => 'TOTAL PENYALURAN PROGRAM ZIS (B)', 'value' => 'Rp ' . number_format($s['totPenyaluran'], 0, ',', '.')],
            ['label' => 'C. Beban Operasional & Hak Amil (B3)', 'value' => 'Rp ' . number_format($s['totAmilKeluar'], 0, ',', '.')],
            ['label' => 'SURPLUS / (DEFISIT) BERSIH KAS', 'value' => 'Rp ' . number_format($s['surplusDefisit'], 0, ',', '.')],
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
