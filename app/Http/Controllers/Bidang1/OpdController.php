<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanOpd;
use App\Models\Opd;
use App\Models\Muzaki;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OpdController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $opdId = $request->get('opd_id');

        $query = PenerimaanOpd::with('opd', 'creator')->where('tahun', $tahun);

        if ($bulan) {
            $query->where('bulan', $bulan);
        }

        if ($opdId) {
            $query->where('opd_id', $opdId);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nama_pegawai', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%")
                  ->orWhereHas('opd', function($oq) use ($s) {
                      $oq->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%");
                  });
            });
        }

        $potongans = $query->latest('tanggal_setor')->paginate(15)->withQueryString();
        $opds = Opd::orderBy('name')->get();

        $totalGaji = (float) (clone $query)->sum('penghasilan_kotor');
        $totalZakat = (float) (clone $query)->sum('potongan_zakat');
        $totalInfak = (float) (clone $query)->sum('potongan_infak');
        $grandTotal = (float) (clone $query)->sum('total_potongan');

        return view('bidang1.opd.index', compact(
            'potongans',
            'opds',
            'tahun',
            'bulan',
            'opdId',
            'totalGaji',
            'totalZakat',
            'totalInfak',
            'grandTotal'
        ));
    }

    public function create()
    {
        $opds = Opd::orderBy('name')->get();
        return view('bidang1.opd.create', compact('opds'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'opd_id' => 'required|exists:opd,id',
            'tanggal_setor' => 'required|date',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2035',
            'nama_pegawai' => 'nullable|string|max:255',
            'penghasilan_kotor' => 'required|numeric|min:0',
            'potongan_zakat' => 'required|numeric|min:0',
            'potongan_infak' => 'required|numeric|min:0',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'keterangan' => 'nullable|string',
        ]);

        $data['total_potongan'] = $data['potongan_zakat'] + $data['potongan_infak'];
        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'OPD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang1/opd', $filename, 'public');
        }

        $potongan = PenerimaanOpd::create($data);
        $this->syncToMuzaki($potongan);

        $opdName = Opd::find($data['opd_id'])?->name ?? 'OPD';

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $potongan->id,
            "Mencatat arsip potongan ZIS OPD {$opdName} (Bulan {$data['bulan']}/{$data['tahun']}) total Rp " . number_format($potongan->total_potongan, 0, ',', '.')
        );

        return redirect()->route('bidang1.opd.index')->with('success', 'Arsip potongan ZIS OPD berhasil disimpan dan otomatis masuk ke Master Muzaki.');
    }

    public function edit(PenerimaanOpd $opd)
    {
        $potongan = $opd;
        $opds = Opd::orderBy('name')->get();
        return view('bidang1.opd.edit', compact('potongan', 'opds'));
    }

    public function update(Request $request, PenerimaanOpd $opd)
    {
        $potongan = $opd;
        $data = $request->validate([
            'opd_id' => 'required|exists:opd,id',
            'tanggal_setor' => 'required|date',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2035',
            'nama_pegawai' => 'nullable|string|max:255',
            'penghasilan_kotor' => 'required|numeric|min:0',
            'potongan_zakat' => 'required|numeric|min:0',
            'potongan_infak' => 'required|numeric|min:0',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'keterangan' => 'nullable|string',
        ]);

        $data['total_potongan'] = $data['potongan_zakat'] + $data['potongan_infak'];

        if ($request->hasFile('file_bukti')) {
            if ($potongan->file_bukti && Storage::disk('public')->exists($potongan->file_bukti)) {
                Storage::disk('public')->delete($potongan->file_bukti);
            }
            $file = $request->file('file_bukti');
            $filename = 'OPD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang1/opd', $filename, 'public');
        }

        $potongan->update($data);
        $this->syncToMuzaki($potongan);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $potongan->id,
            "Memperbarui arsip potongan ZIS OPD {$potongan->opd?->name} total Rp " . number_format($potongan->total_potongan, 0, ',', '.')
        );

        return redirect()->route('bidang1.opd.index')->with('success', 'Arsip potongan ZIS OPD berhasil diperbarui.');
    }

    public function destroy(PenerimaanOpd $opd)
    {
        $potongan = $opd;
        $namaOpd = $potongan->opd?->name ?? 'OPD';

        if ($potongan->file_bukti && Storage::disk('public')->exists($potongan->file_bukti)) {
            Storage::disk('public')->delete($potongan->file_bukti);
        }

        $potongan->delete();

        ActivityLog::record(
            'delete',
            'bidang_1',
            (string) $potongan->id,
            "Menghapus arsip potongan ZIS OPD {$namaOpd}"
        );

        return redirect()->route('bidang1.opd.index')->with('success', 'Arsip potongan ZIS OPD berhasil dihapus.');
    }

    /**
     * Impor Fleksibel Excel/CSV Potongan ZIS OPD Pemkot Gorontalo
     */
    public function importFlexible(Request $request)
    {
        $request->validate([
            'excel'  => 'required|file|max:15360',
            'opd_id' => 'nullable|exists:opd,id',
            'bulan'  => 'nullable|integer|min:1|max:12',
            'tahun'  => 'nullable|integer|min:2020|max:2035',
        ], [
            'excel.required' => 'Silakan pilih berkas Excel atau CSV terlebih dahulu.',
            'excel.file'     => 'Berkas yang diunggah tidak valid.',
            'excel.max'      => 'Ukuran berkas maksimal adalah 15 MB.',
        ]);

        $file = $request->file('excel');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            throw ValidationException::withMessages([
                'excel' => 'Format berkas tidak didukung. Harap gunakan berkas .xlsx, .xls, atau .csv.'
            ]);
        }

        $path = $file->getRealPath();
        try {
            $rows = Xlsx::read($path);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'excel' => 'Gagal membaca berkas Excel: ' . $e->getMessage()
            ]);
        }

        if (empty($rows) || count($rows) < 2) {
            throw ValidationException::withMessages([
                'excel' => 'Berkas Excel kosong atau tidak memiliki data yang cukup untuk diimpor.'
            ]);
        }

        $imported = $this->parseOpdRows(
            $rows,
            (int) auth()->id(),
            $request->filled('opd_id') ? (int) $request->opd_id : null,
            $request->filled('bulan') ? (int) $request->bulan : null,
            $request->filled('tahun') ? (int) $request->tahun : null
        );

        if ($imported === 0) {
            throw ValidationException::withMessages([
                'excel' => 'Tidak ada baris data valid yang berhasil diimpor dari berkas Excel tersebut.'
            ]);
        }

        ActivityLog::record(
            'import',
            'bidang_1',
            null,
            "Impor fleksibel {$imported} data potongan ZIS OPD via Excel"
        );

        return redirect()->route('bidang1.opd.index')->with('success', "Data Excel berhasil diimpor! Sebanyak {$imported} arsip potongan ZIS OPD tersimpan dan otomatis masuk ke Master Muzaki.");
    }

    /**
     * Parser Baris Excel OPD Cerdas & Fleksibel
     */
    public function parseOpdRows(array $rows, int $userId, ?int $defaultOpdId = null, ?int $defaultBulan = null, ?int $defaultTahun = null): int
    {
        // Aliases kamus kolom
        $fieldAliases = [
            'nama_pegawai'      => ['nama_pegawai', 'nama', 'pegawai', 'nama_asn', 'asn', 'muzaki', 'nama_lengkap', 'nama_mustahik', 'nama_karyawan', 'nama_pejabat', 'pembayar'],
            'opd'               => ['opd', 'nama_opd', 'instansi', 'dinas', 'badan', 'kantor', 'skpd', 'unit_kerja', 'lembaga', 'unit'],
            'nip'               => ['nip', 'nomor_induk', 'nik', 'nrp', 'id_pegawai'],
            'penghasilan_kotor' => ['penghasilan_kotor', 'gaji_kotor', 'gaji', 'penghasilan', 'tpp', 'bruto', 'total_gaji', 'gaji_pokok', 'pendapatan', 'jml_gaji', 'gaji_tpp'],
            'potongan_zakat'    => ['potongan_zakat', 'zakat', 'zakat_profesi', 'zakat_pendapatan', 'pot_zakat', 'zakat_25', 'jml_zakat', 'nilai_zakat', 'zakat_tpp'],
            'potongan_infak'    => ['potongan_infak', 'infak', 'infaq', 'sedekah', 'pot_infak', 'pot_infaq', 'infak_sedekah', 'jml_infak', 'nilai_infak'],
            'total_potongan'    => ['total_potongan', 'total_zis', 'total', 'jumlah_potongan', 'jumlah_zis', 'grand_total', 'jml_potongan', 'total_setor', 'jumlah'],
            'tanggal_setor'     => ['tanggal_setor', 'tanggal', 'tgl', 'tgl_setor', 'date', 'waktu'],
            'bulan'             => ['bulan', 'bln', 'month'],
            'tahun'             => ['tahun', 'thn', 'year'],
            'keterangan'        => ['keterangan', 'ket', 'catatan', 'uraian', 'jabatan', 'golongan', 'pangkat'],
        ];

        // 1. Deteksi Baris Header Otomatis (Scan 25 baris pertama)
        $bestHeaderRowIndex = null;
        $bestColIdx = [];
        $maxScore = -1;

        $searchLimit = min(25, count($rows));
        for ($r = 0; $r < $searchLimit; $r++) {
            $currentRow = $rows[$r] ?? [];
            if (empty($currentRow)) continue;

            $normalizedRow = [];
            $nonEmpty = 0;
            foreach ($currentRow as $idx => $cell) {
                $val = mb_strtolower(trim((string) $cell));
                $val = preg_replace('/\s+/', '_', $val);
                $val = preg_replace('/[^a-z0-9_]/', '', $val);
                $normalizedRow[$idx] = $val;
                if ($val !== '') $nonEmpty++;
            }
            if ($nonEmpty === 0) continue;

            $matched = [];
            $score = 0;
            foreach ($fieldAliases as $field => $aliases) {
                foreach ($normalizedRow as $idx => $val) {
                    if ($val !== '' && in_array($val, $aliases, true)) {
                        $matched[$field] = $idx;
                        $score += 1.0;
                        break;
                    }
                }
            }

            // Periksa juga baris di bawahnya jika merupakan multi-row header
            if (isset($rows[$r + 1])) {
                foreach ($rows[$r + 1] as $idx => $cell) {
                    $subVal = mb_strtolower(trim((string) $cell));
                    $subVal = preg_replace('/\s+/', '_', $subVal);
                    $subVal = preg_replace('/[^a-z0-9_]/', '', $subVal);
                    if ($subVal !== '') {
                        foreach ($fieldAliases as $field => $aliases) {
                            if (!isset($matched[$field]) && in_array($subVal, $aliases, true)) {
                                $matched[$field] = $idx;
                                $score += 0.8;
                            }
                        }
                    }
                }
            }

            if ($score > $maxScore) {
                $maxScore = $score;
                $bestHeaderRowIndex = $r;
                $bestColIdx = $matched;
            }
        }

        if ($bestHeaderRowIndex === null || $maxScore < 1) {
            $bestHeaderRowIndex = 0;
        }

        // Fuzzy fallback jika kolom nama atau zakat belum terpetakan
        $headerRow = $rows[$bestHeaderRowIndex] ?? [];
        foreach ($headerRow as $idx => $cell) {
            $clean = mb_strtolower(trim((string)$cell));
            if (!isset($bestColIdx['nama_pegawai']) && (str_contains($clean, 'nama') || str_contains($clean, 'pegawai') || str_contains($clean, 'asn'))) {
                $bestColIdx['nama_pegawai'] = $idx;
            }
            if (!isset($bestColIdx['potongan_zakat']) && (str_contains($clean, 'zakat') || str_contains($clean, '2.5') || str_contains($clean, '2,5'))) {
                $bestColIdx['potongan_zakat'] = $idx;
            }
            if (!isset($bestColIdx['potongan_infak']) && (str_contains($clean, 'infak') || str_contains($clean, 'infaq') || str_contains($clean, 'sedekah'))) {
                $bestColIdx['potongan_infak'] = $idx;
            }
            if (!isset($bestColIdx['total_potongan']) && (str_contains($clean, 'total') || str_contains($clean, 'jumlah'))) {
                $bestColIdx['total_potongan'] = $idx;
            }
            if (!isset($bestColIdx['penghasilan_kotor']) && (str_contains($clean, 'gaji') || str_contains($clean, 'kotor') || str_contains($clean, 'tpp') || str_contains($clean, 'bruto'))) {
                $bestColIdx['penghasilan_kotor'] = $idx;
            }
            if (!isset($bestColIdx['opd']) && (str_contains($clean, 'opd') || str_contains($clean, 'dinas') || str_contains($clean, 'instansi') || str_contains($clean, 'skpd'))) {
                $bestColIdx['opd'] = $idx;
            }
        }

        // Cari default OPD jika belum ada
        if (!$defaultOpdId) {
            $firstOpd = Opd::first();
            $defaultOpdId = $firstOpd ? $firstOpd->id : Opd::create(['name' => 'Setda Kota Gorontalo', 'code' => 'SETDA'])->id;
        }

        $startIdx = $bestHeaderRowIndex + 1;
        // Lewati sub-header jika ada
        if (isset($rows[$startIdx])) {
            $subCount = 0;
            foreach ($rows[$startIdx] as $c) {
                $s = mb_strtolower(trim((string)$c));
                if (in_array($s, ['zakat', 'infak', 'total', 'rp', 'gaji', '1', '2', '3', '4', '5'])) {
                    $subCount++;
                }
            }
            if ($subCount >= 2) {
                $startIdx++;
            }
        }

        $dataRows = array_slice($rows, $startIdx);
        $imported = 0;

        DB::transaction(function () use ($dataRows, $bestColIdx, $userId, $defaultOpdId, $defaultBulan, $defaultTahun, &$imported) {
            $allOpds = Opd::all();

            foreach ($dataRows as $row) {
                // Lewati baris kosong
                if (!array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '')) {
                    continue;
                }

                $rowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (
                    str_starts_with($rowText, 'total') ||
                    str_starts_with($rowText, 'jumlah') ||
                    str_starts_with($rowText, 'grand total') ||
                    str_starts_with($rowText, 'subtotal') ||
                    str_contains($rowText, 'mengetahui') ||
                    str_contains($rowText, 'bendahara') ||
                    str_contains($rowText, 'kepala dinas') ||
                    str_contains($rowText, 'nip.')
                ) {
                    continue;
                }

                // 1. Nama Pegawai
                $namaPegawai = null;
                if (isset($bestColIdx['nama_pegawai']) && isset($row[$bestColIdx['nama_pegawai']])) {
                    $namaPegawai = trim((string)$row[$bestColIdx['nama_pegawai']]);
                }
                if (!$namaPegawai || is_numeric($namaPegawai)) {
                    // Cari string non-angka pertama
                    foreach ($row as $cell) {
                        $s = trim((string)$cell);
                        if (strlen($s) > 2 && !is_numeric($s) && !preg_match('/^[0-9\.\-\/]+$/', $s)) {
                            $namaPegawai = $s;
                            break;
                        }
                    }
                }

                // 2. OPD
                $opdId = $defaultOpdId;
                if (isset($bestColIdx['opd']) && isset($row[$bestColIdx['opd']])) {
                    $rawOpd = trim((string)$row[$bestColIdx['opd']]);
                    if ($rawOpd !== '') {
                        $matchedOpd = $allOpds->first(function ($o) use ($rawOpd) {
                            return mb_stripos($o->name, $rawOpd) !== false || mb_stripos($rawOpd, $o->name) !== false || (string)$o->code === $rawOpd;
                        });
                        if ($matchedOpd) {
                            $opdId = $matchedOpd->id;
                        } else {
                            $newOpd = Opd::create(['name' => $rawOpd, 'code' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $rawOpd), 0, 8))]);
                            $opdId = $newOpd->id;
                            $allOpds->push($newOpd);
                        }
                    }
                }

                // 3. Tanggal, Bulan, Tahun
                $tanggalSetor = null;
                if (isset($bestColIdx['tanggal_setor']) && isset($row[$bestColIdx['tanggal_setor']])) {
                    $tanggalSetor = $this->parseTanggal($row[$bestColIdx['tanggal_setor']]);
                }
                if (!$tanggalSetor) {
                    $tanggalSetor = now()->toDateString();
                }

                $bulan = $defaultBulan ?: (int) date('m', strtotime($tanggalSetor));
                $tahun = $defaultTahun ?: (int) date('Y', strtotime($tanggalSetor));

                if (isset($bestColIdx['bulan']) && isset($row[$bestColIdx['bulan']])) {
                    $bVal = (int) $row[$bestColIdx['bulan']];
                    if ($bVal >= 1 && $bVal <= 12) $bulan = $bVal;
                }
                if (isset($bestColIdx['tahun']) && isset($row[$bestColIdx['tahun']])) {
                    $tVal = (int) $row[$bestColIdx['tahun']];
                    if ($tVal >= 2000 && $tVal <= 2100) $tahun = $tVal;
                }

                // 4. Nominal
                $gaji = isset($bestColIdx['penghasilan_kotor']) ? $this->parseNominal($row[$bestColIdx['penghasilan_kotor']] ?? 0) : 0;
                $zakat = isset($bestColIdx['potongan_zakat']) ? $this->parseNominal($row[$bestColIdx['potongan_zakat']] ?? 0) : 0;
                $infak = isset($bestColIdx['potongan_infak']) ? $this->parseNominal($row[$bestColIdx['potongan_infak']] ?? 0) : 0;
                $total = isset($bestColIdx['total_potongan']) ? $this->parseNominal($row[$bestColIdx['total_potongan']] ?? 0) : 0;

                if ($total == 0 && ($zakat > 0 || $infak > 0)) {
                    $total = $zakat + $infak;
                }
                if ($total > 0 && $zakat == 0 && $infak == 0) {
                    $zakat = $total; // Default ke zakat profesi
                }
                if ($gaji == 0 && $zakat > 0) {
                    $gaji = $zakat * 40; // Estimasi 2.5% jika tidak ada kolom gaji
                }

                if ($total <= 0 && $gaji <= 0 && empty($namaPegawai)) {
                    continue;
                }

                $keterangan = null;
                if (isset($bestColIdx['keterangan']) && isset($row[$bestColIdx['keterangan']])) {
                    $keterangan = trim((string)$row[$bestColIdx['keterangan']]);
                }

                // Simpan ke penerimaan_opd
                $potongan = PenerimaanOpd::create([
                    'opd_id'            => $opdId,
                    'tanggal_setor'     => $tanggalSetor,
                    'bulan'             => $bulan,
                    'tahun'             => $tahun,
                    'nama_pegawai'      => $namaPegawai ?: 'Pegawai OPD',
                    'penghasilan_kotor' => $gaji,
                    'potongan_zakat'    => $zakat,
                    'potongan_infak'    => $infak,
                    'total_potongan'    => $total,
                    'keterangan'        => $keterangan ?: "Potongan ZIS Bulan {$bulan}/{$tahun}",
                    'created_by'        => $userId,
                ]);

                // Auto-sync ke Master Muzaki
                $this->syncToMuzaki($potongan);
                $imported++;
            }
        });

        return $imported;
    }

    /**
     * Sinkronisasi data OPD ke Master Muzaki
     */
    public function syncToMuzaki(PenerimaanOpd $potongan): void
    {
        $name = trim($potongan->nama_pegawai ?: ($potongan->opd?->name ?? 'Pegawai OPD'));
        if ($name === '' || is_numeric($name)) return;

        $muzaki = Muzaki::firstOrNew(['name' => $name]);
        $muzaki->opd_id = $potongan->opd_id;
        $muzaki->type = $potongan->nama_pegawai && $potongan->nama_pegawai !== 'Pegawai OPD' ? 'individu' : 'opd';
        $muzaki->kegiatan_rkat = 'opd';
        $muzaki->via = 'bank_sulutgo';
        $muzaki->nominal_terakhir = (float) $potongan->total_potongan;
        $muzaki->sumber_data = 'opd';
        $muzaki->keterangan = "Potongan ZIS " . ($potongan->opd?->name ?? 'OPD') . " Bulan " . $potongan->bulan . "/" . $potongan->tahun;
        $muzaki->address = $muzaki->address ?: 'Kota Gorontalo';
        $muzaki->save();
    }

    private function parseTanggal($val): ?string
    {
        if ($val === null || trim((string)$val) === '') return null;
        $str = trim((string)$val);

        if (is_numeric($str) && (float)$str > 20000 && (float)$str < 80000) {
            $unix = ((float)$str - 25569) * 86400;
            return date('Y-m-d', (int)$unix);
        }

        try {
            return Carbon::parse($str)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseNominal($val): float
    {
        if ($val === null || trim((string)$val) === '') return 0.0;
        $str = trim((string)$val);
        $clean = preg_replace('/[^\d,\.\-]/', '', $str);
        if ($clean === '' || $clean === '-') return 0.0;

        if (preg_match('/^-?\d{1,3}(\.\d{3})+(,\d+)?$/', $clean)) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
            return (float) $clean;
        }
        if (preg_match('/^-?\d{1,3}(,\d{3})+(\.\d+)?$/', $clean)) {
            $clean = str_replace(',', '', $clean);
            return (float) $clean;
        }
        if (substr_count($clean, ',') === 1 && substr_count($clean, '.') === 0) {
            $clean = str_replace(',', '.', $clean);
            return (float) $clean;
        }
        $clean = str_replace(',', '', $clean);
        return (float) $clean;
    }
}
