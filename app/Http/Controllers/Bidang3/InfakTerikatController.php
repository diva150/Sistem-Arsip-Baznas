<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use App\Models\PenerimaanPengumpulan;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipDataMaster;
use App\Models\ActivityLog;

class InfakTerikatController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        // 1. Penerimaan Infak Terikat dari Bidang 1
        $queryMasuk = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun)
            ->where('jumlah_infak_terikat', '>', 0);

        if ($bulan) {
            $queryMasuk->whereMonth('tanggal_penerimaan', $bulan);
        }

        $peruntukanOptions = (clone $queryMasuk)->pluck('keterangan')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($request->filled('peruntukan')) {
            $queryMasuk->where('keterangan', $request->peruntukan);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $queryMasuk->where(function($q) use ($s) {
                $q->where('nomor_bukti', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $totalMasuk = (float) (clone $queryMasuk)->sum('jumlah_infak_terikat');
        $mutasiMasuk = $queryMasuk->latest('tanggal_penerimaan')->paginate(15, ['*'], 'page_masuk')->withQueryString();

        // 2. Penyaluran Dana Terikat dari Bidang 2 (Pendistribusian + Pendayagunaan, selaras dengan AsnafController)
        $queryDist = ArsipPendistribusian::forBidang3($tahun, $bulan)
            ->where(function ($q) {
                $q->where('sumber_dana', 'like', '%terikat%')
                  ->orWhere('keterangan', 'like', '%terikat%')
                  ->orWhere('nama_kegiatan', 'like', '%terikat%');
            });

        $queryDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')
            ->whereYear('tanggal_penyerahan', $tahun)
            ->when($bulan, fn ($q) => $q->whereMonth('tanggal_penyerahan', $bulan))
            ->where(function ($q) {
                $q->where('catatan', 'like', '%terikat%')
                  ->orWhere('nama_program', 'like', '%terikat%');
            });

        if ($request->filled('search_keluar')) {
            $sk = $request->search_keluar;
            $queryDist->where(function ($q) use ($sk) {
                $q->where('nomor_arsip', 'like', "%{$sk}%")
                  ->orWhere('nama_kegiatan', 'like', "%{$sk}%")
                  ->orWhere('nama_penerima_kelompok', 'like', "%{$sk}%");
            });
            $queryDaya->where(function ($q) use ($sk) {
                $q->where('nomor_arsip', 'like', "%{$sk}%")
                  ->orWhere('nama_program', 'like', "%{$sk}%")
                  ->orWhere('nama_mustahik_lembaga', 'like', "%{$sk}%");
            });
        }

        $distItems = $queryDist->get()->map(fn ($r) => (object) [
            'id'                     => $r->id,
            'source'                 => 'pendistribusian',
            'nomor_arsip'            => $r->nomor_arsip,
            'tanggal_penyaluran'     => $r->tanggal_penyaluran ?? $r->tanggal_kegiatan,
            'nama_kegiatan'          => $r->nama_kegiatan,
            'lokasi_kegiatan'        => $r->lokasi_kegiatan,
            'nama_penerima_kelompok' => $r->nama_penerima_kelompok,
            'jumlah_kk_jiwa'         => (int) $r->jumlah_kk_jiwa,
            'total_anggaran'         => (float) $r->total_anggaran,
        ]);

        $dayaItems = $queryDaya->get()->map(fn ($r) => (object) [
            'id'                     => $r->id,
            'source'                 => 'pendayagunaan',
            'nomor_arsip'            => $r->nomor_arsip,
            'tanggal_penyaluran'     => $r->tanggal_penyerahan ?? $r->tanggal_kegiatan,
            'nama_kegiatan'          => $r->nama_program,
            'lokasi_kegiatan'        => $r->lokasi,
            'nama_penerima_kelompok' => $r->nama_mustahik_lembaga,
            'jumlah_kk_jiwa'         => (int) $r->jumlah_penerima,
            'total_anggaran'         => (float) $r->nominal_bantuan,
        ]);

        $keluarAll = $distItems->concat($dayaItems)
            ->sortByDesc(fn ($item) => ($item->tanggal_penyaluran?->format('Y-m-d') ?? '0000-00-00') . '-' . str_pad((string) $item->id, 10, '0', STR_PAD_LEFT))
            ->values();

        $totalKeluar = (float) $keluarAll->sum('total_anggaran');
        $perPage = 15;
        $currentPage = Paginator::resolveCurrentPage('page_keluar');
        $mutasiKeluar = new LengthAwarePaginator(
            $keluarAll->forPage($currentPage, $perPage)->values(),
            $keluarAll->count(),
            $perPage,
            $currentPage,
            [
                'path'     => $request->url(),
                'query'    => $request->query(),
                'pageName' => 'page_keluar',
            ]
        );

        $saldoTerikat = $totalMasuk - $totalKeluar;
        $flexiTables = ArsipDataMaster::where('scope', 'bidang3_infak_terikat')->latest()->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat buku pembantu infak terikat Tahun {$tahun}");

        return view('bidang3.infak-terikat.index', compact(
            'tahun',
            'bulan',
            'peruntukanOptions',
            'mutasiMasuk',
            'totalMasuk',
            'mutasiKeluar',
            'totalKeluar',
            'saldoTerikat',
            'flexiTables'
        ));
    }
}
