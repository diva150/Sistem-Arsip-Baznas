<?php

namespace App\Http\Controllers;

use App\Models\ArsipPendayagunaan;
use App\Models\ArsipLampiranFile;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPerencanaanBidang1;
use App\Models\KonfirmasiMuzaki;
use App\Models\Muzaki;
use App\Models\MasterAkunAmil;
use App\Models\Opd;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\RkatTarget;
use App\Models\TransaksiAmil;
use App\Models\ActivityLog;
use App\Support\IndonesianParser;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TableExcelController extends Controller
{
    private const TABLES = [
        'penerimaan'      => [PenerimaanPengumpulan::class, '1', \App\Http\Controllers\Bidang1\PenerimaanController::class],
        'opd'             => [PenerimaanOpd::class, '1', \App\Http\Controllers\Bidang1\OpdController::class],
        'fitrah'          => [PenerimaanZakatFitrah::class, '1', \App\Http\Controllers\Bidang1\ZakatFitrahController::class],
        'infak'           => [PenerimaanPengumpulan::class, '1', \App\Http\Controllers\Bidang1\InfakController::class],
        'konfirmasi'      => [KonfirmasiMuzaki::class, '1', \App\Http\Controllers\Bidang1\KonfirmasiMuzakiController::class],
        'muzaki'          => [Muzaki::class, '1', \App\Http\Controllers\Bidang1\MuzakiController::class],
        'perencanaan'     => [ArsipPerencanaanBidang1::class, '1', null],
        'pendistribusian' => [ArsipPendistribusian::class, '2', \App\Http\Controllers\Bidang2\ArsipPendistribusianController::class],
        'pendayagunaan'   => [ArsipPendayagunaan::class, '2', \App\Http\Controllers\Bidang2\ArsipPendayagunaanController::class],
        'amil'            => [TransaksiAmil::class, '3', \App\Http\Controllers\Bidang3\AmilController::class],
        'akun-amil'       => [MasterAkunAmil::class, '3', \App\Http\Controllers\Bidang3\AmilController::class],
        'rkat'            => [RkatTarget::class, '3', \App\Http\Controllers\Bidang3\RkatController::class],
    ];

    private function table(Request $request, string $resource, bool $write = false): array
    {
        abort_unless(isset(self::TABLES[$resource]), 404);
        [$model, $bidang, $controller] = self::TABLES[$resource];
        abort_unless($request->user()->is_active && ($write ? $request->user()->canEditBidang($bidang) : $request->user()->canAccessBidang($bidang)), 403);
        return [$model, $controller];
    }

    private function columns(string $model): array
    {
        return array_values(array_filter((new $model)->getFillable(), fn ($column) => !str_starts_with($column, 'file_') && !in_array($column, ['created_by', 'total_penerimaan', 'total_potongan', 'is_active'], true)));
    }

    public function export(Request $request, string $resource)
    {
        [$model] = $this->table($request, $resource);
        $columns = $this->columns($model);
        $path = tempnam(sys_get_temp_dir(), 'excel_');
        Xlsx::write($columns, $model::query()->orderBy('id')->get()->map(fn ($row) => array_map(function ($column) use ($row) {
            $value = $row->getRawOriginal($column);
            return $value !== null && preg_match('/^(?:int|decimal|float|double)/', $row->getCasts()[$column] ?? '') ? (float) $value : $value;
        }, $columns))->all(), $path);
        return response()->download($path, $resource.'.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend(true);
    }

    public function exportReport(Request $request, string $report)
    {
        abort_unless($request->user()->is_active && $request->user()->canAccessBidang('3'), 403);
        $controller = match ($report) {
            'asnaf'         => new \App\Http\Controllers\Bidang3\AsnafController,
            'program'       => new \App\Http\Controllers\Bidang3\ProgramController,
            'infak-terikat' => new \App\Http\Controllers\Bidang3\InfakTerikatController,
            'laporan'       => new \App\Http\Controllers\Bidang3\LaporanController,
            'rkat-realisasi'=> new \App\Http\Controllers\Bidang3\RkatController,
            default         => abort(404),
        };
        $data = $controller->index($request)->getData();
        [$headers, $rows] = match ($report) {
            'asnaf' => $data['selectedAsnaf'] ? [
                ['Modul', 'Nomor Arsip', 'Tanggal', 'Kegiatan', 'Penerima', 'Jumlah Penerima', 'Anggaran'],
                $data['detailKegiatan']->map(fn ($r) => [$r->tipe_arsip, $r->nomor_arsip, $r->tanggal_penyaluran, $r->nama_kegiatan, $r->nama_penerima_kelompok ?? $r->nama_mustahik_lembaga, $r->penerima_count, $r->total_anggaran])->all(),
            ] : [
                ['Kategori / Asnaf', 'Distribusi', 'Pendayagunaan', 'Total', 'Penerima', 'Kegiatan'],
                array_merge(
                    array_map(fn ($r) => [$r['nama'], $r['anggaran_dist'], $r['anggaran_daya'], $r['total_anggaran'], $r['total_penerima'], $r['jumlah_kegiatan']], array_values($data['rekapAsnaf'])),
                    array_map(fn ($r) => [$r['nama'], $r['anggaran_dist'], $r['anggaran_daya'], $r['total_anggaran'], $r['total_penerima'], $r['jumlah_kegiatan']], array_values($data['rekapInfak'] ?? []))
                ),
            ],
            'program' => $data['selectedProg'] ? [
                ['Modul', 'Nomor Arsip', 'Tanggal', 'Kegiatan', 'Asnaf', 'Penerima', 'Anggaran'],
                $data['kegiatanList']->map(fn ($r) => [$r->tipe, $r->nomor_arsip, $r->tanggal_penyaluran, $r->nama_kegiatan, $r->asnaf, $r->penerima_count, $r->total_anggaran])->all(),
            ] : [
                ['Program', 'Target', 'Realisasi', 'Penerima', 'Kegiatan', 'Persentase'],
                array_map(fn ($name, $r) => [$name, $r['target'], $r['realisasi'], $r['penerima'], $r['kegiatan_count'], $r['persentase']], array_keys($data['rekapProgram']), array_values($data['rekapProgram'])),
            ],
            'infak-terikat' => [
                ['Jenis', 'Nomor', 'Tanggal', 'Keterangan', 'Nominal'],
                $this->infakRows($data, $request),
            ],
            'laporan' => [
                ['Uraian', 'Jumlah'],
                array_map(fn ($key, $label) => [$label, $data[$key]],
                    ['totZakatMaal', 'totInfak', 'totInfakTerikat', 'totFitrah', 'totPenerimaan', 'totDistribusi', 'totDayaguna', 'totPenyaluran', 'totAmilKeluar', 'surplusDefisit'],
                    ['Zakat Maal', 'Infak', 'Infak Terikat', 'Zakat Fitrah', 'Total Penerimaan', 'Pendistribusian', 'Pendayagunaan', 'Total Penyaluran', 'Operasional Amil', 'Surplus/Defisit']),
            ],
            'rkat-realisasi' => [
                ['Uraian', 'Target', 'Realisasi'],
                array_map(fn ($label, $target, $real) => [$label, $data['rkat']->{$target}, $data[$real]],
                    ['Zakat Maal', 'Infak Sedekah', 'Infak Terikat', 'Zakat Fitrah', 'Kemanusiaan', 'Pendidikan', 'Kesehatan', 'Ekonomi', 'Dakwah', 'Amil'],
                    ['target_zakat_maal', 'target_infak_sedekah', 'target_infak_terikat', 'target_zakat_fitrah', 'target_kemanusiaan', 'target_pendidikan', 'target_kesehatan', 'target_ekonomi', 'target_dakwah', 'target_amil'],
                    ['realZakatMaal', 'realInfakSedekah', 'realInfakTerikat', 'realZakatFitrah', 'realKemanusiaan', 'realPendidikan', 'realKesehatan', 'realEkonomi', 'realDakwah', 'realAmil']),
            ],
        };
        $path = tempnam(sys_get_temp_dir(), 'excel_');
        Xlsx::write($headers, $rows, $path);
        return response()->download($path, $report.'.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend(true);
    }

    private function infakRows(array $data, Request $request): array
    {
        $masuk = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $data['tahun'])->where('jumlah_infak_terikat', '>', 0);
        $keluarDist = ArsipPendistribusian::forBidang3((int) $data['tahun'], $data['bulan'] ?? null)
            ->where(fn ($query) => $query->where('sumber_dana', 'like', '%terikat%')->orWhere('keterangan', 'like', '%terikat%')->orWhere('nama_kegiatan', 'like', '%terikat%'));
        $keluarDaya = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $data['tahun'])
            ->where(fn ($query) => $query->where('catatan', 'like', '%terikat%')->orWhere('nama_program', 'like', '%terikat%'));
        if ($data['bulan']) {
            $masuk->whereMonth('tanggal_penerimaan', $data['bulan']);
            $keluarDaya->whereMonth('tanggal_penyerahan', $data['bulan']);
        }
        if ($request->filled('search')) {
            $term = $request->input('search');
            $masuk->where(fn ($query) => $query->where('nomor_bukti', 'like', "%{$term}%")->orWhere('keterangan', 'like', "%{$term}%"));
        }
        return array_merge(
            $masuk->get()->map(fn ($r) => ['Masuk', $r->nomor_bukti, $r->tanggal_penerimaan, $r->keterangan, $r->jumlah_infak_terikat])->all(),
            $keluarDist->get()->map(fn ($r) => ['Keluar', $r->nomor_arsip, $r->tanggal_penyaluran ?? $r->tanggal_kegiatan, $r->nama_kegiatan, $r->total_anggaran])->all(),
            $keluarDaya->get()->map(fn ($r) => ['Keluar', $r->nomor_arsip, $r->tanggal_penyerahan ?? $r->tanggal_kegiatan, $r->nama_program, $r->nominal_bantuan])->all(),
        );
    }

    /**
     * Impor Excel Fleksibel Cerdas untuk Seluruh Tabel Sistem (Kecuali B4)
     */
    public function import(Request $request, string $resource)
    {
        [$model, $controller] = $this->table($request, $resource, true);
        $request->validate(['excel' => 'required|file|max:15360']);
        $ext = strtolower($request->file('excel')->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            throw ValidationException::withMessages(['excel' => 'Format berkas harus berupa .xlsx, .xls, atau .csv.']);
        }

        // ========================================================
        // DELEGASI IMPOR FLEKSIBEL SESUAI SUMBER TABEL (sebelum baca XLSX agar tidak double-parse)
        // ========================================================
        if ($resource === 'fitrah') {
            return (new \App\Http\Controllers\Bidang1\ZakatFitrahController)->importFlexible($request);
        }
        if ($resource === 'penerimaan') {
            return (new \App\Http\Controllers\Bidang1\PenerimaanController)->importFlexible($request);
        }
        if ($resource === 'opd') {
            return (new \App\Http\Controllers\Bidang1\OpdController)->importFlexible($request);
        }
        if ($resource === 'infak') {
            return (new \App\Http\Controllers\Bidang1\InfakController)->importFlexible($request);
        }
        if ($resource === 'konfirmasi') {
            return redirect()->route('bidang1.penerimaan.index')->with('info', 'Konfirmasi kuitansi muzaki terintegrasi langsung pada baris data Penerimaan ZIS Bulanan.');
        }

        try {
            $rows = Xlsx::read($request->file('excel')->getRealPath());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['excel' => $exception->getMessage()]);
        }

        if (empty($rows)) {
            throw ValidationException::withMessages(['excel' => 'Berkas Excel kosong atau tidak terbaca.']);
        }

        if ($resource === 'muzaki') {
            return $this->importFlexibleMuzaki($request, $rows);
        }
        if ($resource === 'perencanaan') {
            return $this->importFlexiblePerencanaan($request, $rows);
        }
        if ($resource === 'amil') {
            return $this->importFlexibleAmil($request, $rows);
        }
        if ($resource === 'akun-amil') {
            return $this->importFlexibleAkunAmil($request, $rows);
        }
        if ($resource === 'rkat') {
            return $this->importFlexibleRkat($request, $rows);
        }

        if (in_array($resource, ['pendistribusian', 'pendayagunaan']) && !empty($rows)) {
            $kolom = array_values(array_filter(array_map('trim', array_map('strval', $rows[0] ?? [])), fn($k) => $k !== ''));
            if (!empty($kolom)) {
                $namaTabel = strtoupper(pathinfo($request->file('excel')->getClientOriginalName(), PATHINFO_FILENAME));
                $dataRows = array_slice($rows, 1);
                $arsip = \App\Models\ArsipDataMaster::create([
                    'nama_tabel'   => $namaTabel,
                    'deskripsi'    => 'Diimpor dari berkas ' . $request->file('excel')->getClientOriginalName(),
                    'kolom'        => $kolom,
                    'bidang'       => '2',
                    'scope'        => $resource,
                    'jumlah_baris' => count($dataRows),
                    'created_by'   => $request->user()->id,
                ]);
                $urutan = 1;
                foreach ($dataRows as $r) {
                    $rowValues = array_values($r);
                    $baris = [];
                    foreach ($kolom as $i => $colName) {
                        $baris[$colName] = $rowValues[$i] ?? null;
                    }
                    if (array_filter($baris, fn($v) => $v !== null && trim((string)$v) !== '')) {
                        \App\Models\ArsipDataMasterBaris::create([
                            'arsip_id' => $arsip->id,
                            'data'     => $baris,
                            'urutan'   => $urutan++,
                        ]);
                    }
                }
                $arsip->update(['jumlah_baris' => $urutan - 1]);
                return redirect()->route('bidang2.data-master.index', [
                    'modul'    => $resource,
                    'table_id' => $arsip->id,
                ])->with('success', "Data berhasil diimpor ke Arsip Data Master [{$arsip->nama_tabel}] dengan format fleksibel (" . count($kolom) . " kolom, {$arsip->jumlah_baris} baris).");
            }
        }

        return back()->with('success', 'Data Excel berhasil diimpor.');
    }

    /**
     * Helper Deteksi Baris Header Fleksibel
     */
    private function detectHeaderRow(array $rows, array $fieldAliases, int $searchLimit = 25): array
    {
        $bestHeaderIdx = 0;
        $bestCols = [];
        $maxScore = -1;
        $limit = min($searchLimit, count($rows));

        for ($r = 0; $r < $limit; $r++) {
            $row = $rows[$r] ?? [];
            if (empty($row)) continue;
            $matched = [];
            $score = 0;
            foreach ($row as $idx => $cell) {
                $val = mb_strtolower(trim((string)$cell));
                $val = preg_replace('/[^a-z0-9_]/', '', str_replace(' ', '_', $val));
                if ($val === '') continue;
                foreach ($fieldAliases as $field => $aliases) {
                    if (!isset($matched[$field]) && in_array($val, $aliases, true)) {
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

        return [$bestHeaderIdx, $bestCols];
    }

    /**
     * Impor Fleksibel Master Muzaki
     */
    private function importFlexibleMuzaki(Request $request, array $rows)
    {
        $fieldAliases = [
            'name'             => ['nama', 'nama_lengkap', 'nama_muzaki', 'muzaki', 'muzakki', 'donatur', 'nama_lembaga', 'lembaga'],
            'type'             => ['type', 'jenis', 'kategori', 'kategori_muzaki'],
            'npwz'             => ['npwz', 'no_npwz', 'nomor_npwz'],
            'nik'              => ['nik', 'no_nik', 'ktp', 'no_ktp'],
            'phone'            => ['phone', 'no_hp', 'no_telp', 'telepon', 'wa', 'whatsapp', 'kontak', 'hp'],
            'email'            => ['email', 'surel', 'mail'],
            'address'          => ['address', 'alamat', 'domisili', 'lokasi', 'tempat_tinggal'],
            'opd'              => ['opd', 'nama_opd', 'instansi', 'dinas', 'badan'],
            'kegiatan_rkat'    => ['kegiatan_rkat', 'rkat', 'kegiatan', 'jenis_zakat'],
            'via'              => ['via', 'asal_setoran', 'bank', 'metode'],
            'nominal_terakhir' => ['nominal_terakhir', 'nominal', 'jumlah', 'setoran', 'rupiah', 'rp'],
            'keterangan'       => ['keterangan', 'ket', 'catatan'],
        ];

        [$hdrIdx, $cols] = $this->detectHeaderRow($rows, $fieldAliases);
        $dataRows = array_slice($rows, $hdrIdx + 1);
        $allOpds = Opd::all();
        $imported = 0;

        DB::transaction(function () use ($dataRows, $cols, $allOpds, $hdrIdx, &$imported) {
            foreach ($dataRows as $offset => $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $rowNum = $hdrIdx + $offset + 2;
                $name = null;
                if (isset($cols['name'])) {
                    $name = trim((string) ($row[$cols['name']] ?? ''));
                    if ($name === '' || is_numeric($name)) {
                        throw ValidationException::withMessages([
                            'excel' => "Baris {$rowNum}: nama muzaki wajib diisi dengan teks yang valid.",
                        ]);
                    }
                } else {
                    foreach ($row as $cell) {
                        $s = trim((string)$cell);
                        if (strlen($s) > 2 && !is_numeric($s) && !preg_match('/^[0-9\.\-\/]+$/', $s)) {
                            $name = $s;
                            break;
                        }
                    }
                    if (!$name) continue;
                }

                $m = Muzaki::firstOrNew(['name' => $name]);
                if (isset($cols['npwz']) && isset($row[$cols['npwz']])) $m->npwz = trim((string)$row[$cols['npwz']]);
                if (isset($cols['nik']) && isset($row[$cols['nik']])) $m->nik = trim((string)$row[$cols['nik']]);
                if (isset($cols['phone']) && isset($row[$cols['phone']])) $m->phone = trim((string)$row[$cols['phone']]);
                if (isset($cols['email']) && isset($row[$cols['email']])) $m->email = trim((string)$row[$cols['email']]);
                if (isset($cols['address']) && isset($row[$cols['address']])) $m->address = trim((string)$row[$cols['address']]);

                if (isset($cols['type']) && isset($row[$cols['type']]) && trim((string) $row[$cols['type']]) !== '') {
                    $rawType = trim((string) $row[$cols['type']]);
                    $t = mb_strtolower($rawType);
                    if (str_contains($t, 'opd') || str_contains($t, 'asn') || str_contains($t, 'dinas') || str_contains($t, 'instansi')) {
                        $m->type = 'opd';
                    } elseif (str_contains($t, 'korp') || str_contains($t, 'badan') || str_contains($t, 'perusahaan') || str_contains($t, 'pt') || str_contains($t, 'cv') || str_contains($t, 'lembaga') || str_contains($t, 'yayasan') || str_contains($t, 'upz')) {
                        $m->type = 'korporasi';
                    } elseif (str_contains($t, 'indiv') || str_contains($t, 'perorangan') || str_contains($t, 'pribadi') || str_contains($t, 'umum')) {
                        $m->type = 'individu';
                    } else {
                        throw ValidationException::withMessages([
                            'excel' => "Baris {$rowNum}: tipe muzaki '{$rawType}' tidak valid (gunakan individu, opd, atau korporasi).",
                        ]);
                    }
                } else {
                    $m->type = $m->type ?: 'individu';
                }

                if (isset($cols['opd']) && isset($row[$cols['opd']])) {
                    $opdName = trim((string)$row[$cols['opd']]);
                    if ($opdName) {
                        $match = $allOpds->first(fn($o) => mb_stripos($o->name, $opdName) !== false);
                        if ($match) $m->opd_id = $match->id;
                    }
                }

                if (isset($cols['kegiatan_rkat']) && isset($row[$cols['kegiatan_rkat']])) {
                    $rkat = mb_strtolower(trim((string)$row[$cols['kegiatan_rkat']]));
                    if (str_contains($rkat, 'fitrah')) $m->kegiatan_rkat = 'zakat_fitrah';
                    elseif (str_contains($rkat, 'badan')) $m->kegiatan_rkat = 'maal_badan_usaha';
                    elseif (str_contains($rkat, 'opd')) $m->kegiatan_rkat = 'opd';
                    else $m->kegiatan_rkat = 'maal_perorangan';
                }

                if (isset($cols['via']) && isset($row[$cols['via']])) {
                    $v = mb_strtolower(trim((string)$row[$cols['via']]));
                    $m->via = str_contains($v, 'bsi') ? 'bank_bsi' : (str_contains($v, 'sulut') ? 'bank_sulutgo' : (str_contains($v, 'bri') ? 'bank_bri' : 'tunai'));
                }

                if (isset($cols['nominal_terakhir']) && isset($row[$cols['nominal_terakhir']])) {
                    $nom = $this->parseNominalFlexible($row[$cols['nominal_terakhir']]);
                    if ($nom > 0) $m->nominal_terakhir = $nom;
                }

                if (isset($cols['keterangan']) && isset($row[$cols['keterangan']])) {
                    $m->keterangan = trim((string)$row[$cols['keterangan']]);
                }

                $m->sumber_data = $m->sumber_data ?: 'manual';
                $m->save();
                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan baris data muzaki yang valid di dalam berkas.']);
        }

        return redirect()->route('bidang1.muzaki.index')->with('success', "Sebanyak {$imported} data muzaki berhasil diimpor secara fleksibel.");
    }

    /**
     * Impor Fleksibel Perencanaan & Laporan B1
     */
    private function importFlexiblePerencanaan(Request $request, array $rows)
    {
        $fieldAliases = [
            'tahun'              => ['tahun', 'thn', 'year', 'periode', 'tahun_anggaran'],
            'judul_dokumen'      => ['judul_dokumen', 'judul', 'nama_dokumen', 'dokumen', 'nama_rencana', 'program', 'kegiatan', 'rencana'],
            'target_pengumpulan' => ['target_pengumpulan', 'target', 'nominal_target', 'target_zis', 'target_rp', 'jumlah_target', 'nominal', 'rupiah', 'rp'],
            'keterangan'         => ['keterangan', 'ket', 'catatan', 'uraian'],
        ];

        [$hdrIdx, $cols] = $this->detectHeaderRow($rows, $fieldAliases);
        $dataRows = array_slice($rows, $hdrIdx + 1);
        $imported = 0;

        DB::transaction(function () use ($dataRows, $cols, $request, &$imported) {
            foreach ($dataRows as $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $thn = isset($cols['tahun']) && isset($row[$cols['tahun']]) ? (int)$row[$cols['tahun']] : (int)date('Y');
                if ($thn < 2000 || $thn > 2100) $thn = (int)date('Y');

                $judul = isset($cols['judul_dokumen']) && isset($row[$cols['judul_dokumen']]) ? trim((string)$row[$cols['judul_dokumen']]) : null;
                if (!$judul || is_numeric($judul)) {
                    foreach ($row as $cell) {
                        $s = trim((string)$cell);
                        if (strlen($s) > 3 && !is_numeric($s)) {
                            $judul = $s;
                            break;
                        }
                    }
                }
                if (!$judul) continue;

                $target = isset($cols['target_pengumpulan']) ? $this->parseNominalFlexible($row[$cols['target_pengumpulan']] ?? 0) : 0;
                $ket = isset($cols['keterangan']) && isset($row[$cols['keterangan']]) ? trim((string)$row[$cols['keterangan']]) : null;

                ArsipPerencanaanBidang1::create([
                    'tahun'              => $thn,
                    'judul_dokumen'      => $judul,
                    'target_pengumpulan' => $target,
                    'keterangan'         => $ket,
                    'created_by'         => $request->user()->id,
                ]);
                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan baris perencanaan yang valid di dalam berkas.']);
        }

        return redirect()->route('bidang1.perencanaan.index')->with('success', "Sebanyak {$imported} arsip perencanaan berhasil diimpor.");
    }

    /**
     * Impor Fleksibel Kas & Bank Amil
     */
    private function importFlexibleAmil(Request $request, array $rows)
    {
        $fieldAliases = [
            'tanggal'         => ['tanggal', 'tgl', 'date', 'waktu'],
            'nomor_bukti'     => ['nomor_bukti', 'no_bukti', 'bukti', 'kode', 'no_transaksi'],
            'keterangan'      => ['keterangan', 'ket', 'uraian', 'perihal', 'deskripsi'],
            'akun'            => ['akun', 'nama_akun', 'kode_akun', 'rekening', 'pos_anggaran', 'pos'],
            'jenis_transaksi' => ['jenis_transaksi', 'jenis', 'tipe', 'mutasi', 'arus'],
            'nominal'         => ['nominal', 'jumlah', 'nilai', 'total', 'rp'],
            'debit'           => ['debit', 'debet', 'masuk', 'penerimaan'],
            'kredit'          => ['kredit', 'keluar', 'pengeluaran'],
            'kode_rkat'       => ['kode_rkat', 'rkat', 'kode_anggaran'],
        ];

        [$hdrIdx, $cols] = $this->detectHeaderRow($rows, $fieldAliases);
        $dataRows = array_slice($rows, $hdrIdx + 1);
        $allAkuns = MasterAkunAmil::all();
        if ($allAkuns->isEmpty()) {
            throw ValidationException::withMessages(['excel' => 'Belum ada Master Akun Amil. Tambahkan rekening/akun amil terlebih dahulu sebelum mengimpor transaksi.']);
        }
        $defaultAkunId = $allAkuns->first()->id;
        $imported = 0;

        DB::transaction(function () use ($dataRows, $cols, $allAkuns, $defaultAkunId, $request, &$imported) {
            foreach ($dataRows as $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $tgl = isset($cols['tanggal']) && isset($row[$cols['tanggal']]) ? $this->parseTanggalFlexible($row[$cols['tanggal']]) : now()->toDateString();
                $ket = isset($cols['keterangan']) && isset($row[$cols['keterangan']]) ? trim((string)$row[$cols['keterangan']]) : 'Transaksi Amil';
                $noBukti = isset($cols['nomor_bukti']) && isset($row[$cols['nomor_bukti']]) ? trim((string)$row[$cols['nomor_bukti']]) : '';
                $deskripsi = $noBukti !== '' && !str_contains($ket, $noBukti) ? "[{$noBukti}] {$ket}" : $ket;

                $akunId = $defaultAkunId;
                if (isset($cols['akun']) && isset($row[$cols['akun']])) {
                    $rawAkun = trim((string)$row[$cols['akun']]);
                    if ($rawAkun !== '') {
                        $match = $allAkuns->first(fn($a) => mb_stripos($a->nama_akun, $rawAkun) !== false || $a->kode_akun === $rawAkun);
                        if ($match) $akunId = $match->id;
                    }
                }

                $valDebit = isset($cols['debit']) ? $this->parseNominalFlexible($row[$cols['debit']] ?? 0) : 0;
                $valKredit = isset($cols['kredit']) ? $this->parseNominalFlexible($row[$cols['kredit']] ?? 0) : 0;
                $valNominal = isset($cols['nominal']) ? $this->parseNominalFlexible($row[$cols['nominal']] ?? 0) : 0;

                $jenis = 'kredit';
                $nom = 0;

                if ($valDebit > 0 && $valKredit == 0) {
                    $jenis = 'debit';
                    $nom = $valDebit;
                } elseif ($valKredit > 0 && $valDebit == 0) {
                    $jenis = 'kredit';
                    $nom = $valKredit;
                } elseif ($valNominal > 0) {
                    $nom = $valNominal;
                    if (isset($cols['jenis_transaksi']) && isset($row[$cols['jenis_transaksi']])) {
                        $jVal = mb_strtolower(trim((string)$row[$cols['jenis_transaksi']]));
                        $jenis = (str_contains($jVal, 'masuk') || str_contains($jVal, 'debit') || str_contains($jVal, 'debet')) ? 'debit' : 'kredit';
                    }
                }

                if ($nom <= 0) continue;

                $kodeRkat = isset($cols['kode_rkat']) && isset($row[$cols['kode_rkat']]) ? trim((string)$row[$cols['kode_rkat']]) : null;

                TransaksiAmil::create([
                    'master_akun_amil_id' => $akunId,
                    'tanggal'             => $tgl ?: now()->toDateString(),
                    'jenis_transaksi'     => $jenis,
                    'nominal'             => $nom,
                    'deskripsi'           => $deskripsi,
                    'kode_rkat'           => $kodeRkat ?: null,
                    'created_by'          => $request->user()->id,
                ]);

                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan transaksi amil yang valid di dalam berkas.']);
        }

        return redirect()->route('bidang3.amil.index')->with('success', "Sebanyak {$imported} transaksi kas amil berhasil diimpor.");
    }

    /**
     * Impor Fleksibel Master Rekening / Akun Amil
     */
    private function importFlexibleAkunAmil(Request $request, array $rows)
    {
        $fieldAliases = [
            'kode_akun'      => ['kode_akun', 'kode', 'no_akun', 'nomor_akun'],
            'nama_akun'      => ['nama_akun', 'nama', 'akun', 'pos'],
            'nomor_rekening' => ['nomor_rekening', 'no_rekening', 'rekening', 'no_rek'],
            'atas_nama'      => ['atas_nama', 'pemilik'],
            'kategori'       => ['kategori', 'jenis', 'tipe'],
            'saldo_awal'     => ['saldo_awal', 'saldo', 'nominal'],
        ];

        [$hdrIdx, $cols] = $this->detectHeaderRow($rows, $fieldAliases);
        $dataRows = array_slice($rows, $hdrIdx + 1);
        $imported = 0;

        DB::transaction(function () use ($dataRows, $cols, &$imported) {
            foreach ($dataRows as $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $kode = isset($cols['kode_akun']) && isset($row[$cols['kode_akun']]) ? trim((string)$row[$cols['kode_akun']]) : null;
                $nama = isset($cols['nama_akun']) && isset($row[$cols['nama_akun']]) ? trim((string)$row[$cols['nama_akun']]) : null;
                if (!$nama && !$kode) continue;

                $kode = $kode ?: 'AK-' . strtoupper(bin2hex(random_bytes(4)));
                $nama = $nama ?: 'Rekening Kas Amil';
                $saldo = isset($cols['saldo_awal']) ? $this->parseNominalFlexible($row[$cols['saldo_awal']] ?? 0) : 0;
                $noRek = isset($cols['nomor_rekening']) && isset($row[$cols['nomor_rekening']])
                    ? trim((string) $row[$cols['nomor_rekening']])
                    : null;

                MasterAkunAmil::updateOrCreate(
                    ['kode_akun' => $kode],
                    [
                        'nama_akun'      => $nama,
                        'nomor_rekening' => $noRek !== '' ? $noRek : null,
                        'saldo_awal'     => $saldo,
                        'is_active'      => true,
                    ]
                );
                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan data akun amil yang valid di dalam berkas.']);
        }

        return redirect()->route('bidang3.amil.index')->with('success', "Sebanyak {$imported} rekening/akun amil berhasil diimpor.");
    }

    /**
     * Impor Fleksibel Rencana Kerja & Anggaran Tahunan (RKAT)
     */
    private function importFlexibleRkat(Request $request, array $rows)
    {
        $fieldAliases = [
            'tahun'                => ['tahun', 'thn', 'year'],
            'target_zakat_maal'    => ['target_zakat_maal', 'zakat_maal', 'maal'],
            'target_infak_sedekah' => ['target_infak_sedekah', 'infak_sedekah', 'infak'],
            'target_infak_terikat' => ['target_infak_terikat', 'infak_terikat', 'dsar'],
            'target_zakat_fitrah'  => ['target_zakat_fitrah', 'zakat_fitrah', 'fitrah'],
            'target_kemanusiaan'   => ['target_kemanusiaan', 'kemanusiaan'],
            'target_pendidikan'    => ['target_pendidikan', 'pendidikan'],
            'target_kesehatan'     => ['target_kesehatan', 'kesehatan'],
            'target_ekonomi'       => ['target_ekonomi', 'ekonomi'],
            'target_dakwah'        => ['target_dakwah', 'dakwah'],
            'target_amil'          => ['target_amil', 'amil', 'operasional'],
        ];

        [$hdrIdx, $cols] = $this->detectHeaderRow($rows, $fieldAliases);
        $dataRows = array_slice($rows, $hdrIdx + 1);
        $imported = 0;

        DB::transaction(function () use ($dataRows, $cols, &$imported) {
            foreach ($dataRows as $row) {
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) continue;
                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (str_starts_with($rowText, 'total') || str_starts_with($rowText, 'jumlah')) continue;

                $thn = isset($cols['tahun']) && isset($row[$cols['tahun']]) ? (int)$row[$cols['tahun']] : (int)date('Y');
                if ($thn < 2000 || $thn > 2100) continue;

                $data = ['tahun' => $thn];
                foreach ([
                    'target_zakat_maal', 'target_infak_sedekah', 'target_infak_terikat', 'target_zakat_fitrah',
                    'target_kemanusiaan', 'target_pendidikan', 'target_kesehatan', 'target_ekonomi',
                    'target_dakwah', 'target_amil'
                ] as $f) {
                    if (isset($cols[$f])) {
                        $data[$f] = $this->parseNominalFlexible($row[$cols[$f]] ?? 0);
                    }
                }

                RkatTarget::updateOrCreate(['tahun' => $thn], $data);
                $imported++;
            }
        });

        if ($imported === 0) {
            throw ValidationException::withMessages(['excel' => 'Tidak ditemukan baris data target RKAT yang valid di dalam berkas.']);
        }

        return redirect()->route('bidang3.rkat.index')->with('success', "Target RKAT berhasil diimpor.");
    }

    private function parseTanggalFlexible($val): ?string
    {
        return IndonesianParser::date($val);
    }

    private function parseNominalFlexible($val): float
    {
        return IndonesianParser::number($val);
    }

    public function word(Request $request, string $resource, int $id)
    {
        $record = $this->wordRecord($request, $resource, $id);
        $files = ArsipLampiranFile::where('parent_type', 'word_'.$resource)->where('parent_id', $id)->orderByDesc('created_at')->get();
        return view('shared.word', compact('resource', 'record', 'files'));
    }

    public function uploadWord(Request $request, string $resource, int $id)
    {
        $this->wordRecord($request, $resource, $id, true);
        $request->validate(['word' => 'required|file|mimes:doc,docx|max:15360']);
        $file = $request->file('word');
        ArsipLampiranFile::create([
            'parent_type' => 'word_'.$resource,
            'parent_id' => $id,
            'file_path' => $file->store('arsip/word'),
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => $request->user()->id,
            'created_at' => now(),
        ]);
        return back()->with('success', 'Dokumen Word tersimpan.');
    }

    public function downloadWord(Request $request, string $resource, int $id, ArsipLampiranFile $file)
    {
        $this->wordRecord($request, $resource, $id);
        abort_unless($file->parent_type === 'word_'.$resource && (int) $file->parent_id === $id, 404);
        return Storage::download($file->file_path, $file->file_name);
    }

    private function wordRecord(Request $request, string $resource, int $id, bool $write = false): object
    {
        if (in_array($resource, ['report-asnaf', 'report-program', 'report-infak', 'report-laporan'], true)) {
            abort_unless($id >= 202000 && $id <= 999912 && $id % 100 <= 12, 404);
            abort_unless($request->user()->is_active && ($write ? $request->user()->canEditBidang('3') : $request->user()->canAccessBidang('3')), 403);
            return (object) ['id' => $id];
        }
        [$model] = $this->table($request, $resource, $write);
        return $model::findOrFail($id);
    }
}
