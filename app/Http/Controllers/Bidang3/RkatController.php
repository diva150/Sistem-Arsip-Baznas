<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RkatTarget;
use App\Models\ArsipDataMaster;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\TransaksiAmil;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class RkatController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));

        // Target RKAT untuk tahun ini
        $rkat = RkatTarget::firstOrNew(['tahun' => $tahun]);

        // Realisasi Penerimaan (Bidang 1)
        $terimaTotals = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun)->toBase()
            ->selectRaw('COALESCE(SUM(jumlah_zakat), 0) as zakat, COALESCE(SUM(jumlah_infak), 0) as infak, COALESCE(SUM(jumlah_infak_terikat), 0) as terikat')
            ->first();
        $realZakatMaal = (float) ($terimaTotals->zakat ?? 0);
        $realInfakSedekah = (float) ($terimaTotals->infak ?? 0);
        $realInfakTerikat = (float) ($terimaTotals->terikat ?? 0);
        $realZakatFitrah = (float) PenerimaanZakatFitrah::whereYear('tanggal', $tahun)->sum('nominal_uang');

        $totalTargetPenerimaan = (float) ($rkat->target_zakat_maal + $rkat->target_infak_sedekah + $rkat->target_infak_terikat + $rkat->target_zakat_fitrah);
        $totalRealPenerimaan = $realZakatMaal + $realInfakSedekah + $realInfakTerikat + $realZakatFitrah;
        $persenPenerimaan = $totalTargetPenerimaan > 0 ? round(($totalRealPenerimaan / $totalTargetPenerimaan) * 100, 2) : 0;

        // Realisasi kedua jenis arsip mengikuti klasifikasi RKAT (termasuk seluruh data RLHB).
        $distByProgram = ArsipPendistribusian::forBidang3($tahun)->toBase()
            ->selectRaw('program_rkat, COALESCE(SUM(total_anggaran), 0) as total')
            ->groupBy('program_rkat')
            ->pluck('total', 'program_rkat');
        $dayaByProgram = ArsipPendayagunaan::where('status_proposal', 'selesai')
            ->whereYear('tanggal_penyerahan', $tahun)->toBase()
            ->selectRaw('program_rkat, COALESCE(SUM(nominal_bantuan), 0) as total')
            ->groupBy('program_rkat')
            ->pluck('total', 'program_rkat');

        $realisasi = [];
        foreach (['kemanusiaan', 'pendidikan', 'kesehatan', 'ekonomi', 'dakwah_advokasi'] as $program) {
            $realisasi[$program] = (float) ($distByProgram[$program] ?? 0) + (float) ($dayaByProgram[$program] ?? 0);
        }
        $realKemanusiaan = $realisasi['kemanusiaan'];
        $realPendidikan = $realisasi['pendidikan'];
        $realKesehatan = $realisasi['kesehatan'];
        $realEkonomi = $realisasi['ekonomi'];
        $realDakwah = $realisasi['dakwah_advokasi'];

        // 6. Hak Amil (Pengeluaran kas amil operasional)
        $realAmil = (float) TransaksiAmil::whereYear('tanggal', $tahun)
            ->where('jenis_transaksi', 'kredit')
            ->sum('nominal');

        $totalTargetPenyaluran = (float) ($rkat->target_kemanusiaan + $rkat->target_pendidikan + $rkat->target_kesehatan + $rkat->target_ekonomi + $rkat->target_dakwah + $rkat->target_amil);
        $totalRealPenyaluran = $realKemanusiaan + $realPendidikan + $realKesehatan + $realEkonomi + $realDakwah + $realAmil;
        $persenPenyaluran = $totalTargetPenyaluran > 0 ? round(($totalRealPenyaluran / $totalTargetPenyaluran) * 100, 2) : 0;

        // Riwayat daftar target tahun-tahun yang tersimpan
        $availableYears = RkatTarget::orderBy('tahun', 'desc')->pluck('tahun')->toArray();
        if (!in_array($tahun, $availableYears)) {
            $availableYears[] = $tahun;
            rsort($availableYears);
        }

        $flexiTables = ArsipDataMaster::where('scope', 'bidang3_rkat')->latest()->get();

        return view('bidang3.rkat.index', compact(
            'tahun',
            'rkat',
            'realZakatMaal',
            'realInfakSedekah',
            'realInfakTerikat',
            'realZakatFitrah',
            'totalTargetPenerimaan',
            'totalRealPenerimaan',
            'persenPenerimaan',
            'realKemanusiaan',
            'realPendidikan',
            'realKesehatan',
            'realEkonomi',
            'realDakwah',
            'realAmil',
            'totalTargetPenyaluran',
            'totalRealPenyaluran',
            'persenPenyaluran',
            'availableYears',
            'flexiTables'
        ));
    }

    public function edit(Request $request, $tahun)
    {
        $tahun = (int) $tahun;
        $rkat = RkatTarget::firstOrNew(['tahun' => $tahun]);

        return view('bidang3.rkat.edit', compact('rkat', 'tahun'));
    }

    public function update(Request $request, $tahun)
    {
        $tahun = (int) $tahun;

        $data = $request->validate([
            'target_zakat_maal' => 'required|numeric|min:0',
            'target_infak_sedekah' => 'required|numeric|min:0',
            'target_infak_terikat' => 'required|numeric|min:0',
            'target_zakat_fitrah' => 'required|numeric|min:0',
            'target_kemanusiaan' => 'required|numeric|min:0',
            'target_pendidikan' => 'required|numeric|min:0',
            'target_kesehatan' => 'required|numeric|min:0',
            'target_ekonomi' => 'required|numeric|min:0',
            'target_dakwah' => 'required|numeric|min:0',
            'target_amil' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $rkat = RkatTarget::updateOrCreate(
            ['tahun' => $tahun],
            array_merge($data, ['created_by' => Auth::id()])
        );

        ActivityLog::record(
            'update',
            'bidang_3',
            (string) $rkat->id,
            "Memperbarui target RKAT BAZNAS Kota Gorontalo Tahun {$tahun}"
        );

        return redirect()->route('bidang3.rkat.index', ['tahun' => $tahun])
            ->with('success', "Target RKAT Tahun {$tahun} berhasil disimpan.");
    }

    public function updateItem(Request $request, $tahun)
    {
        $tahun = (int) $tahun;
        $allowedFields = [
            'target_zakat_maal',
            'target_infak_sedekah',
            'target_infak_terikat',
            'target_zakat_fitrah',
            'target_kemanusiaan',
            'target_pendidikan',
            'target_kesehatan',
            'target_ekonomi',
            'target_dakwah',
            'target_amil',
        ];

        $data = $request->validate([
            'field' => 'required|in:' . implode(',', $allowedFields),
            'nilai' => 'required|numeric|min:0',
        ]);

        $rkat = RkatTarget::updateOrCreate(
            ['tahun' => $tahun],
            [
                $data['field'] => $data['nilai'],
                'created_by'   => Auth::id(),
            ]
        );

        ActivityLog::record(
            'update',
            'bidang_3',
            (string) $rkat->id,
            "Memperbarui item RKAT ({$data['field']}) Tahun {$tahun}"
        );

        return redirect()->back()
            ->with('success', "Target RKAT untuk pos tersebut berhasil diperbarui.");
    }
}
