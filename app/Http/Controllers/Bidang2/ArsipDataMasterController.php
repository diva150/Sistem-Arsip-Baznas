<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\Controller;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use App\Support\WordTableHelper;
use Illuminate\Http\Request;

class ArsipDataMasterController extends Controller
{
    private const ALLOWED_MODULS = [
        'pendistribusian',
        'pendayagunaan',
        'bidang3_rkat',
        'bidang3_program',
        'bidang3_infak_terikat',
        'bidang3_asnaf',
        'bidang4_surat_masuk',
        'bidang4_surat_keluar',
        'bidang4_disposisi',
        'bidang4_dokumen',
    ];

    public static function resolveBidangCode(?string $scope, ?string $bidang = null): string
    {
        $s = strtolower(trim((string) $scope));
        if ($s !== '') {
            if (str_starts_with($s, 'bidang1') || str_starts_with($s, 'bidang_1')) {
                return '1';
            }
            if (str_starts_with($s, 'bidang3') || str_starts_with($s, 'bidang_3')) {
                return '3';
            }
            if (str_starts_with($s, 'bidang4') || str_starts_with($s, 'bidang_4')) {
                return '4';
            }
            if (
                in_array($s, ['pendistribusian', 'pendayagunaan'], true)
                || str_starts_with($s, 'bidang2')
                || str_starts_with($s, 'bidang_2')
                || str_starts_with($s, 'berkas_program_')
            ) {
                return '2';
            }
        }

        $b = strtolower(trim((string) $bidang));
        if (in_array($b, ['1', 'bidang_1'], true)) {
            return '1';
        }
        if (in_array($b, ['3', 'bidang_3'], true)) {
            return '3';
        }
        if (in_array($b, ['4', 'bidang_4'], true)) {
            return '4';
        }

        return '2';
    }

