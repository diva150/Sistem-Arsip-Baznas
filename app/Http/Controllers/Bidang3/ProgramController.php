<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipDataMaster;
use App\Models\RkatTarget;
use App\Models\ActivityLog;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        $rkat = RkatTarget::firstOrNew(['tahun' => $tahun]);

        $programs = [
            'Gorontalo Peduli' => [
                'nama' => 'Gorontalo Peduli',
                'bidang_utama' => 'Kemanusiaan, Bencana & RLHB',
                'target' => (float) $rkat->target_kemanusiaan,
                'rkat_field' => 'target_kemanusiaan',
                'icon' => 'bi-heart-pulse-fill',
                'color' => '#E63946',
            ],
            'Gorontalo Sehat' => [
                'nama' => 'Gorontalo Sehat',
                'bidang_utama' => 'Kesehatan Darurat & Stunting',
                'target' => (float) $rkat->target_kesehatan,
                'rkat_field' => 'target_kesehatan',
                'icon' => 'bi-hospital-fill',
                'color' => '#2A9D8F',
            ],
            'Gorontalo Cerdas' => [
                'nama' => 'Gorontalo Cerdas',
                'bidang_utama' => 'Pendidikan & Beasiswa',
                'target' => (float) $rkat->target_pendidikan,
                'rkat_field' => 'target_pendidikan',
                'icon' => 'bi-mortarboard-fill',
                'color' => '#457B9D',
            ],
            'Gorontalo Makmur' => [
                'nama' => 'Gorontalo Makmur',
                'bidang_utama' => 'Ekonomi Produktif & UMKM',
                'target' => (float) $rkat->target_ekonomi,
                'rkat_field' => 'target_ekonomi',
                'icon' => 'bi-shop',
                'color' => '#E76F51',
            ],
            'Gorontalo Taqwa' => [
                'nama' => 'Gorontalo Taqwa',
                'bidang_utama' => 'Dakwah & Advokasi Keagamaan',
                'target' => (float) $rkat->target_dakwah,
                'rkat_field' => 'target_dakwah',
                'icon' => 'bi-moon-stars-fill',
                'color' => '#1D3557',
            ],
        ];

        // Fetch distribution records for the period (termasuk seluruh data RLHB)
        $distQuery = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $dayaQuery = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);

        if ($bulan) {
            $dayaQuery->whereMonth('tanggal_penyerahan', $bulan);
        }

        $distData = $distQuery->get();
        $dayaData = $dayaQuery->get();

        // Rekapitulasi khusus seluruh data RLHB (Rumah Layak Huni BAZNAS)
        $rlhbItems = $distData->filter(fn ($i) => $i->isRlhb())->sortByDesc(fn ($i) => $i->tanggal_penyaluran ?? $i->tanggal_kegiatan)->values();
        $rlhbTotalAnggaran = (float) $rlhbItems->sum('total_anggaran');
        $rlhbTotalPenerima = (int) $rlhbItems->sum('jumlah_kk_jiwa');

        $rekapProgram = [];
        $grandTotalTarget = 0;
        $grandTotalRealisasi = 0;
        $grandTotalPenerima = 0;

        foreach ($programs as $key => $p) {
            // Filter records belonging to this program
            $distMatch = $distData->filter(function($item) use ($key) {
                return match($key) {
                    'Gorontalo Peduli' => $item->program_rkat === 'kemanusiaan',
                    'Gorontalo Sehat' => $item->program_rkat === 'kesehatan',
                    'Gorontalo Cerdas' => $item->program_rkat === 'pendidikan',
                    'Gorontalo Makmur' => $item->program_rkat === 'ekonomi',
                    'Gorontalo Taqwa' => $item->program_rkat === 'dakwah_advokasi',
                    default => false,
                };
            });

            $dayaMatch = $dayaData->filter(function($item) use ($key) {
                return match($key) {
                    'Gorontalo Peduli' => $item->program_rkat === 'kemanusiaan',
                    'Gorontalo Sehat' => $item->program_rkat === 'kesehatan',
                    'Gorontalo Cerdas' => $item->program_rkat === 'pendidikan',
                    'Gorontalo Makmur' => $item->program_rkat === 'ekonomi',
                    'Gorontalo Taqwa' => $item->program_rkat === 'dakwah_advokasi',
                    default => false,
                };
            });

            $anggaran = (float) ($distMatch->sum('total_anggaran') + $dayaMatch->sum('nominal_bantuan'));
            $penerima = (int) ($distMatch->sum('jumlah_kk_jiwa') + $dayaMatch->sum('jumlah_penerima'));
            $kegiatanCount = $distMatch->count() + $dayaMatch->count();
            $target = $p['target'];
            $persen = $target > 0 ? round(($anggaran / $target) * 100, 2) : 0;

            $rekapProgram[$key] = array_merge($p, [
                'realisasi' => $anggaran,
                'penerima' => $penerima,
                'kegiatan_count' => $kegiatanCount,
                'persentase' => $persen,
            ]);

            $grandTotalTarget += $target;
            $grandTotalRealisasi += $anggaran;
            $grandTotalPenerima += $penerima;
        }

        $grandPersen = $grandTotalTarget > 0 ? round(($grandTotalRealisasi / $grandTotalTarget) * 100, 2) : 0;

        // Detail list for selected program filter
        $selectedProg = $request->get('program');
        $kegiatanList = collect();
        if ($selectedProg && isset($programs[$selectedProg])) {
            $distMatch = $distData->filter(function($item) use ($selectedProg) {
                return match($selectedProg) {
                    'Gorontalo Peduli' => $item->program_rkat === 'kemanusiaan',
                    'Gorontalo Sehat' => $item->program_rkat === 'kesehatan',
                    'Gorontalo Cerdas' => $item->program_rkat === 'pendidikan',
                    'Gorontalo Makmur' => $item->program_rkat === 'ekonomi',
                    'Gorontalo Taqwa' => $item->program_rkat === 'dakwah_advokasi',
                    default => false,
                };
            })->map(function($i) {
                $i->tipe = 'Pendistribusian';
                $i->penerima_count = $i->jumlah_kk_jiwa;
                return $i;
            });

            $dayaMatch = $dayaData->filter(function($item) use ($selectedProg) {
                return match($selectedProg) {
                    'Gorontalo Peduli' => $item->program_rkat === 'kemanusiaan',
                    'Gorontalo Sehat' => $item->program_rkat === 'kesehatan',
                    'Gorontalo Cerdas' => $item->program_rkat === 'pendidikan',
                    'Gorontalo Makmur' => $item->program_rkat === 'ekonomi',
                    'Gorontalo Taqwa' => $item->program_rkat === 'dakwah_advokasi',
                    default => false,
                };
            })->map(function($i) {
                $i->tipe = 'Pendayagunaan';
                $i->penerima_count = $i->jumlah_penerima;
                $i->tanggal_penyaluran = $i->tanggal_penyerahan;
                $i->total_anggaran = $i->nominal_bantuan;
                $i->nama_kegiatan = $i->nama_program;
                return $i;
            });

            $kegiatanList = $distMatch->concat($dayaMatch)->sortByDesc('tanggal_penyaluran');
        }

        $flexiTables = ArsipDataMaster::where('scope', 'bidang3_program')->latest()->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat realisasi 5 Program BAZNAS Tahun {$tahun}");

        return view('bidang3.program.index', compact(
            'tahun',
            'bulan',
            'rekapProgram',
            'grandTotalTarget',
            'grandTotalRealisasi',
            'grandTotalPenerima',
            'grandPersen',
            'selectedProg',
            'kegiatanList',
            'flexiTables',
            'rlhbItems',
            'rlhbTotalAnggaran',
            'rlhbTotalPenerima'
        ));
    }
}
