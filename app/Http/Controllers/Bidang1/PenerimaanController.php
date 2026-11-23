<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanPengumpulan;
use App\Models\Muzaki;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Support\Xlsx;
use Carbon\Carbon;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        $query = PenerimaanPengumpulan::with(['creator', 'konfirmasi.muzaki'])->whereYear('tanggal_penerimaan', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_penerimaan', $bulan);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_bukti', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $penerimaans = $query->latest('tanggal_penerimaan')->latest('id')->paginate(15)->withQueryString();

        // Totals for the filtered period
        $totalZakat = (float) (clone $query)->sum('jumlah_zakat');
        $totalInfak = (float) (clone $query)->sum('jumlah_infak');
        $totalInfakTerikat = (float) (clone $query)->sum('jumlah_infak_terikat');
        $grandTotal = (float) (clone $query)->sum('total_penerimaan');
        $totalMuzaki = (int) (clone $query)->sum('jumlah_muzaki');

        return view('bidang1.penerimaan.index', compact(
            'penerimaans',
            'tahun',
            'bulan',
            'totalZakat',
            'totalInfak',
            'totalInfakTerikat',
            'grandTotal',
            'totalMuzaki'
        ));
    }

    public function create()
    {
        return view('bidang1.penerimaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_bukti' => 'required|string|max:100|unique:penerimaan_pengumpulan,nomor_bukti',
            'keterangan' => 'required|string',
            'jumlah_zakat' => 'required|numeric|min:0',
            'jumlah_infak' => 'required|numeric|min:0',
            'jumlah_infak_terikat' => 'required|numeric|min:0',
            'jumlah_muzaki' => 'required|integer|min:1',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $validated['total_penerimaan'] = $validated['jumlah_zakat'] + $validated['jumlah_infak'] + $validated['jumlah_infak_terikat'];
        $validated['created_by'] = auth()->id();

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'ZIS_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $validated['file_bukti'] = $file->storeAs('arsip/bidang1/penerimaan', $filename, 'public');
        }

        $penerimaan = PenerimaanPengumpulan::create($validated);
        $this->syncToMuzaki($penerimaan);

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $penerimaan->id,
            "Menambahkan arsip penerimaan ZIS No. Bukti {$penerimaan->nomor_bukti} senilai Rp " . number_format($penerimaan->total_penerimaan, 0, ',', '.')
        );

        return redirect()->route('bidang1.penerimaan.index')->with('success', 'Arsip penerimaan ZIS berhasil disimpan.');
    }

    public function show(PenerimaanPengumpulan $penerimaan)
    {
        $penerimaan->load('creator', 'konfirmasi.muzaki');
        return view('bidang1.penerimaan.show', compact('penerimaan'));
    }

    public function edit(PenerimaanPengumpulan $penerimaan)
    {
        return view('bidang1.penerimaan.edit', compact('penerimaan'));
    }

    public function update(Request $request, PenerimaanPengumpulan $penerimaan)
    {
        $validated = $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_bukti' => 'required|string|max:100|unique:penerimaan_pengumpulan,nomor_bukti,' . $penerimaan->id,
            'keterangan' => 'required|string',
            'jumlah_zakat' => 'required|numeric|min:0',
            'jumlah_infak' => 'required|numeric|min:0',
            'jumlah_infak_terikat' => 'required|numeric|min:0',
            'jumlah_muzaki' => 'required|integer|min:1',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $validated['total_penerimaan'] = $validated['jumlah_zakat'] + $validated['jumlah_infak'] + $validated['jumlah_infak_terikat'];

        if ($request->hasFile('file_bukti')) {
            if ($penerimaan->file_bukti && Storage::disk('public')->exists($penerimaan->file_bukti)) {
                Storage::disk('public')->delete($penerimaan->file_bukti);
            }
            $file = $request->file('file_bukti');
            $filename = 'ZIS_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $validated['file_bukti'] = $file->storeAs('arsip/bidang1/penerimaan', $filename, 'public');
        }

        $penerimaan->update($validated);
        $this->syncToMuzaki($penerimaan);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $penerimaan->id,
            "Memperbarui arsip penerimaan ZIS No. Bukti {$penerimaan->nomor_bukti} senilai Rp " . number_format($penerimaan->total_penerimaan, 0, ',', '.')
        );

        return redirect()->route('bidang1.penerimaan.index')->with('success', 'Arsip penerimaan ZIS berhasil diperbarui.');
    }

    public function destroy(PenerimaanPengumpulan $penerimaan)
    {
        $nomor = $penerimaan->nomor_bukti;
        $total = $penerimaan->total_penerimaan;
        $id = (string) $penerimaan->id;

        if ($penerimaan->file_bukti && Storage::disk('public')->exists($penerimaan->file_bukti)) {
            Storage::disk('public')->delete($penerimaan->file_bukti);
        }

        $penerimaan->delete();

        ActivityLog::record(
            'delete',
            'bidang_1',
            $id,
            "Menghapus arsip penerimaan ZIS No. Bukti {$nomor} (Rp " . number_format($total, 0, ',', '.') . ")"
        );

        return redirect()->route('bidang1.penerimaan.index')->with('success', "Arsip penerimaan {$nomor} berhasil dihapus.");
    }

    public function print(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        $query = PenerimaanPengumpulan::with(['creator', 'konfirmasi.muzaki'])->whereYear('tanggal_penerimaan', $tahun);
        if ($bulan) {
            $query->whereMonth('tanggal_penerimaan', $bulan);
        }

        $penerimaans = $query->orderBy('tanggal_penerimaan')->get();
        $totalZakat = $penerimaans->sum('jumlah_zakat');
        $totalInfak = $penerimaans->sum('jumlah_infak');
        $totalInfakTerikat = $penerimaans->sum('jumlah_infak_terikat');
        $grandTotal = $penerimaans->sum('total_penerimaan');
        $totalMuzaki = $penerimaans->sum('jumlah_muzaki');

        ActivityLog::record('print', 'bidang_1', null, "Mencetak laporan rekapitulasi penerimaan bulanan ZIS Tahun {$tahun}");

        return view('bidang1.penerimaan.print', compact(
            'penerimaans',
            'tahun',
            'bulan',
            'totalZakat',
            'totalInfak',
            'totalInfakTerikat',
            'grandTotal',
            'totalMuzaki'
        ));
    }

    /**
     * Impor fleksibel dari Excel/CSV.
     * Menerima format bebas, mendeteksi baris header secara otomatis (melewati baris judul),
     * memetakan variasi nama kolom secara cerdas, dan menangani berbagai format tanggal serta nominal rupiah.
     */
    public function importFlexible(Request $request)
    {
        $request->validate([
            'excel' => 'required|file|max:15360',
        ], [
            'excel.required' => 'Silakan pilih berkas Excel atau CSV terlebih dahulu.',
            'excel.file'     => 'Berkas yang diunggah tidak valid.',
            'excel.max'      => 'Ukuran berkas maksimal adalah 15 MB.',
        ]);

        $file = $request->file('excel');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            throw ValidationException::withMessages([
                'excel' => 'Format berkas tidak didukung. Harap gunakan berkas berekstensi .xlsx, .xls, atau .csv.'
            ]);
        }

        $path = $file->getRealPath();
        try {
            $rows = Xlsx::read($path);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'excel' => 'Gagal membaca isi berkas Excel/CSV: ' . $e->getMessage()
            ]);
        }

        if (empty($rows) || count($rows) < 2) {
            throw ValidationException::withMessages([
                'excel' => 'Berkas Excel kosong atau tidak memiliki data yang cukup untuk diimpor.'
            ]);
        }

        // Kamus variasi alias header kolom Excel ke model fields
        $fieldAliases = [
            'tanggal_penerimaan'   => ['tanggal_penerimaan', 'tanggal', 'tgl_penerimaan', 'tgl', 'date', 'tgl_terima', 'tanggal_terima', 'waktu', 'tanggal_transaksi', 'tgl_transaksi', 'tgl_setor', 'tanggal_setor', 'tgl_penerima'],
            'nomor_bukti'          => ['nomor_bukti', 'no_bukti', 'bukti', 'no_kuitansi', 'nomor_kuitansi', 'kuitansi', 'kwitansi', 'no_kwitansi', 'nomor_kwitansi', 'no_transaksi', 'nomor_transaksi', 'kode', 'no_referensi', 'nobukti', 'nokuitansi', 'nokwitansi', 'no_bkt', 'bkt'],
            'keterangan'           => ['keterangan', 'ket', 'uraian', 'deskripsi', 'keterangan_penerimaan', 'nama_muzaki', 'muzaki', 'nama', 'perihal', 'sumber', 'sumber_dana', 'transaksi', 'uraian_penerimaan', 'donatur'],
            'jumlah_zakat'         => ['jumlah_zakat', 'zakat', 'jml_zakat', 'zakat_maal', 'zakat_profesi', 'zis_zakat', 'maal', 'zakat_fitrah', 'jmlh_zakat', 'nilai_zakat'],
            'jumlah_infak'         => ['jumlah_infak', 'infak', 'infaq', 'jml_infak', 'jml_infaq', 'sedekah', 'infak_sedekah', 'infaq_sedekah', 'infaq_shodaqoh', 'infak_shadaqah', 'shodaqoh', 'shadaqah', 'jmlh_infak'],
            'jumlah_infak_terikat' => ['jumlah_infak_terikat', 'infak_terikat', 'infaq_terikat', 'jml_infak_terikat', 'jml_infaq_terikat', 'infak_terikat_jml', 'terikat', 'dsar'],
            'jumlah_muzaki'        => ['jumlah_muzaki', 'muzaki', 'jml_muzaki', 'jumlah_muzzaki', 'jiwa', 'orang', 'donatur', 'jumlah_jiwa', 'jml_jiwa', 'jumlah_orang', 'pemberi', 'jumlah_donatur', 'total_muzaki'],
            'total_penerimaan'     => ['total_penerimaan', 'total', 'jumlah', 'grand_total', 'total_zis', 'jumlah_total', 'total_rp', 'subtotal', 'nominal', 'nilai', 'setoran'],
        ];

        // 1. Deteksi Baris Header Otomatis (Scan 20 baris pertama untuk melewati judul dokumen seperti "LAPORAN PENERIMAAN")
        $bestHeaderRowIndex = null;
        $bestColIdx = [];
        $bestHeaders = [];
        $maxScore = -1;

        $searchLimit = min(20, count($rows));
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
                if ($val !== '') {
                    $nonEmpty++;
                }
            }

            if ($nonEmpty === 0) continue;

            $matchedCols = [];
            $score = 0;
            foreach ($fieldAliases as $field => $aliases) {
                foreach ($normalizedRow as $idx => $hName) {
                    if ($hName !== '' && in_array($hName, $aliases, true)) {
                        $matchedCols[$field] = $idx;
                        $score += 1.0;
                        break;
                    }
                }
            }

            // Cek jika baris tepat di bawahnya adalah sub-header (misal Row 3: Penerimaan ZIS, Row 4: Zakat | Infak)
            if (isset($rows[$r + 1])) {
                foreach ($rows[$r + 1] as $idx => $cell) {
                    $subVal = mb_strtolower(trim((string) $cell));
                    $subVal = preg_replace('/\s+/', '_', $subVal);
                    $subVal = preg_replace('/[^a-z0-9_]/', '', $subVal);
                    if ($subVal !== '') {
                        foreach ($fieldAliases as $field => $aliases) {
                            if (!isset($matchedCols[$field]) && in_array($subVal, $aliases, true)) {
                                $matchedCols[$field] = $idx;
                                $score += 0.8;
                            }
                        }
                    }
                }
            }

            if ($score > $maxScore) {
                $maxScore = $score;
                $bestHeaderRowIndex = $r;
                $bestColIdx = $matchedCols;
                $bestHeaders = $normalizedRow;
            }
        }

        // Fallback jika tidak ada header yang cocok sama sekali
        if ($bestHeaderRowIndex === null || $maxScore < 1) {
            $bestHeaderRowIndex = 0;
            $bestHeaders = [];
            foreach (($rows[0] ?? []) as $idx => $cell) {
                $val = mb_strtolower(trim((string) $cell));
                $val = preg_replace('/\s+/', '_', $val);
                $val = preg_replace('/[^a-z0-9_]/', '', $val);
                $bestHeaders[$idx] = $val;
            }
        }

        // Fuzzy fallback untuk field wajib jika belum terpetakan langsung
        if (!isset($bestColIdx['tanggal_penerimaan'])) {
            foreach ($bestHeaders as $idx => $hName) {
                if (str_contains($hName, 'tgl') || str_contains($hName, 'tanggal') || str_contains($hName, 'date') || str_contains($hName, 'waktu')) {
                    $bestColIdx['tanggal_penerimaan'] = $idx;
                    break;
                }
            }
        }

        if (!isset($bestColIdx['keterangan'])) {
            foreach ($bestHeaders as $idx => $hName) {
                if (str_contains($hName, 'uraian') || str_contains($hName, 'ket') || str_contains($hName, 'deskripsi') || str_contains($hName, 'nama') || str_contains($hName, 'muzaki') || str_contains($hName, 'sumber')) {
                    $bestColIdx['keterangan'] = $idx;
                    break;
                }
            }
        }

        if (!isset($bestColIdx['nomor_bukti'])) {
            foreach ($bestHeaders as $idx => $hName) {
                if (str_contains($hName, 'bukti') || str_contains($hName, 'kuitansi') || str_contains($hName, 'kwitansi') || str_contains($hName, 'transaksi') || str_contains($hName, 'nomor') || str_contains($hName, 'kode')) {
                    $bestColIdx['nomor_bukti'] = $idx;
                    break;
                }
            }
        }

        // Ambil baris data setelah header (lewati baris sub-header jika terdeteksi)
        $startDataIndex = $bestHeaderRowIndex + 1;
        if (isset($rows[$startDataIndex])) {
            $isSubHeader = false;
            $subHeaderMatches = 0;
            foreach ($rows[$startDataIndex] as $cell) {
                $s = mb_strtolower(trim((string)$cell));
                $s = preg_replace('/[^a-z0-9]/', '', $s);
                if (in_array($s, ['zakat', 'infak', 'infaq', 'terikat', 'total', 'jumlah', 'rp', 'muzaki'])) {
                    $subHeaderMatches++;
                }
            }
            if ($subHeaderMatches >= 2) {
                $startDataIndex++;
            }
        }

        $dataRows = array_slice($rows, $startDataIndex);
        if (empty($dataRows)) {
            throw ValidationException::withMessages([
                'excel' => 'Tidak ada baris data transaksi yang ditemukan di bawah baris header.'
            ]);
        }

        $imported = 0;
        $skipped = 0;

        DB::transaction(function () use ($dataRows, $bestColIdx, $startDataIndex, $request, &$imported, &$skipped) {
            $imported = 0;
            $skipped = 0;
            $errors = [];

            foreach ($dataRows as $rowIndex => $row) {
                $rowNum = $startDataIndex + $rowIndex + 1; // Baris asli di Excel

                // Ambil nilai per kolom yang terpetakan
                $data = [];
                foreach ($bestColIdx as $field => $idx) {
                    $val = $row[$idx] ?? null;
                    $data[$field] = $val !== null && trim((string) $val) !== '' ? trim((string) $val) : null;
                }

                // Cek jika seluruh kolom kosong, lewati
                if (!array_filter($row, fn ($v) => $v !== null && trim((string)$v) !== '')) {
                    continue;
                }

                // Abaikan baris total / rekapitulasi di bawah tabel (misal "TOTAL", "JUMLAH", "GRAND TOTAL")
                $allRowText = mb_strtolower(implode(' ', array_filter(array_map('strval', $row))));
                if (
                    str_starts_with($allRowText, 'total') ||
                    str_starts_with($allRowText, 'jumlah') ||
                    str_starts_with($allRowText, 'subtotal') ||
                    str_starts_with($allRowText, 'grand total') ||
                    str_starts_with($allRowText, 'rekapitulasi') ||
                    str_contains($allRowText, 'mengetahui') ||
                    str_contains($allRowText, 'ketua baznas') ||
                    str_contains($allRowText, 'bendahara')
                ) {
                    continue;
                }

                try {
                    // 1. Parsing Tanggal
                    $rawDate = $data['tanggal_penerimaan'] ?? null;
                    if (!$rawDate) {
                        // Cari apakah ada cell lain di baris ini yang berformat tanggal
                        foreach ($row as $cell) {
                            $parsed = $this->parseTanggal($cell);
                            if ($parsed) {
                                $rawDate = $parsed;
                                break;
                            }
                        }
                    }
                    $tanggalPenerimaan = $this->parseTanggal($rawDate);

                    // 2. Parsing Keterangan / Uraian
                    $keterangan = $data['keterangan'] ?? null;
                    if (!$keterangan) {
                        // Ambil string terpanjang di baris ini sebagai keterangan
                        $candidateText = '';
                        foreach ($row as $cell) {
                            $strVal = trim((string)$cell);
                            if (strlen($strVal) > strlen($candidateText) && !is_numeric($strVal)) {
                                $candidateText = $strVal;
                            }
                        }
                        $keterangan = $candidateText ?: 'Penerimaan ZIS Bulanan';
                    }

                    // 3. Parsing Nominal (Zakat, Infak, Infak Terikat, Total)
                    $jumlahZakat = $this->parseNominal($data['jumlah_zakat'] ?? null);
                    $jumlahInfak = $this->parseNominal($data['jumlah_infak'] ?? null);
                    $jumlahInfakTerikat = $this->parseNominal($data['jumlah_infak_terikat'] ?? null);
                    $colTotal = $this->parseNominal($data['total_penerimaan'] ?? null);

                    // Jika rincian zakat/infak kosong tapi kolom total/jumlah terisi
                    if ($jumlahZakat == 0 && $jumlahInfak == 0 && $jumlahInfakTerikat == 0 && $colTotal > 0) {
                        $ketLower = mb_strtolower($keterangan);
                        if (str_contains($ketLower, 'zakat') || str_contains($ketLower, 'maal') || str_contains($ketLower, 'profesi')) {
                            $jumlahZakat = $colTotal;
                        } elseif (str_contains($ketLower, 'terikat')) {
                            $jumlahInfakTerikat = $colTotal;
                        } else {
                            $jumlahInfak = $colTotal;
                        }
                    }

                    $totalPenerimaan = $jumlahZakat + $jumlahInfak + $jumlahInfakTerikat;
                    if ($totalPenerimaan == 0 && $colTotal > 0) {
                        $totalPenerimaan = $colTotal;
                        $jumlahInfak = $colTotal;
                    }

                    // Jika baris tidak memiliki tanggal dan tidak ada nominal sama sekali, lewati
                    if ($totalPenerimaan <= 0 && empty($data['tanggal_penerimaan'])) {
                        $skipped++;
                        continue;
                    }

                    // 4. Parsing Jumlah Muzaki
                    $jumlahMuzaki = isset($data['jumlah_muzaki']) ? (int) $data['jumlah_muzaki'] : 1;
                    if ($jumlahMuzaki < 1) {
                        $jumlahMuzaki = 1;
                    }

                    // 5. Parsing Nomor Bukti
                    $nomorBukti = trim((string)($data['nomor_bukti'] ?? ''));
                    if (empty($nomorBukti) || is_numeric($nomorBukti) && (int)$nomorBukti == ($rowIndex + 1)) {
                        // Jika kolom nomor bukti kosong atau hanya nomor urut (1, 2, 3...), buat nomor bukti rapi otomatis
                        $cleanDateStr = str_replace('-', '', $tanggalPenerimaan);
                        $nomorBukti = 'BKT-' . $cleanDateStr . '-' . sprintf('%03d', ($imported + 1));
                    }

                    // Cek jika nomor bukti sudah ada di database, buat unik secara otomatis agar tidak gagal
                    if (PenerimaanPengumpulan::where('nomor_bukti', $nomorBukti)->exists()) {
                        $baseNomor = $nomorBukti;
                        $suffix = 1;
                        while (PenerimaanPengumpulan::where('nomor_bukti', $nomorBukti)->exists()) {
                            $nomorBukti = $baseNomor . '-' . $suffix;
                            $suffix++;
                        }
                    }

                    // Buat Record Penerimaan
                    $recordPenerimaan = PenerimaanPengumpulan::create([
                        'tanggal_penerimaan'   => $tanggalPenerimaan,
                        'nomor_bukti'          => $nomorBukti,
                        'keterangan'           => $keterangan,
                        'jumlah_zakat'         => $jumlahZakat,
                        'jumlah_infak'         => $jumlahInfak,
                        'jumlah_infak_terikat' => $jumlahInfakTerikat,
                        'total_penerimaan'     => $totalPenerimaan,
                        'jumlah_muzaki'        => $jumlahMuzaki,
                        'created_by'           => $request->user()->id ?? auth()->id(),
                    ]);

                    $this->syncToMuzaki($recordPenerimaan);

                    $imported++;

                } catch (\Throwable $e) {
                    $errors[] = "Baris {$rowNum}: " . $e->getMessage();
                }
            }

            if (!empty($errors) && $imported === 0) {
                throw ValidationException::withMessages([
                    'excel' => 'Gagal mengimpor data: ' . implode('; ', array_slice($errors, 0, 5))
                ]);
            }

            ActivityLog::record(
                'import',
                'bidang_1',
                null,
                "Impor fleksibel {$imported} arsip penerimaan ZIS via Excel/CSV"
            );
        });

        if ($imported === 0) {
            throw ValidationException::withMessages([
                'excel' => 'Tidak ada baris data valid yang berhasil diimpor dari berkas Excel tersebut.'
            ]);
        }

        return redirect()->route('bidang1.penerimaan.index')->with('success', "Data Excel berhasil diimpor! Sebanyak {$imported} arsip penerimaan ZIS tersimpan dengan aman.");
    }

    /**
     * Helper: Parsing Tanggal dari berbagai format Excel/CSV/Teks Indonesia
     */
    private function parseTanggal($rawDate): string
    {
        if (empty($rawDate)) {
            return now()->toDateString();
        }

        // 1. Tanggal numerik bawaan Excel (Serial Number 1900-based)
        if (is_numeric($rawDate) && $rawDate > 25569 && $rawDate < 60000) {
            return date('Y-m-d', (int)(($rawDate - 25569) * 86400));
        }

        $rawDate = trim((string) $rawDate);

        // 2. Format standar date string
        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y', 'd/m/y', 'd-m-y', 'Y.m.d', 'Y-m-d H:i:s'];
        foreach ($formats as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $rawDate);
            if ($dt !== false) {
                return $dt->format('Y-m-d');
            }
        }

        // 3. Tanggal dengan nama bulan teks bahasa Indonesia (contoh: "19 November 2026", "19 Nov 2026")
        $bulanIndo = [
            'januari' => '01', 'jan' => '01',
            'februari' => '02', 'feb' => '02',
            'maret' => '03', 'mar' => '03',
            'april' => '04', 'apr' => '04',
            'mei' => '05', 'may' => '05',
            'juni' => '06', 'jun' => '06',
            'juli' => '07', 'jul' => '07',
            'agustus' => '08', 'agu' => '08', 'agt' => '08', 'aug' => '08',
            'september' => '09', 'sep' => '09',
            'oktober' => '10', 'okt' => '10', 'oct' => '10',
            'november' => '11', 'nov' => '11',
            'desember' => '12', 'des' => '12', 'dec' => '12',
        ];

        $cleanDate = mb_strtolower($rawDate);
        foreach ($bulanIndo as $namaBulan => $angkaBulan) {
            if (str_contains($cleanDate, $namaBulan)) {
                $cleanDate = str_replace($namaBulan, '-' . $angkaBulan . '-', $cleanDate);
                $cleanDate = preg_replace('/[^\d\-]/', '', $cleanDate);
                $parts = explode('-', trim($cleanDate, '-'));
                if (count($parts) === 3) {
                    if (strlen($parts[0]) === 4) {
                        return sprintf('%04d-%02d-%02d', (int)$parts[0], (int)$parts[1], (int)$parts[2]);
                    } else {
                        return sprintf('%04d-%02d-%02d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
                    }
                }
            }
        }

        // 4. Coba dengan Carbon parse bawaan
        try {
            return Carbon::parse($rawDate)->toDateString();
        } catch (\Throwable $e) {
            return now()->toDateString();
        }
    }

    /**
     * Helper: Parsing Nilai Nominal Rupiah dari berbagai format angka/teks
     */
    private function parseNominal($val): float
    {
        if ($val === null || trim((string) $val) === '') {
            return 0.0;
        }

        $str = trim((string) $val);
        $str = preg_replace('/[^\d,.\-]/', '', $str);
        if ($str === '' || $str === '-') {
            return 0.0;
        }

        // Jika ada titik dan koma, cek mana yang jadi pemisah desimal
        if (str_contains($str, '.') && str_contains($str, ',')) {
            if (strrpos($str, ',') > strrpos($str, '.')) {
                // Format Indonesia: 1.500.000,00 -> buang titik, ganti koma ke titik
                $str = str_replace('.', '', $str);
                $str = str_replace(',', '.', $str);
            } else {
                // Format US: 1,500,000.00 -> buang koma
                $str = str_replace(',', '', $str);
            }
        } elseif (str_contains($str, ',')) {
            // Hanya ada koma
            if (preg_match('/,\d{3}(?:,|$)/', $str)) {
                $str = str_replace(',', '', $str);
            } else {
                $str = str_replace(',', '.', $str);
            }
        } elseif (str_contains($str, '.')) {
            // Hanya ada titik
            if (preg_match('/\.\d{3}(?:\.|$)/', $str)) {
                $str = str_replace('.', '', $str);
            }
        }

        $num = (float) $str;
        return $num < 0 ? 0.0 : $num;
    }

    /**
     * Sinkronisasi data penerimaan ZIS ke Master Muzaki
     */
    public function syncToMuzaki(PenerimaanPengumpulan $penerimaan): void
    {
        $raw = trim($penerimaan->keterangan ?: '');
        if ($raw === '' || is_numeric($raw)) return;

        // Bersihkan teks awalan
        $clean = preg_replace('/^(penerimaan\s+(zakat\s+(maal|fitrah|profesi)?|zis|infak)?\s*(dari)?\s*|setoran\s*(dari)?\s*)/i', '', $raw);
        $clean = trim(preg_replace('/\[.*?\]/', '', $clean));
        $name = trim(explode(' - ', $clean)[0]);
        if (strlen($name) < 2) $name = $raw;

        $muzaki = Muzaki::firstOrNew(['name' => $name]);
        if (!$muzaki->exists) {
            $muzaki->type = (str_contains(strtolower($name), 'pt.') || str_contains(strtolower($name), 'cv.') || str_contains(strtolower($name), 'yayasan')) ? 'korporasi' : 'individu';
            $muzaki->kegiatan_rkat = str_contains(strtolower($raw), 'fitrah') ? 'zakat_fitrah' : 'maal_perorangan';
            $muzaki->via = 'tunai';
            $muzaki->sumber_data = 'zis_bulanan';
            $muzaki->address = 'Kota Gorontalo';
        }
        $total = (float) ($penerimaan->total_penerimaan ?: ($penerimaan->jumlah_zakat + $penerimaan->jumlah_infak + $penerimaan->jumlah_infak_terikat));
        if ($total > 0) {
            $muzaki->nominal_terakhir = $total;
        }
        if (!$muzaki->keterangan) {
            $muzaki->keterangan = $penerimaan->keterangan;
        }
        $muzaki->save();
    }
}