    public static function safeRedirect(?string $url, ?string $allowedHost = null): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || str_contains($url, '\\') || preg_match('/[\x00-\x1F\x7F]/', $url)) {
            return null;
        }

        if (str_starts_with($url, '/')) {
            return !str_starts_with($url, '//') ? $url : null;
        }

        $parsed = parse_url($url);
        if (!is_array($parsed)) {
            return null;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));
        if (!in_array($scheme, ['http', 'https'], true) || $host === '' || isset($parsed['user']) || isset($parsed['pass'])) {
            return null;
        }

        $expectedHost = strtolower((string) ($allowedHost ?? request()->getHost()));
        if ($expectedHost === '' || $host !== $expectedHost) {
            return null;
        }

        return $url;
    }

    private function authorizeScope(?string $scope, ?string $bidang = null, bool $write = false): void
    {
        $user = auth()->user();
        $code = self::resolveBidangCode($scope, $bidang);
        $allowed = $user && $user->is_active && ($write ? $user->canEditBidang($code) : $user->canAccessBidang($code));
        abort_unless($allowed, 403, "Anda tidak memiliki hak akses untuk " . ($write ? 'mengubah' : 'melihat') . " tabel fleksibel Bidang {$code}.");
    }

    /**
     * Tampilan Arsip Data Master (Fleksibel & Dinamis).
     * Menampilkan data dari Form Input Distribusi/Dayaguna serta tabel impor fleksibel.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $user->role?->name ?? '';

        // Cek jika ada permintaan membuka tabel fleksibel spesifik via table_id
        $requestedTable = null;
        if ($request->filled('table_id') && is_numeric($request->get('table_id'))) {
            $requestedTable = ArsipDataMaster::find($request->get('table_id'));
        }

        // Tentukan modul yang aktif:
        // 1. Jika ada tabel spesifik, ikuti scope tabel tersebut agar data dan tab dayaguna/distribusi langsung tepat
        // 2. Jika parameter modul diberikan dalam query URL, utamakan parameter tersebut
        // 3. Fallback ke role pengguna atau default pendistribusian
        if ($requestedTable && !empty($requestedTable->scope)) {
            $modul = $requestedTable->scope;
        } elseif ($request->filled('modul')) {
            $modul = $request->get('modul');
        } elseif ($role === 'pelaksana_pendistribusian') {
            $modul = 'pendistribusian';
        } elseif ($role === 'pelaksana_pendayagunaan') {
            $modul = 'pendayagunaan';
        } else {
            $modul = 'pendistribusian';
        }

        $this->authorizeScope($modul, $requestedTable?->bidang, false);

        // Ambil daftar tabel impor kustom untuk modul ini
        $customTables = ArsipDataMaster::where('scope', $modul)
            ->latest()
            ->get();

        // Tentukan tabel/dataset yang sedang aktif
        $activeCustomTable = null;
        if ($requestedTable) {
            $activeTableId = (string) $requestedTable->id;
            $activeCustomTable = $requestedTable;
        } elseif ($request->has('table_id')) {
            $activeTableId = $request->get('table_id');
            if ($activeTableId !== 'form_input' && is_numeric($activeTableId)) {
                $activeCustomTable = ArsipDataMaster::where('id', $activeTableId)->first();
            }
        } else {
            $activeTableId = $customTables->isNotEmpty() ? (string) $customTables->first()->id : 'form_input';
            $activeCustomTable = $customTables->first();
        }

        $search = $request->get('search');
        $tahun  = $request->get('tahun');
        $bulan  = $request->get('bulan');
        $status = $request->get('status') ?: $request->get('status_proposal');

        if ($activeCustomTable) {
            // Kolom menyesuaikan 100% dengan file Excel yang diimpor
            $columns = $activeCustomTable->kolom ?? [];
            $tableTitle = $activeCustomTable->nama_tabel;

            $query = $activeCustomTable->baris()->orderBy('urutan');

            if ($search) {
                $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
            }

            // Filter per kolom dinamis jika ada
            foreach ($request->except(['search', 'page', 'table_id', 'modul', 'tahun', 'bulan', 'status']) as $col => $val) {
                if ($val !== null && $val !== '' && in_array($col, $columns)) {
                    $query->whereRaw(
                        "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                        ['$."' . $col . '"', '%' . mb_strtolower($val) . '%']
                    );
                }
            }

            $rows = $query->paginate(20)->withQueryString();
            $totalAnggaran = 0;
        } else {
            // ==========================================
            // KASUS 2: DATA DARI FORM INPUT (DISTRIBUSI / DAYAGUNA)
            // ==========================================
            $this->authorizeScope('pendistribusian', '2', false);
            if ($modul === 'pendistribusian') {
                $tableTitle = 'Data Form Input Distribusi';
                $columns = [
                    'nomor_arsip' => 'No. Arsip',
                    'sub_kategori' => 'Jenis Bantuan',
                    'tanggal_kegiatan' => 'Tanggal Kegiatan',
                    'status_proposal' => 'Status',
                    'nama_kegiatan' => 'Nama Kegiatan',
                    'program_rkat' => 'Program RKAT',
                    'asnaf' => 'Golongan Asnaf',
                    'nama_penerima_kelompok' => 'Penerima / Kelompok',
                    'jumlah_kk_jiwa' => 'Jml Jiwa/KK',
                    'lokasi_kegiatan' => 'Lokasi',
                    'total_anggaran' => 'Total Anggaran',
                ];

                $qDist = ArsipPendistribusian::query();

                if ($search) {
                    $qDist->where(function ($q) use ($search) {
                        $q->where('nomor_arsip', 'like', "%{$search}%")
                          ->orWhere('nama_kegiatan', 'like', "%{$search}%")
                          ->orWhere('nama_bencana', 'like', "%{$search}%")
                          ->orWhere('program_manual', 'like', "%{$search}%")
                          ->orWhere('nama_penerima_kelompok', 'like', "%{$search}%")
                          ->orWhere('lokasi_kegiatan', 'like', "%{$search}%");
                    });
                }
                if ($request->filled('sub_kategori')) {
                    $qDist->where('sub_kategori', $request->sub_kategori);
                }
                if ($tahun) {
                    $qDist->whereYear('tanggal_kegiatan', $tahun);
                }
                if ($bulan) {
                    $qDist->whereMonth('tanggal_kegiatan', $bulan);
                }
                if ($status) {
                    $qDist->where('status_proposal', $status);
                }

                $totalAnggaran = (float) (clone $qDist)->sum('total_anggaran');
                $rows = $qDist->latest('tanggal_kegiatan')->paginate(15)->withQueryString();
            } else {
                $tableTitle = 'Data Form Input Dayaguna';
                $columns = [
                    'nomor_arsip' => 'No. Arsip',
                    'sub_kategori' => 'Kategori Dayaguna',
                    'tanggal_kegiatan' => 'Tanggal Kegiatan',
                    'status_proposal' => 'Status',
                    'nama_program' => 'Nama Program',
                    'program_rkat' => 'Program RKAT',
                    'asnaf' => 'Golongan Asnaf',
                    'nama_mustahik_lembaga' => 'Mustahik / Lembaga',
                    'nik' => 'NIK',
                    'lokasi' => 'Lokasi Bantuan',
                    'nominal_bantuan' => 'Nominal Bantuan',
                ];

                $qDaya = ArsipPendayagunaan::query();

                if ($search) {
                    $qDaya->where(function ($q) use ($search) {
                        $q->where('nomor_arsip', 'like', "%{$search}%")
                          ->orWhere('nama_program', 'like', "%{$search}%")
                          ->orWhere('nama_mustahik_lembaga', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%")
                          ->orWhere('lokasi', 'like', "%{$search}%");
                    });
                }
                if ($request->filled('sub_kategori')) {
                    $qDaya->where('sub_kategori', $request->sub_kategori);
                }
                if ($tahun) {
                    $qDaya->whereYear('tanggal_kegiatan', $tahun);
                }
                if ($bulan) {
                    $qDaya->whereMonth('tanggal_kegiatan', $bulan);
                }
                if ($status) {
                    $qDaya->where('status_proposal', $status);
                }

                $totalAnggaran = (float) (clone $qDaya)->sum('nominal_bantuan');
                $rows = $qDaya->latest('tanggal_kegiatan')->paginate(15)->withQueryString();
            }
        }

        return view('bidang2.data-master.index', compact(
            'modul',
            'customTables',
            'activeTableId',
            'activeCustomTable',
            'tableTitle',
            'columns',
            'rows',
            'totalAnggaran',
            'search',
            'tahun',
            'bulan',
            'status'
        ));
    }

    /**
     * Export data tabel aktif ke file Excel (.xlsx).
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        $role = $user->role?->name ?? '';

        $activeTableId = $request->get('table_id', 'form_input');
        $customTable = null;

        if ($activeTableId !== 'form_input' && is_numeric($activeTableId)) {
            $customTable = ArsipDataMaster::find($activeTableId);
        }

        if ($customTable && !empty($customTable->scope)) {
            $modul = $customTable->scope;
        } elseif ($request->filled('modul')) {
            $modul = $request->get('modul');
        } elseif ($role === 'pelaksana_pendistribusian') {
            $modul = 'pendistribusian';
        } elseif ($role === 'pelaksana_pendayagunaan') {
            $modul = 'pendayagunaan';
        } else {
            $modul = 'pendistribusian';
        }

        $this->authorizeScope($modul, $customTable?->bidang, false);

        if ($customTable) {
            $headers = $customTable->kolom ?? [];
            $dataRows = $customTable->baris()->orderBy('urutan')->get()->map(function ($baris) use ($headers) {
                return array_map(function ($col) use ($baris) {
                    return $baris->data[$col] ?? '';
                }, $headers);
            })->all();
            $filename = 'Arsip_' . str_replace(' ', '_', $customTable->nama_tabel) . '_' . date('Ymd_His') . '.xlsx';
        } else {
            $this->authorizeScope('pendistribusian', '2', false);
            if ($modul === 'pendistribusian') {
                $headers = ['No. Arsip', 'Tanggal Kegiatan', 'Status Proposal', 'Nama Kegiatan', 'Program RKAT', 'Asnaf', 'Penerima / Kelompok', 'Jml Jiwa/KK', 'Lokasi', 'Total Anggaran'];
                $dataRows = ArsipPendistribusian::latest('tanggal_kegiatan')->get()->map(function ($r) {
                    return [
                        $r->nomor_arsip,
                        $r->tanggal_kegiatan?->format('d/m/Y') ?? '',
                        ucfirst($r->status_proposal),
                        $r->nama_kegiatan,
                        ucfirst($r->program_rkat),
                        ucfirst($r->asnaf),
                        $r->nama_penerima_kelompok,
                        $r->jumlah_kk_jiwa,
                        $r->lokasi_kegiatan,
                        (float) $r->total_anggaran,
                    ];
                })->all();
                $filename = 'Arsip_Data_Master_Pendistribusian_' . date('Ymd_His') . '.xlsx';
            } else {
                $headers = ['No. Arsip', 'Tanggal Kegiatan', 'Status Proposal', 'Nama Program', 'Program RKAT', 'Asnaf', 'Mustahik / Lembaga', 'NIK', 'Lokasi', 'Nominal Bantuan'];
                $dataRows = ArsipPendayagunaan::latest('tanggal_kegiatan')->get()->map(function ($r) {
                    return [
                        $r->nomor_arsip,
                        $r->tanggal_kegiatan?->format('d/m/Y') ?? '',
                        ucfirst($r->status_proposal),
                        $r->nama_program,
                        ucfirst($r->program_rkat),
                        ucfirst($r->asnaf),
                        $r->nama_mustahik_lembaga,
                        $r->nik,
                        $r->lokasi,
                        (float) $r->nominal_bantuan,
                    ];
                })->all();
                $filename = 'Arsip_Data_Master_Pendayagunaan_' . date('Ymd_His') . '.xlsx';
            }
        }

        $path = tempnam(sys_get_temp_dir(), 'excel_master_');
        Xlsx::write($headers, $dataRows, $path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ])->deleteFileAfterSend(true);
    }

    /**
     * Import fleksibel dari file Excel: nama tabel dari identitas, kolom menyesuaikan otomatis file Excel.
     */
    public function importFlexible(Request $request)
    {
        $this->authorizeScope($request->input('modul'), null, true);

        $request->validate([
            'file_excel' => 'required|file|max:15360',
            'nama_tabel' => 'nullable|string|max:150',
            'modul'      => 'required|in:' . implode(',', self::ALLOWED_MODULS),
        ], [
            'file_excel.required' => 'Berkas Excel/CSV wajib diunggah.',
        ]);

        $file = $request->file('file_excel');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            return back()->withErrors(['file_excel' => 'Format berkas harus berupa .xlsx, .xls, atau .csv.']);
        }

        $namaTabel = trim((string) $request->input('nama_tabel'));
        if (empty($namaTabel)) {
            $namaTabel = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        }
        $namaTabel = strtoupper(preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $namaTabel));
        if (empty($namaTabel)) {
            $namaTabel = 'TABEL_' . date('Ymd_His');
        }

        try {
            $rows = Xlsx::read($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors(['file_excel' => 'Gagal membaca berkas Excel/CSV: ' . $e->getMessage()]);
        }

        if (empty($rows) || count($rows) < 2) {
            return back()->withErrors(['file_excel' => 'Berkas Excel/CSV harus memiliki minimal 1 baris header kolom dan 1 baris data.']);
        }

        // Baris pertama file Excel otomatis dijadikan header nama kolom asli
        $headerRow = $rows[0];
        $maxCol = max(array_keys($headerRow));

        $kolom = [];
        $headerMap = [];
        for ($i = 0; $i <= $maxCol; $i++) {
            $colName = trim((string)($headerRow[$i] ?? ''));
            if ($colName === '') {
                $colName = 'KOLOM_' . ($i + 1);
            }
            $uniqueName = $colName;
            $counter = 2;
            while (in_array($uniqueName, $kolom)) {
                $uniqueName = $colName . '_' . $counter;
                $counter++;
            }
            $kolom[] = $uniqueName;
            $headerMap[$i] = $uniqueName;
        }

        $dataRows = array_slice($rows, 1);

        $modulScope = $request->input('modul');
        $bidangKode = self::resolveBidangCode($modulScope);

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => $namaTabel,
            'deskripsi'          => 'Diimpor pada ' . now()->isoFormat('D MMMM Y, HH:mm') . ' oleh ' . (auth()->user()->name ?? 'Amil'),
            'kolom'              => $kolom,
            'bidang'             => $bidangKode,
            'scope'              => $modulScope,
            'is_mustahik_source' => in_array($modulScope, ['pendistribusian', 'pendayagunaan']),
            'jumlah_baris'       => count($dataRows),
            'created_by'         => auth()->id(),
        ]);

        $urutan = 1;
        foreach ($dataRows as $r) {
            $baris = [];
            $hasData = false;
            foreach ($headerMap as $idx => $colName) {
                $val = isset($r[$idx]) ? (string)$r[$idx] : null;
                $baris[$colName] = $val;
                if ($val !== null && trim($val) !== '') {
                    $hasData = true;
                }
            }
            if ($hasData) {
                ArsipDataMasterBaris::create([
                    'arsip_id' => $arsip->id,
                    'data'     => $baris,
                    'urutan'   => $urutan++,
                ]);
            }
        }

        $arsip->update(['jumlah_baris' => $urutan - 1]);

        ActivityLog::record('create', 'bidang_' . $bidangKode, (string) $arsip->id,
            "Import fleksibel Arsip Data Master [{$arsip->nama_tabel}] ({$arsip->jumlah_baris} baris)");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Tabel [{$arsip->nama_tabel}] berhasil diimpor dengan format fleksibel (" . count($kolom) . " kolom, {$arsip->jumlah_baris} baris).");
        }

        return redirect()->route('bidang2.data-master.index', [
            'modul'    => $request->input('modul'),
            'table_id' => $arsip->id,
        ])->with('success', "Tabel [{$arsip->nama_tabel}] berhasil diimpor dengan format fleksibel (" . count($kolom) . " kolom, {$arsip->jumlah_baris} baris).");
    }

    /**
     * Buat tabel fleksibel baru secara manual (tanpa upload Excel terlebih dahulu).
     */
    public function storeManualTable(Request $request)
    {
        $this->authorizeScope($request->input('modul'), null, true);

        $request->validate([
            'nama_tabel' => 'required|string|max:150',
            'kolom_raw'  => 'required|string|max:1000',
            'modul'      => 'required|in:' . implode(',', self::ALLOWED_MODULS),
            'deskripsi'  => 'nullable|string|max:500',
        ]);

        $kolom = array_values(array_unique(array_filter(array_map('trim', explode(',', $request->kolom_raw)), fn($k) => $k !== '')));
        if (empty($kolom)) {
            return back()->withErrors(['kolom_raw' => 'Masukkan minimal satu nama kolom, pisahkan dengan tanda koma.']);
        }

        $modulScope = $request->input('modul');
        $bidangKode = self::resolveBidangCode($modulScope);

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => strtoupper(trim($request->nama_tabel)),
            'deskripsi'          => $request->deskripsi ?: ('Dibuat pada ' . now()->isoFormat('D MMMM Y, HH:mm') . ' oleh ' . (auth()->user()->name ?? 'Amil')),
            'kolom'              => $kolom,
            'bidang'             => $bidangKode,
            'scope'              => $modulScope,
            'is_mustahik_source' => in_array($modulScope, ['pendistribusian', 'pendayagunaan']),
            'jumlah_baris'       => 0,
            'created_by'         => auth()->id(),
        ]);

        ActivityLog::record('create', 'bidang_' . $bidangKode, (string) $arsip->id,
            "Membuat tabel fleksibel manual [{$arsip->nama_tabel}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Tabel fleksibel [{$arsip->nama_tabel}] berhasil dibuat.");
        }

        return back()->with('success', "Tabel fleksibel [{$arsip->nama_tabel}] berhasil dibuat.");
    }

    /**
     * Form import arsip data master baru (legacy/halaman khusus).
     */
    public function create()
    {
        $this->authorizeScope('pendistribusian', '2', true);
        return view('bidang2.data-master.create');
    }

    /**
     * Simpan dari form create.
     */
    public function store(Request $request)
    {
        $request->merge(['modul' => $request->input('modul', 'pendistribusian')]);
        return $this->importFlexible($request);
    }

    /**
     * Tampilkan detail isi baris arsip data master.
     */
    public function show(ArsipDataMaster $dataMaster, Request $request)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, false);
        $arsip  = $dataMaster->load('creator');
        $kolom  = $arsip->kolom ?? [];
        $search = $request->get('search');
        $filter = $request->except(['search', 'page']);

        $query = $arsip->baris()->orderBy('urutan');

        if ($search) {
            $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
        }

        foreach ($filter as $col => $val) {
            if ($val !== null && $val !== '' && in_array($col, $kolom)) {
                $query->whereRaw(
                    "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                    ['$."' . $col . '"', '%' . mb_strtolower($val) . '%']
                );
            }
        }

        $baris = $query->paginate(20)->withQueryString();

        return view('bidang2.data-master.show', compact('arsip', 'kolom', 'baris', 'search', 'filter'));
    }

    /**
     * Form edit metadata arsip (nama dan deskripsi saja).
     */
    public function edit(ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        $arsip = $dataMaster;
        return view('bidang2.data-master.edit', compact('arsip'));
    }

    /**
     * Update metadata arsip.
     */
    public function update(Request $request, ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        $arsip = $dataMaster;
        $request->validate([
            'nama_tabel' => 'required|string|max:150',
            'deskripsi'  => 'nullable|string|max:500',
        ]);

        $arsip->update([
            'nama_tabel'         => strtoupper(trim($request->nama_tabel)),
            'deskripsi'          => $request->deskripsi,
            'is_mustahik_source' => $request->has('is_mustahik_source') ? $request->boolean('is_mustahik_source') : $arsip->is_mustahik_source,
        ]);

        ActivityLog::record('update', 'bidang_' . self::resolveBidangCode($arsip->scope, $arsip->bidang), (string) $arsip->id,
            "Update metadata Arsip Data Master [{$arsip->nama_tabel}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Nama tabel berhasil diperbarui menjadi [{$arsip->nama_tabel}].");
        }

        return redirect()->back()->with('success', "Nama tabel berhasil diperbarui menjadi [{$arsip->nama_tabel}].");
    }

    /**
     * Hapus seluruh arsip beserta baris-barisnya.
     */
    public function destroy(Request $request, ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        $arsip = $dataMaster;
        $nama  = $arsip->nama_tabel;
        $modul = $arsip->scope ?? 'pendistribusian';

        $arsip->baris()->delete();
        $arsip->delete();

        ActivityLog::record('delete', 'bidang_' . self::resolveBidangCode($arsip->scope, $arsip->bidang), (string) $arsip->id,
            "Hapus Arsip Data Master [{$nama}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Tabel [{$nama}] berhasil dihapus.");
        }

        return redirect()->route('bidang2.data-master.index', ['modul' => $modul])
            ->with('success', "Tabel [{$nama}] berhasil dihapus.");
    }

    /**
     * Tambah satu baris data baru pada tabel fleksibel.
     */
    public function storeBaris(Request $request, ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        $arsip = $dataMaster;
        $kolom = $arsip->kolom ?? [];

        $data = [];
        $values = $request->input('values', []);
        foreach ($kolom as $idx => $k) {
            $data[$k] = is_array($values) && array_key_exists($idx, $values)
                ? $values[$idx]
                : $request->input($k, $request->input(str_replace(['.', ' '], '_', $k)));
        }

        $nextUrutan = ((int) $arsip->baris()->max('urutan')) + 1;
        ArsipDataMasterBaris::create([
            'arsip_id' => $arsip->id,
            'data'     => $data,
            'urutan'   => $nextUrutan,
        ]);
        $arsip->increment('jumlah_baris');

        ActivityLog::record('create', 'bidang_' . self::resolveBidangCode($arsip->scope, $arsip->bidang), (string) $arsip->id,
            "Tambah baris #{$nextUrutan} pada Arsip Data Master [{$arsip->nama_tabel}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Baris baru (#{$nextUrutan}) berhasil ditambahkan.");
        }

        return back()->with('success', "Baris baru (#{$nextUrutan}) berhasil ditambahkan.");
    }

    /**
     * Form edit satu baris data.
     */
    public function editBaris(ArsipDataMaster $dataMaster, ArsipDataMasterBaris $baris)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        abort_unless((int) $baris->arsip_id === (int) $dataMaster->id, 404);
        $arsip = $dataMaster;
        $kolom = $arsip->kolom ?? [];
        return view('bidang2.data-master.edit-baris', compact('arsip', 'baris', 'kolom'));
    }

    /**
     * Update satu baris data.
     */
    public function updateBaris(Request $request, ArsipDataMaster $dataMaster, ArsipDataMasterBaris $baris)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        abort_unless((int) $baris->arsip_id === (int) $dataMaster->id, 404);
        $arsip = $dataMaster;
        $kolom = $arsip->kolom ?? [];

        $data = [];
        foreach ($kolom as $k) {
            $data[$k] = $request->input($k);
        }

        $baris->update(['data' => $data]);

        ActivityLog::record('update', 'bidang_' . self::resolveBidangCode($arsip->scope, $arsip->bidang), (string) $arsip->id,
            "Edit baris #{$baris->urutan} pada Arsip Data Master [{$arsip->nama_tabel}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Baris #{$baris->urutan} berhasil diperbarui.");
        }

        return redirect()->route('bidang2.data-master.index', [
            'modul' => $arsip->scope ?? 'pendistribusian',
            'table_id' => $arsip->id
        ])->with('success', "Baris #{$baris->urutan} berhasil diperbarui.");
    }

    /**
     * Hapus satu baris data.
     */
    public function destroyBaris(Request $request, ArsipDataMaster $dataMaster, ArsipDataMasterBaris $baris)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        abort_unless((int) $baris->arsip_id === (int) $dataMaster->id, 404);
        $arsip = $dataMaster;
        $no    = $baris->urutan;

        $baris->delete();
        $arsip->decrement('jumlah_baris');

        ActivityLog::record('delete', 'bidang_' . self::resolveBidangCode($arsip->scope, $arsip->bidang), (string) $arsip->id,
            "Hapus baris #{$no} dari Arsip Data Master [{$arsip->nama_tabel}]");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Baris #{$no} berhasil dihapus.");
        }

        return redirect()->route('bidang2.data-master.index', [
            'modul' => $arsip->scope ?? 'pendistribusian',
            'table_id' => $arsip->id
        ])->with('success', "Baris #{$no} berhasil dihapus.");
    }

    /**
     * Ekspor seluruh tabel fleksibel ke Word (.docx).
     */
    public function exportWord(Request $request, ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, false);
        $headers = array_merge(['No'], $dataMaster->kolom ?? []);
        $rows = [];
        $barisList = $dataMaster->baris()->orderBy('urutan')->get();
        foreach ($barisList as $idx => $b) {
            $r = [$idx + 1];
            foreach (($dataMaster->kolom ?? []) as $col) {
                $r[] = $b->data[$col] ?? '-';
            }
            $rows[] = $r;
        }

        $tempDocx = WordTableHelper::createTableDocx(
            $dataMaster->nama_tabel,
            $dataMaster->deskripsi ?: ('Tabel Fleksibel — ' . count($rows) . ' Baris Data'),
            $headers,
            $rows,
            $request->user()->name ?? 'Admin'
        );

        ActivityLog::record('export', 'bidang_' . self::resolveBidangCode($dataMaster->scope, $dataMaster->bidang), (string) $dataMaster->id, "Ekspor Word tabel fleksibel [{$dataMaster->nama_tabel}]");
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $dataMaster->nama_tabel) . '_' . date('Ymd_His') . '.docx';

        return response()->download($tempDocx, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Ekspor 1 baris rincian tabel fleksibel ke Word (.docx).
     */
    public function exportBarisWord(Request $request, ArsipDataMaster $dataMaster, ArsipDataMasterBaris $baris)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, false);
        abort_unless((int) $baris->arsip_id === (int) $dataMaster->id, 404);
        $fields = [
            ['label' => 'Nama Tabel Arsip', 'value' => $dataMaster->nama_tabel],
            ['label' => 'Nomor Baris', 'value' => '#' . $baris->urutan],
        ];
        foreach (($dataMaster->kolom ?? []) as $col) {
            $fields[] = ['label' => $col, 'value' => (string) ($baris->data[$col] ?? '-')];
        }

        $tempDocx = WordTableHelper::createDetailDocx(
            'RINCIAN DATA — ' . $dataMaster->nama_tabel,
            $fields,
            $request->user()->name ?? 'Admin'
        );

        $filename = 'Rincian_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $dataMaster->nama_tabel) . '_Baris_' . $baris->urutan . '.docx';

        return response()->download($tempDocx, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Impor file Word (.docx) menjadi tabel fleksibel baru.
     */
    public function importWord(Request $request)
    {
        $scope = $request->input('modul') ?: 'bidang4_surat_masuk';
        $this->authorizeScope($scope, null, true);
        $request->validate([
            'file_word'  => 'required|file|mimes:docx|max:20480',
            'nama_tabel' => 'nullable|string|max:150',
            'modul'      => 'nullable|in:' . implode(',', self::ALLOWED_MODULS),
            'deskripsi'  => 'nullable|string|max:500',
        ]);

        $file = $request->file('file_word');
        $parsed = WordTableHelper::parseDocx($file->getRealPath());

        $kolom = [];
        $dataRows = [];

        if (!empty($parsed['tables'])) {
            // Ambil tabel terbesar dari dokumen Word
            usort($parsed['tables'], fn ($a, $b) => count($b) <=> count($a));
            $tbl = $parsed['tables'][0];
            $rawHeaders = array_shift($tbl);
            foreach ($rawHeaders as $i => $h) {
                $hClean = trim((string) $h);
                if ($hClean === '') {
                    $hClean = 'Kolom ' . ($i + 1);
                }
                // Hindari duplikasi nama kolom
                $base = $hClean;
                $n = 2;
                while (in_array($hClean, $kolom, true)) {
                    $hClean = $base . ' ' . $n++;
                }
                $kolom[] = $hClean;
            }
            foreach ($tbl as $r) {
                $rowAssoc = [];
                foreach ($kolom as $idx => $colName) {
                    $rowAssoc[$colName] = trim((string) ($r[$idx] ?? ''));
                }
                if (count(array_filter($rowAssoc, fn ($v) => $v !== '')) > 0) {
                    $dataRows[] = $rowAssoc;
                }
            }
        } elseif (!empty($parsed['paragraphs'])) {
            $kolom = ['Uraian / Isi Dokumen'];
            foreach ($parsed['paragraphs'] as $p) {
                $dataRows[] = ['Uraian / Isi Dokumen' => $p];
            }
        }

        if (empty($kolom)) {
            return back()->with('error', 'Berkas Word tidak berisi tabel maupun teks yang dapat diimpor.');
        }

        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $namaTabel = strtoupper(trim($request->input('nama_tabel') ?: $baseName));
        $bidangKode = self::resolveBidangCode($scope);

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => $namaTabel,
            'deskripsi'          => $request->input('deskripsi') ?: ('Diimpor dari file Word: ' . $file->getClientOriginalName()),
            'kolom'              => $kolom,
            'bidang'             => $bidangKode,
            'scope'              => $scope,
            'is_mustahik_source' => in_array($scope, ['pendistribusian', 'pendayagunaan'], true),
            'jumlah_baris'       => count($dataRows),
            'created_by'         => auth()->id(),
        ]);

        foreach ($dataRows as $idx => $rowAssoc) {
            ArsipDataMasterBaris::create([
                'arsip_id' => $arsip->id,
                'urutan'   => $idx + 1,
                'data'     => $rowAssoc,
            ]);
        }

        ActivityLog::record('import', 'bidang_' . $bidangKode, (string) $arsip->id, "Impor Word ke tabel fleksibel [{$arsip->nama_tabel}] (" . count($dataRows) . " baris)");

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with('success', "Berhasil mengimpor " . count($dataRows) . " baris dari Word ke tabel [{$arsip->nama_tabel}].");
        }
        return back()->with('success', "Berhasil mengimpor " . count($dataRows) . " baris dari Word ke tabel [{$arsip->nama_tabel}].");
    }

    /**
     * Tambahkan baris dari file Word (.docx) ke tabel fleksibel yang sudah ada.
     */
    public function importWordRows(Request $request, ArsipDataMaster $dataMaster)
    {
        $this->authorizeScope($dataMaster->scope, $dataMaster->bidang, true);
        $request->validate([
            'file_word' => 'required|file|mimes:docx|max:20480',
        ]);

        $file = $request->file('file_word');
        $parsed = WordTableHelper::parseDocx($file->getRealPath());
        $kolom = $dataMaster->kolom ?? [];
        $added = 0;
        $nextUrutan = (int) ($dataMaster->baris()->max('urutan') ?? 0) + 1;

        if (!empty($parsed['tables'])) {
            usort($parsed['tables'], fn ($a, $b) => count($b) <=> count($a));
            $tbl = $parsed['tables'][0];
            // Lewati baris header jika mirip nama kolom
            $firstRow = $tbl[0] ?? [];
            $isHeader = false;
            foreach ($firstRow as $cell) {
                foreach ($kolom as $k) {
                    if (strcasecmp(trim($cell), trim($k)) === 0) {
                        $isHeader = true;
                        break 2;
                    }
                }
            }
            if ($isHeader && count($tbl) > 1) {
                array_shift($tbl);
            }

            foreach ($tbl as $r) {
                // Jika kolom pertama berupa nomor urut dan sel lebih banyak 1 dari jumlah kolom
                if (count($r) === count($kolom) + 1 && is_numeric(trim($r[0] ?? ''))) {
                    array_shift($r);
                }
                $rowAssoc = [];
                foreach ($kolom as $idx => $colName) {
                    $rowAssoc[$colName] = trim((string) ($r[$idx] ?? ''));
                }
                if (count(array_filter($rowAssoc, fn ($v) => $v !== '')) > 0) {
                    ArsipDataMasterBaris::create([
                        'arsip_id' => $dataMaster->id,
                        'urutan'   => $nextUrutan++,
                        'data'     => $rowAssoc,
                    ]);
                    $added++;
                }
            }
        } elseif (!empty($parsed['paragraphs']) && !empty($kolom)) {
            foreach ($parsed['paragraphs'] as $p) {
                $rowAssoc = [];
                foreach ($kolom as $idx => $colName) {
                    $rowAssoc[$colName] = $idx === 0 ? $p : '';
                }
                ArsipDataMasterBaris::create([
                    'arsip_id' => $dataMaster->id,
                    'urutan'   => $nextUrutan++,
                    'data'     => $rowAssoc,
                ]);
                $added++;
            }
        }

        if ($added > 0) {
            $dataMaster->increment('jumlah_baris', $added);
        }

        $msg = $added > 0
            ? "Berhasil menambahkan {$added} baris dari Word ke tabel [{$dataMaster->nama_tabel}]."
            : 'Tidak ditemukan baris data yang dapat ditambahkan dari berkas Word tersebut.';

        if ($safeUrl = self::safeRedirect($request->input('redirect_to'))) {
            return redirect($safeUrl)->with($added > 0 ? 'success' : 'error', $msg);
        }
        return back()->with($added > 0 ? 'success' : 'error', $msg);
    }
}
