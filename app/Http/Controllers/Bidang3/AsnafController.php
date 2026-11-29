<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\PenerimaanPengumpulan;
use App\Models\ArsipDataMaster;
use App\Models\ActivityLog;

class AsnafController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        $asnafList = [
            'Fakir',
            'Miskin',
            'Amil',
            'Mualaf',
            'Riqab',
            'Gharimin',
            'Fisabilillah',
            'Ibnu Sabil',
        ];

        // Base queries (termasuk seluruh data RLHB)
        $distQuery = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $dayaQuery = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);

        if ($bulan) {
            $dayaQuery->whereMonth('tanggal_penyerahan', $bulan);
        }

        // Ambil data distribusi & pendayagunaan
        $distData = (clone $distQuery)->get();
        $dayaData = (clone $dayaQuery)->get();

        $rekapAsnaf = [];
        $totalSemuaAnggaran = 0;
        $totalSemuaPenerima = 0;

        foreach ($asnafList as $asnaf) {
            $asnafKey = match ($asnaf) {
                'Mualaf' => 'muallaf',
                'Ibnu Sabil' => 'ibnu_sabil',
                default => strtolower($asnaf),
            };
            $distItems = $distData->filter(fn($item) => strcasecmp($item->asnaf, $asnafKey) === 0);
            $dayaItems = $dayaData->filter(fn($item) => strcasecmp($item->asnaf, $asnafKey) === 0);

            $anggaranDist = $distItems->sum('total_anggaran');
            $anggaranDaya = $dayaItems->sum('nominal_bantuan');
            $totalAnggaran = $anggaranDist + $anggaranDaya;

            $penerimaDist = $distItems->sum('jumlah_kk_jiwa');
            $penerimaDaya = $dayaItems->sum('jumlah_penerima');
            $totalPenerima = $penerimaDist + $penerimaDaya;

            $jumlahKegiatan = $distItems->count() + $dayaItems->count();

            $rekapAsnaf[$asnaf] = [
                'nama' => $asnaf,
                'total_anggaran' => $totalAnggaran,
                'anggaran_dist' => $anggaranDist,
                'anggaran_daya' => $anggaranDaya,
                'total_penerima' => $totalPenerima,
                'jumlah_kegiatan' => $jumlahKegiatan,
                'persentase' => 0, // dihitung setelah grand total
            ];

            $totalSemuaAnggaran += $totalAnggaran;
            $totalSemuaPenerima += $totalPenerima;
        }

        // Hitung persentase share masing-masing Asnaf
        foreach ($asnafList as $asnaf) {
            if ($totalSemuaAnggaran > 0) {
                $rekapAsnaf[$asnaf]['persentase'] = round(($rekapAsnaf[$asnaf]['total_anggaran'] / $totalSemuaAnggaran) * 100, 2);
            }
        }

        // Data Infak Terikat & Infak Bebas (Penerimaan B1 + Penyaluran B2)
        $masukInfakQuery = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        if ($bulan) {
            $masukInfakQuery->whereMonth('tanggal_penerimaan', $bulan);
        }
        $infakTotals = $masukInfakQuery->toBase()
            ->selectRaw('COALESCE(SUM(jumlah_infak_terikat), 0) as terikat, COALESCE(SUM(jumlah_infak), 0) as bebas')
            ->first();
        $penerimaanInfakTerikat = (float) ($infakTotals->terikat ?? 0);
        $penerimaanInfakBebas = (float) ($infakTotals->bebas ?? 0);

        $isTerikat = function ($item, bool $isDist = true): bool {
            $text = strtolower(($item->sumber_dana ?? '') . ' ' . ($isDist ? ($item->keterangan ?? '') : ($item->catatan ?? '')) . ' ' . ($isDist ? ($item->nama_kegiatan ?? '') : ($item->nama_program ?? '')));
            return str_contains($text, 'terikat');
        };
        $isInfakBebas = function ($item, bool $isDist = true) use ($isTerikat): bool {
            if ($isTerikat($item, $isDist)) {
                return false;
            }
            $text = strtolower(($item->sumber_dana ?? '') . ' ' . ($isDist ? ($item->keterangan ?? '') : ($item->catatan ?? '')) . ' ' . ($isDist ? ($item->nama_kegiatan ?? '') : ($item->nama_program ?? '')));
            return str_contains($text, 'infak') || str_contains($text, 'infaq') || str_contains($text, 'sedekah');
        };

        $distTerikat = $distData->filter(fn($i) => $isTerikat($i, true));
        $dayaTerikat = $dayaData->filter(fn($i) => $isTerikat($i, false));
        $distBebas = $distData->filter(fn($i) => $isInfakBebas($i, true));
        $dayaBebas = $dayaData->filter(fn($i) => $isInfakBebas($i, false));

        $totalSalurTerikat = (float) ($distTerikat->sum('total_anggaran') + $dayaTerikat->sum('nominal_bantuan'));
        $totalSalurBebas = (float) ($distBebas->sum('total_anggaran') + $dayaBebas->sum('nominal_bantuan'));
        $totalSemuaInfakSalur = $totalSalurTerikat + $totalSalurBebas;

        $rekapInfak = [
            'Infak Terikat' => [
                'nama' => 'Infak Terikat',
                'keterangan' => 'Dana infak dengan amanah khusus (bencana, Palestina, wakaf, dll)',
                'penerimaan' => $penerimaanInfakTerikat,
                'anggaran_dist' => (float) $distTerikat->sum('total_anggaran'),
                'anggaran_daya' => (float) $dayaTerikat->sum('nominal_bantuan'),
                'total_anggaran' => $totalSalurTerikat,
                'saldo' => $penerimaanInfakTerikat - $totalSalurTerikat,
                'total_penerima' => (int) ($distTerikat->sum('jumlah_kk_jiwa') + $dayaTerikat->sum('jumlah_penerima')),
                'jumlah_kegiatan' => $distTerikat->count() + $dayaTerikat->count(),
                'persentase' => $totalSemuaInfakSalur > 0 ? round(($totalSalurTerikat / $totalSemuaInfakSalur) * 100, 2) : 0,
            ],
            'Infak Bebas' => [
                'nama' => 'Infak Bebas',
                'keterangan' => 'Dana infak / sedekah umum (tidak terikat peruntukan khusus)',
                'penerimaan' => $penerimaanInfakBebas,
                'anggaran_dist' => (float) $distBebas->sum('total_anggaran'),
                'anggaran_daya' => (float) $dayaBebas->sum('nominal_bantuan'),
                'total_anggaran' => $totalSalurBebas,
                'saldo' => $penerimaanInfakBebas - $totalSalurBebas,
                'total_penerima' => (int) ($distBebas->sum('jumlah_kk_jiwa') + $dayaBebas->sum('jumlah_penerima')),
                'jumlah_kegiatan' => $distBebas->count() + $dayaBebas->count(),
                'persentase' => $totalSemuaInfakSalur > 0 ? round(($totalSalurBebas / $totalSemuaInfakSalur) * 100, 2) : 0,
            ],
        ];

        // Detail riwayat untuk tab atau filter asnaf/infak spesifik
        $selectedAsnaf = $request->get('asnaf');
        $detailKegiatan = collect();
        if ($selectedAsnaf) {
            if ($selectedAsnaf === 'Infak Terikat') {
                $distFilter = $distTerikat->map(function($i) {
                    $i->tipe_arsip = 'Pendistribusian';
                    $i->penerima_count = $i->jumlah_kk_jiwa;
                    return $i;
                });
                $dayaFilter = $dayaTerikat->map(function($i) {
                    $i->tipe_arsip = 'Pendayagunaan';
                    $i->penerima_count = $i->jumlah_penerima;
                    $i->tanggal_penyaluran = $i->tanggal_penyerahan;
                    $i->total_anggaran = $i->nominal_bantuan;
                    $i->nama_kegiatan = $i->nama_program;
                    return $i;
                });
                $detailKegiatan = $distFilter->concat($dayaFilter)->sortByDesc('tanggal_penyaluran');
            } elseif ($selectedAsnaf === 'Infak Bebas') {
                $distFilter = $distBebas->map(function($i) {
                    $i->tipe_arsip = 'Pendistribusian';
                    $i->penerima_count = $i->jumlah_kk_jiwa;
                    return $i;
                });
                $dayaFilter = $dayaBebas->map(function($i) {
                    $i->tipe_arsip = 'Pendayagunaan';
                    $i->penerima_count = $i->jumlah_penerima;
                    $i->tanggal_penyaluran = $i->tanggal_penyerahan;
                    $i->total_anggaran = $i->nominal_bantuan;
                    $i->nama_kegiatan = $i->nama_program;
                    return $i;
                });
                $detailKegiatan = $distFilter->concat($dayaFilter)->sortByDesc('tanggal_penyaluran');
            } else {
                $asnafKey = match (strtolower($selectedAsnaf)) {
                    'mualaf' => 'muallaf',
                    'ibnu sabil' => 'ibnu_sabil',
                    default => strtolower($selectedAsnaf),
                };
                $distFilter = $distData->filter(fn ($i) => strcasecmp((string) $i->asnaf, $asnafKey) === 0)->map(function ($i) {
                    $i->tipe_arsip = 'Pendistribusian';
                    $i->penerima_count = $i->jumlah_kk_jiwa;
                    return $i;
                });
                $dayaFilter = $dayaData->filter(fn ($i) => strcasecmp((string) $i->asnaf, $asnafKey) === 0)->map(function ($i) {
                    $i->tipe_arsip = 'Pendayagunaan';
                    $i->penerima_count = $i->jumlah_penerima;
                    $i->tanggal_penyaluran = $i->tanggal_penyerahan;
                    $i->total_anggaran = $i->nominal_bantuan;
                    $i->nama_kegiatan = $i->nama_program;
                    return $i;
                });
                $detailKegiatan = $distFilter->concat($dayaFilter)->sortByDesc('tanggal_penyaluran');
            }
        }

        $flexiTables = ArsipDataMaster::where('scope', 'bidang3_asnaf')->latest()->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat rekapitulasi Penyaluran GIS Tahun {$tahun}");

        return view('bidang3.asnaf.index', compact(
            'tahun',
            'bulan',
            'asnafList',
            'rekapAsnaf',
            'rekapInfak',
            'totalSalurTerikat',
            'totalSalurBebas',
            'totalSemuaAnggaran',
            'totalSemuaPenerima',
            'selectedAsnaf',
            'detailKegiatan',
            'flexiTables'
        ));
    }
}
