<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\ArsipFileController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanPengumpulan;
use App\Models\Muzaki;
use App\Models\ActivityLog;
use App\Support\IndonesianParser;
use App\Support\Xlsx;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class InfakController extends Controller
{
    /**
     * Tampilan Daftar Arsip Infak Terikat dan Tidak Terikat (Role Pelaksana Pengumpulan)
     */
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $jenis = $request->get('jenis', 'semua'); // 'semua', 'terikat', 'tidak_terikat'

        $query = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun)
            ->where(function($q) {
                $q->where('jumlah_infak', '>', 0)
                  ->orWhere('jumlah_infak_terikat', '>', 0);
            });

        if ($bulan) {
            $query->whereMonth('tanggal_penerimaan', $bulan);
        }

        if ($jenis === 'terikat') {
            $query->where('jumlah_infak_terikat', '>', 0);
        } elseif ($jenis === 'tidak_terikat') {
            $query->where('jumlah_infak', '>', 0);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nomor_bukti', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $infaks = $query->latest('tanggal_penerimaan')->paginate(15)->withQueryString();

        // Rekapitulasi Statistik
        $baseQuery = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        if ($bulan) {
            $baseQuery->whereMonth('tanggal_penerimaan', $bulan);
        }

        $stats = $baseQuery->toBase()
            ->selectRaw('COALESCE(SUM(jumlah_infak_terikat), 0) as terikat, COALESCE(SUM(jumlah_infak), 0) as bebas, COALESCE(SUM(CASE WHEN jumlah_infak > 0 OR jumlah_infak_terikat > 0 THEN 1 ELSE 0 END), 0) as transaksi')
            ->first();
        $totalTerikat = (float) ($stats->terikat ?? 0);
        $totalTidakTerikat = (float) ($stats->bebas ?? 0);
        $grandTotal = $totalTerikat + $totalTidakTerikat;
        $totalTransaksi = (int) ($stats->transaksi ?? 0);

        return view('bidang1.infak.index', compact(
            'infaks',
            'tahun',
            'bulan',
            'jenis',
            'totalTerikat',
            'totalTidakTerikat',
            'grandTotal',
            'totalTransaksi'
        ));
    }

    public function create()
    {
        return view('bidang1.infak.create');
    }

    public function store(Request $request)
    {
        if ($request->has('nominal')) {
            $request->merge([
                'nominal' => \App\Http\Controllers\Bidang2\ArsipPendistribusianController::parseCurrencyInput($request->input('nominal')),
            ]);
        }

        $data = $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_bukti'        => 'required|string|max:100|unique:penerimaan_pengumpulan,nomor_bukti',
            'keterangan'         => 'required|string',
            'jenis_infak'        => 'required|in:terikat,tidak_terikat',
            'nominal'            => 'required|numeric|min:1',
            'file_bukti'         => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $nominal = (float) $data['nominal'];
        $jumlahInfak = $data['jenis_infak'] === 'tidak_terikat' ? $nominal : 0;
        $jumlahInfakTerikat = $data['jenis_infak'] === 'terikat' ? $nominal : 0;

        $recordData = [
            'tanggal_penerimaan'   => $data['tanggal_penerimaan'],
            'nomor_bukti'          => $data['nomor_bukti'],
            'keterangan'           => $data['keterangan'],
            'jumlah_zakat'         => 0,
            'jumlah_infak'         => $jumlahInfak,
            'jumlah_infak_terikat' => $jumlahInfakTerikat,
            'total_penerimaan'     => $nominal,
            'jumlah_muzaki'        => 1,
            'created_by'           => auth()->id(),
        ];

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'INFAK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $recordData['file_bukti'] = $file->storeAs('arsip/bidang1/penerimaan', $filename, ArsipFileController::DISK);
        }

        $penerimaan = PenerimaanPengumpulan::create($recordData);
        $this->syncToMuzaki($penerimaan, $data['jenis_infak']);

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $penerimaan->id,
            "Mencatat arsip " . ($data['jenis_infak'] === 'terikat' ? 'Infak Terikat' : 'Infak Tidak Terikat') . " No. Bukti {$penerimaan->nomor_bukti} sebesar Rp " . number_format($nominal, 0, ',', '.')
        );

        return redirect()->route('bidang1.infak.index')->with('success', 'Data setoran infak berhasil dicatat.');
    }

    public function edit(PenerimaanPengumpulan $infak)
    {
        return view('bidang1.infak.edit', compact('infak'));
    }

    public function update(Request $request, PenerimaanPengumpulan $infak)
    {
        if ($request->has('nominal')) {
            $request->merge([
                'nominal' => \App\Http\Controllers\Bidang2\ArsipPendistribusianController::parseCurrencyInput($request->input('nominal')),
            ]);
        }

        $data = $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_bukti'        => 'required|string|max:100|unique:penerimaan_pengumpulan,nomor_bukti,' . $infak->id,
            'keterangan'         => 'required|string',
            'jenis_infak'        => 'required|in:terikat,tidak_terikat',
            'nominal'            => 'required|numeric|min:1',
            'file_bukti'         => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $nominal = (float) $data['nominal'];
        $jumlahInfak = $data['jenis_infak'] === 'tidak_terikat' ? $nominal : 0;
        $jumlahInfakTerikat = $data['jenis_infak'] === 'terikat' ? $nominal : 0;

        $recordData = [
            'tanggal_penerimaan'   => $data['tanggal_penerimaan'],
            'nomor_bukti'          => $data['nomor_bukti'],
            'keterangan'           => $data['keterangan'],
            'jumlah_infak'         => $jumlahInfak,
            'jumlah_infak_terikat' => $jumlahInfakTerikat,
            'total_penerimaan'     => ($infak->jumlah_zakat ?? 0) + $nominal,
        ];

        if ($request->hasFile('file_bukti')) {
            ArsipFileController::delete($infak->file_bukti);
            $file = $request->file('file_bukti');
            $filename = 'INFAK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $recordData['file_bukti'] = $file->storeAs('arsip/bidang1/penerimaan', $filename, ArsipFileController::DISK);
        }

        $infak->update($recordData);
        $this->syncToMuzaki($infak, $data['jenis_infak']);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $infak->id,
            "Memperbarui arsip infak No. Bukti {$infak->nomor_bukti}"
        );

        return redirect()->route('bidang1.infak.index')->with('success', 'Data infak berhasil diperbarui.');
    }

    public function destroy(PenerimaanPengumpulan $infak)
    {
        $no = $infak->nomor_bukti;
        ArsipFileController::delete($infak->file_bukti);

        $infak->delete();

        ActivityLog::record(
            'delete',
            'bidang_1',
            (string) $infak->id,
            "Menghapus arsip penerimaan infak No. Bukti {$no}"
        );

        return redirect()->route('bidang1.infak.index')->with('success', 'Data infak berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $jenis = $request->get('jenis', 'semua');

        $query = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun)
            ->where(function($q) {
                $q->where('jumlah_infak', '>', 0)->orWhere('jumlah_infak_terikat', '>', 0);
            });

        if ($bulan) {
            $query->whereMonth('tanggal_penerimaan', $bulan);
        }
        if ($jenis === 'terikat') {
            $query->where('jumlah_infak_terikat', '>', 0);
        } elseif ($jenis === 'tidak_terikat') {
            $query->where('jumlah_infak', '>', 0);
        }

        $headers = ['No Bukti', 'Tanggal', 'Jenis Infak', 'Keterangan', 'Infak Bebas (Rp)', 'Infak Terikat (Rp)', 'Total (Rp)'];
        $rows = $query->orderBy('tanggal_penerimaan')->get()->map(function($r) {
            $jenisLabel = $r->jumlah_infak_terikat > 0 ? 'Infak Terikat' : 'Infak Tidak Terikat';
            return [
                $r->nomor_bukti,
                $r->tanggal_penerimaan?->format('Y-m-d'),
                $jenisLabel,
                $r->keterangan,
                (float) $r->jumlah_infak,
                (float) $r->jumlah_infak_terikat,
                (float) ($r->jumlah_infak + $r->jumlah_infak_terikat),
            ];
        })->all();

        $path = tempnam(sys_get_temp_dir(), 'infak_');
        Xlsx::write($headers, $rows, $path);

        return response()->download($path, "rekap_infak_{$tahun}.xlsx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ])->deleteFileAfterSend(true);
    }

    public function importFlexible(Request $request)
    {
        $request->validate(['excel' => 'required|file|max:15360']);

        $file = $request->file('excel');
        $path = $file->getRealPath();
        try {
            $rows = Xlsx::read($path);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages(['excel' => 'Gagal membaca berkas: ' . $e->getMessage()]);
        }

        if (empty($rows) || count($rows) < 2) {
            throw ValidationException::withMessages(['excel' => 'Berkas Excel kosong atau tidak cukup baris.']);
        }

        // Fuzzy Header Detection
        $fieldAliases = [
            'tanggal'      => ['tanggal', 'tgl', 'date', 'waktu'],
            'nomor_bukti'  => ['nomor_bukti', 'no_bukti', 'bukti', 'kuitansi', 'kode'],
            'keterangan'   => ['keterangan', 'ket', 'uraian', 'muzaki', 'nama', 'peruntukan'],
            'infak'        => ['infak', 'infaq', 'sedekah', 'infak_bebas', 'infak_tidak_terikat', 'jumlah_infak'],
            'terikat'      => ['infak_terikat', 'infaq_terikat', 'terikat', 'dsar', 'jumlah_infak_terikat'],
            'total'        => ['total', 'jumlah', 'nominal', 'rupiah', 'rp'],
        ];

        $bestHeaderIdx = 0;
        $bestCols = [];
        $maxScore = -1;

        $searchLimit = min(25, count($rows));
        for ($r = 0; $r < $searchLimit; $r++) {
            $row = $rows[$r] ?? [];
            $score = 0;
            $matched = [];
            foreach ($row as $idx => $cell) {
                $val = mb_strtolower(trim((string)$cell));
                $val = preg_replace('/[^a-z0-9_]/', '', str_replace(' ', '_', $val));
                foreach ($fieldAliases as $field => $aliases) {
                    if (in_array($val, $aliases, true)) {
                        $matched[$field] = $idx;
                        $score++;
                    }
                }
            }
            if ($score > $maxScore) {
                $maxScore = $score;
                $bestHeaderIdx = $r;
                $bestCols = $matched;
            }
        }

        $dataRows = array_slice($rows, $bestHeaderIdx + 1);
        $imported = 0;

        DB::transaction(function () use ($dataRows, $bestCols, &$imported) {
            foreach ($dataRows as $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $tgl = isset($bestCols['tanggal']) && isset($row[$bestCols['tanggal']]) ? $this->parseTanggal($row[$bestCols['tanggal']]) : now()->toDateString();
                $ket = isset($bestCols['keterangan']) && isset($row[$bestCols['keterangan']]) ? trim((string)$row[$bestCols['keterangan']]) : 'Penerimaan Infak';
                $rawNoBukti = isset($bestCols['nomor_bukti']) && isset($row[$bestCols['nomor_bukti']]) ? trim((string)$row[$bestCols['nomor_bukti']]) : '';
                $noBukti = $rawNoBukti !== '' ? $rawNoBukti : ('INF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4))));

                $valInfak = isset($bestCols['infak']) ? $this->parseNominal($row[$bestCols['infak']] ?? 0) : 0;
                $valTerikat = isset($bestCols['terikat']) ? $this->parseNominal($row[$bestCols['terikat']] ?? 0) : 0;
                $valTotal = isset($bestCols['total']) ? $this->parseNominal($row[$bestCols['total']] ?? 0) : 0;

                if ($valInfak == 0 && $valTerikat == 0 && $valTotal > 0) {
                    if (str_contains(mb_strtolower($ket), 'terikat') || str_contains(mb_strtolower($ket), 'dsar') || str_contains(mb_strtolower($ket), 'khusus')) {
                        $valTerikat = $valTotal;
                    } else {
                        $valInfak = $valTotal;
                    }
                }

                if ($valInfak <= 0 && $valTerikat <= 0) continue;

                $p = PenerimaanPengumpulan::create([
                    'tanggal_penerimaan'   => $tgl ?: now()->toDateString(),
                    'nomor_bukti'          => $noBukti,
                    'keterangan'           => $ket,
                    'jumlah_zakat'         => 0,
                    'jumlah_infak'         => $valInfak,
                    'jumlah_infak_terikat' => $valTerikat,
                    'total_penerimaan'     => $valInfak + $valTerikat,
                    'jumlah_muzaki'        => 1,
                    'created_by'           => auth()->id(),
                ]);

                $this->syncToMuzaki($p, $valTerikat > 0 ? 'terikat' : 'tidak_terikat');
                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan baris transaksi infak yang valid.']);
        }

        ActivityLog::record('import', 'bidang_1', null, "Impor fleksibel {$imported} data infak terikat & bebas");

        return redirect()->route('bidang1.infak.index')->with('success', "Sebanyak {$imported} data infak berhasil diimpor.");
    }

    protected function syncToMuzaki(PenerimaanPengumpulan $p, string $jenis): void
    {
        $raw = trim($p->keterangan ?: '');
        if ($raw === '' || is_numeric($raw)) return;

        $clean = preg_replace('/^(infak\s+(terikat|sedekah|bebas)?\s*(dari)?\s*|setoran\s*(dari)?\s*)/i', '', $raw);
        $name = trim(explode(' - ', $clean)[0]);
        if (strlen($name) < 2) $name = $raw;

        $muzaki = Muzaki::firstOrNew(['name' => $name]);
        if (!$muzaki->exists) {
            $muzaki->type = 'individu';
            $muzaki->kegiatan_rkat = $jenis === 'terikat' ? 'maal_perorangan' : 'maal_perorangan';
            $muzaki->via = 'tunai';
            $muzaki->sumber_data = 'zis_bulanan';
            $muzaki->address = 'Kota Gorontalo';
        }
        $muzaki->nominal_terakhir = (float) ($p->jumlah_infak + $p->jumlah_infak_terikat);
        $muzaki->save();
    }

    private function parseTanggal($val): ?string
    {
        return IndonesianParser::date($val);
    }

    private function parseNominal($val): float
    {
        return IndonesianParser::number($val);
    }
}
