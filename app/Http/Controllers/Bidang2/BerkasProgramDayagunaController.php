<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\ArsipFileController;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipLampiranFile;
use App\Support\BerkasProgram\MustahikProgramSync;
use App\Support\BerkasProgram\ProgramCatalog;
use App\Support\BerkasProgram\ProgramExporter;
use App\Support\Docx\DocxGenerator;
use App\Support\IndonesianParser;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BerkasProgramDayagunaController extends Controller
{
    public const STANDARD_COLUMNS = ProgramCatalog::STANDARD_COLUMNS;

    public static function isDistribusiProgram(?string $programKey): bool
    {
        return ProgramCatalog::isDistribusiProgram($programKey);
    }

    private function assertProgramTable(ArsipDataMaster $table): void
    {
        abort_unless(str_starts_with((string) $table->scope, 'berkas_program_'), 404);
    }

    public function index(Request $request)
    {
        $catalog = ProgramCatalog::visibleCatalog($request->user());

        $activeBidangKey = $request->get('bidang');
        if (!$activeBidangKey || !isset($catalog[$activeBidangKey])) {
            $activeBidangKey = array_key_first($catalog);
        }

        $activeProgramKey = $request->get('program');
        $requestedProgram = $activeProgramKey ? ProgramCatalog::findProgram($activeProgramKey) : null;
        if (!$requestedProgram || !isset($catalog[$requestedProgram['bidang']])) {
            $firstProgram = reset($catalog[$activeBidangKey]['programs']);
            $activeProgramKey = $firstProgram['key'];
        } else {
            $activeBidangKey = $requestedProgram['bidang'];
        }

        $activeBidang  = $catalog[$activeBidangKey];
        $activeProgram = $activeBidang['programs'][$activeProgramKey];

        $scope = ProgramCatalog::scopeFor($activeProgramKey);
        $programTables = ArsipDataMaster::where('scope', $scope)
            ->orderBy('id', 'asc')
            ->get();

        $activeTableId = $request->get('table_id');
        $activeTable   = ($activeTableId && is_numeric($activeTableId))
            ? $programTables->firstWhere('id', (int) $activeTableId)
            : null;
        if (!$activeTable) {
            $activeTable = $programTables->first();
        }
        $activeTableId = $activeTable?->id;

        $columns = $activeTable?->kolom ?? ProgramCatalog::STANDARD_COLUMNS;
        $search  = trim((string) $request->get('search', ''));

        $columnFilterOptions = [];
        $activeColumnFilters = [];
        $summaryStats = [
            'total_mustahik'        => 0,
            'sudah_diisi'           => 0,
            'total_dana_anggaran'   => 0,
            'total_harga_bahan_all' => 0,
        ];

        if ($activeTable) {
            $allBaris = $activeTable->baris()->orderBy('urutan')->get();
            foreach ($allBaris as $b) {
                $summaryStats['total_mustahik']++;
                $items = $b->data['_items_bahan'] ?? [];
                if (!empty($items)) {
                    $summaryStats['sudah_diisi']++;
                }
                $summaryStats['total_dana_anggaran']   += (float) ($b->data['_dana_dianggarkan'] ?? 0);
                $summaryStats['total_harga_bahan_all'] += (float) ($b->data['_total_harga'] ?? 0);
            }

            $query = $activeTable->baris()->orderBy('urutan');
            if ($search !== '') {
                $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
            }

            foreach ($columns as $idx => $colName) {
                $uniqueVals = $allBaris->map(fn ($b) => trim((string) ($b->data[$colName] ?? '')))
                    ->filter(fn ($v) => $v !== '' && $v !== '-')
                    ->unique()
                    ->sort()
                    ->values();

                if ($uniqueVals->count() >= 1 && $uniqueVals->count() <= 50) {
                    $columnFilterOptions[$colName] = $uniqueVals->all();
                }

                $paramKey  = 'f_col_' . $idx;
                $filterVal = trim((string) $request->get($paramKey, ''));
                if ($filterVal !== '') {
                    $activeColumnFilters[$paramKey] = $filterVal;
                    $query->whereRaw(
                        "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                        ['$."' . $colName . '"', '%' . mb_strtolower($filterVal) . '%']
                    );
                }
            }

            $rows = $query->paginate(20)->withQueryString();

            $tableWordFiles = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->where('parent_id', $activeTable->id)
                ->orderByDesc('id')
                ->get();

            $rowIds = $rows->getCollection()->pluck('id')->all();
            $rowWordFilesMap = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')
                ->whereIn('parent_id', $rowIds)
                ->orderByDesc('id')
                ->get()
                ->groupBy('parent_id');
        } else {
            $rows = collect();
            $tableWordFiles = collect();
            $rowWordFilesMap = collect();
        }

        $mustahikSourceTables = MustahikProgramSync::getMustahikSourceTables($activeProgramKey);

        $allScopes = [];
        foreach ($catalog as $bData) {
            foreach ($bData['programs'] as $pKey => $pData) {
                $allScopes[$pKey] = ProgramCatalog::scopeFor($pKey);
            }
        }

        $tablesByScope = ArsipDataMaster::whereIn('scope', array_values($allScopes))
            ->get(['id', 'scope'])
            ->groupBy('scope');

        $allTableIds = $tablesByScope->flatten()->pluck('id')->all();
        $wordCountsByTable = !empty($allTableIds)
            ? ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->whereIn('parent_id', $allTableIds)
                ->selectRaw('parent_id, COUNT(*) as total')
                ->groupBy('parent_id')
                ->pluck('total', 'parent_id')
            : collect();

        $programStats = [];
        foreach ($allScopes as $pKey => $pScope) {
            $scopeTables = $tablesByScope->get($pScope, collect());
            $programStats[$pKey] = [
                'tables_count' => $scopeTables->count(),
                'words_count'  => (int) $scopeTables->sum(fn ($t) => (int) ($wordCountsByTable[$t->id] ?? 0)),
            ];
        }

        return view('bidang2.berkas-program.index', compact(
            'catalog',
            'activeBidangKey',
            'activeBidang',
            'activeProgramKey',
            'activeProgram',
            'programTables',
            'activeTable',
            'activeTableId',
            'columns',
            'rows',
            'search',
            'columnFilterOptions',
            'activeColumnFilters',
            'tableWordFiles',
            'rowWordFilesMap',
            'programStats',
            'summaryStats',
            'mustahikSourceTables'
        ));
    }

    public function syncFromMustahik(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'          => 'required|string',
            'table_id'         => 'nullable|integer',
            'source_table_id'  => 'nullable|integer',
            'replace_existing' => 'nullable|boolean',
        ]);

        $programKey = $request->input('program');
        $program    = ProgramCatalog::findProgram($programKey);
        abort_unless($program !== null, 404);

        if (!$request->filled('table_id')) {
            MustahikProgramSync::ensureAndSyncMustahikTables($program);
            $firstTable = ArsipDataMaster::where('scope', ProgramCatalog::scopeFor($programKey))->orderBy('id', 'asc')->first();

            return redirect()->route('bidang2.berkas-program.index', [
                'bidang'   => $program['bidang'],
                'program'  => $programKey,
                'table_id' => $firstTable?->id,
            ])->with('success', "Tabel pendukung untuk {$program['name']} berhasil diinisialisasi dan disinkronkan.");
        }

        $table = ArsipDataMaster::where('id', $request->input('table_id'))
            ->where('scope', ProgramCatalog::scopeFor($programKey))
            ->firstOrFail();

        $sourceTableId = $request->filled('source_table_id') ? (int) $request->input('source_table_id') : null;
        $names = MustahikProgramSync::extractMustahikNames($programKey, $sourceTableId);

        if (empty($names)) {
            return back()->with('error', 'Belum ditemukan data Nama Lengkap Mustahik pada tabel sumber Arsip Data Mustahik yang dipilih.');
        }

        $cols = $table->kolom ?? [];
        if (!in_array('Nama Lengkap Mustahik', $cols, true)) {
            $table->kolom = ProgramCatalog::STANDARD_COLUMNS;
            $table->save();
        }

        if ($request->boolean('replace_existing')) {
            $table->baris()->delete();
        }

        $existingNamesLower = $table->baris()->get()
            ->map(fn ($b) => mb_strtolower(trim((string) ($b->data['Nama Lengkap Mustahik'] ?? ''))))
            ->filter()
            ->all();

        $nextUrutan = ((int) $table->baris()->max('urutan')) + 1;
        $added = 0;

        foreach ($names as $mName) {
            $mLower = mb_strtolower(trim($mName));
            if (!in_array($mLower, $existingNamesLower, true)) {
                ArsipDataMasterBaris::create([
                    'arsip_id' => $table->id,
                    'data'     => MustahikProgramSync::buildRowData($mName, 0, [], ''),
                    'urutan'   => $nextUrutan++,
                ]);
                $existingNamesLower[] = $mLower;
                $added++;
            }
        }

        $table->update(['jumlah_baris' => $table->baris()->count()]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $table->id,
        ])->with('success', "Berhasil menarik & menyinkronkan {$added} Nama Lengkap Mustahik dari Arsip Data Mustahik ke tabel [{$table->nama_tabel}].");
    }

    public function showRincianBahan(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = ProgramCatalog::findProgram($programKey);
        $catalog    = ProgramCatalog::catalog();
        $bidang     = $program ? $catalog[$program['bidang']] : $catalog['ekonomi'];

        $namaMustahik    = $baris->data['Nama Lengkap Mustahik'] ?? MustahikProgramSync::extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        if (empty($itemsBahan)) {
            $itemsBahan = [
                ['nama_bahan' => '', 'harga' => ''],
                ['nama_bahan' => '', 'harga' => ''],
            ];
        }

        $siblingRows = $table->baris()->orderBy('urutan')->get();

        return view('bidang2.berkas-program.rincian-bahan', compact(
            'table',
            'baris',
            'program',
            'bidang',
            'namaMustahik',
            'danaDianggarkan',
            'catatanAnggaran',
            'itemsBahan',
            'siblingRows'
        ));
    }

    public function saveRincianBahan(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $request->validate([
            'nama_mustahik'    => 'required|string|max:255',
            'dana_dianggarkan' => 'nullable|string',
            'catatan_anggaran' => 'nullable|string|max:500',
            'bahan_nama'       => 'nullable|array',
            'bahan_harga'      => 'nullable|array',
            'submit_action'    => 'nullable|string',
        ]);

        $namaMustahik    = trim((string) $request->input('nama_mustahik'));
        $danaDianggarkan = max(0.0, IndonesianParser::number($request->input('dana_dianggarkan', '0')));
        $catatanAnggaran = trim((string) $request->input('catatan_anggaran', ''));

        $bahanNamaList  = $request->input('bahan_nama', []);
        $bahanHargaList = $request->input('bahan_harga', []);

        $itemsBahan = [];
        foreach ($bahanNamaList as $idx => $bNama) {
            $bNamaClean  = trim((string) $bNama);
            $bHargaClean = max(0.0, IndonesianParser::number($bahanHargaList[$idx] ?? '0'));

            if ($bNamaClean !== '' || $bHargaClean > 0) {
                $itemsBahan[] = [
                    'nama_bahan' => $bNamaClean !== '' ? $bNamaClean : ('Bahan ' . (count($itemsBahan) + 1)),
                    'harga'      => $bHargaClean,
                ];
            }
        }

        $currentCols = $table->kolom ?? [];
        foreach (ProgramCatalog::STANDARD_COLUMNS as $stdCol) {
            if (!in_array($stdCol, $currentCols, true)) {
                $currentCols[] = $stdCol;
            }
        }
        if ($currentCols !== ($table->kolom ?? [])) {
            $table->kolom = $currentCols;
            $table->save();
        }

        $newRowData = array_merge(
            is_array($baris->data) ? $baris->data : [],
            MustahikProgramSync::buildRowData($namaMustahik, $danaDianggarkan, $itemsBahan, $catatanAnggaran)
        );
        $baris->update(['data' => $newRowData]);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = ProgramCatalog::findProgram($programKey);

        ActivityLog::record(
            'update',
            'bidang_2',
            (string) $baris->id,
            "Simpan Daftar Rincian Harga Bahan Mustahik [{$namaMustahik}] pada program [" . ($program['name'] ?? '-') . "]"
        );

        $submitAction = $request->input('submit_action', 'save');
        if ($submitAction === 'export_excel') {
            return $this->exportRowExcel($table, $baris->fresh());
        }
        if ($submitAction === 'export_word_all') {
            return $this->exportTable(new Request(['format' => 'word']), $table->fresh());
        }
        if ($submitAction === 'export_word_single') {
            return $this->exportRowWord($table, $baris->fresh());
        }

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'] ?? 'ekonomi',
            'program'  => $programKey ?: 'z_mart',
            'table_id' => $table->id,
        ])->with('success', "Daftar Rincian Harga Bahan untuk Mustahik [{$namaMustahik}] berhasil disimpan! (Total Harga Bahan: " . $newRowData['Total Harga Bahan Otomatis (Rp)'] . " | Dana Dianggarkan: " . $newRowData['Rincian Dana yang Dianggarkan (Rp)'] . ").");
    }

    public function exportRowExcel(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        return ProgramExporter::exportRowExcel($table, $baris);
    }

    public function exportTable(Request $request, ArsipDataMaster $table)
    {
        $this->assertProgramTable($table);

        return ProgramExporter::exportTable($request, $table);
    }

    public function exportRowWord(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        return ProgramExporter::exportRowWord($table, $baris);
    }

    public function importExcel(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'     => 'required|string',
            'file_excel'  => 'required|file|max:15360',
            'target_mode' => 'required|in:only_names_active,new_table,append_active',
            'nama_tabel'  => 'nullable|string|max:120',
            'table_id'    => 'nullable|integer',
        ]);

        $programKey = $request->input('program');
        $program    = ProgramCatalog::findProgram($programKey);
        abort_unless($program !== null, 404, 'Program tidak ditemukan.');

        $file = $request->file('file_excel');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            return back()->with('error', 'Format file harus berupa Excel (.xlsx, .xls) atau CSV (.csv).');
        }

        try {
            $parsedRows = Xlsx::read($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca berkas Excel: ' . $e->getMessage());
        }

        if (empty($parsedRows) || count($parsedRows) < 2) {
            return back()->with('error', 'Berkas Excel harus memiliki minimal 1 baris judul kolom (header) dan 1 baris data.');
        }

        $headerRow = $parsedRows[0];
        $maxCol    = max(array_keys($headerRow));

        $kolom = [];
        $headerMap = [];
        for ($i = 0; $i <= $maxCol; $i++) {
            $colName = trim((string) ($headerRow[$i] ?? '')) ?: ('Kolom ' . ($i + 1));
            $unique = $colName;
            $c = 2;
            while (in_array($unique, $kolom)) {
                $unique = $colName . ' ' . $c++;
            }
            $kolom[] = $unique;
            $headerMap[$i] = $unique;
        }

        $dataRows = array_slice($parsedRows, 1);
        $scope    = ProgramCatalog::scopeFor($programKey);

        if ($request->input('target_mode') === 'only_names_active' && $request->filled('table_id')) {
            $arsip = ArsipDataMaster::where('id', $request->input('table_id'))->where('scope', $scope)->firstOrFail();
            $nameColIdx = array_search(MustahikProgramSync::detectNameColumn($kolom), $headerMap, true);
            $nameColIdx = $nameColIdx === false ? 0 : $nameColIdx;

            $urutan = ((int) $arsip->baris()->max('urutan')) + 1;
            $added = 0;
            foreach ($dataRows as $r) {
                $rawName = trim((string) ($r[$nameColIdx] ?? ''));
                if (MustahikProgramSync::isValidMustahikName($rawName)) {
                    ArsipDataMasterBaris::create([
                        'arsip_id' => $arsip->id,
                        'data'     => MustahikProgramSync::buildRowData($rawName, 0, [], ''),
                        'urutan'   => $urutan++,
                    ]);
                    $added++;
                }
            }
            $arsip->update(['jumlah_baris' => $arsip->baris()->count()]);

            return redirect()->route('bidang2.berkas-program.index', [
                'bidang'   => $program['bidang'],
                'program'  => $programKey,
                'table_id' => $arsip->id,
            ])->with('success', "Berhasil mengambil {$added} Nama Lengkap Mustahik dari berkas Excel ke tabel [{$arsip->nama_tabel}].");
        }

        if ($request->input('target_mode') === 'append_active' && $request->filled('table_id')) {
            $arsip = ArsipDataMaster::where('id', $request->input('table_id'))->where('scope', $scope)->firstOrFail();
            $existingCols = $arsip->kolom ?? [];
            foreach ($kolom as $k) {
                if (!in_array($k, $existingCols)) {
                    $existingCols[] = $k;
                }
            }
            $arsip->kolom = $existingCols;
            $arsip->save();

            $urutan = ((int) $arsip->baris()->max('urutan')) + 1;
            $added = 0;
            foreach ($dataRows as $r) {
                $baris = array_fill_keys($existingCols, '');
                $hasData = false;
                foreach ($headerMap as $idx => $colName) {
                    $val = isset($r[$idx]) ? trim((string) $r[$idx]) : '';
                    $baris[$colName] = $val;
                    if ($val !== '') {
                        $hasData = true;
                    }
                }
                if ($hasData) {
                    ArsipDataMasterBaris::create([
                        'arsip_id' => $arsip->id,
                        'data'     => $baris,
                        'urutan'   => $urutan++,
                    ]);
                    $added++;
                }
            }
            $arsip->update(['jumlah_baris' => $arsip->baris()->count()]);

            return redirect()->route('bidang2.berkas-program.index', [
                'bidang'   => $program['bidang'],
                'program'  => $programKey,
                'table_id' => $arsip->id,
            ])->with('success', "Berhasil menambahkan {$added} baris data dari Excel ke tabel [{$arsip->nama_tabel}].");
        }

        $namaTabel = trim((string) $request->input('nama_tabel'));
        if ($namaTabel === '') {
            $namaTabel = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . ' - ' . mb_strtoupper($program['short_name']);
        }
        $namaTabel = mb_strtoupper($namaTabel);

        $nameColIdx = array_search(MustahikProgramSync::detectNameColumn($kolom), $headerMap, true);
        $nameColIdx = $nameColIdx === false ? 0 : $nameColIdx;

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => $namaTabel,
            'deskripsi'          => 'Tabel mustahik & rincian harga bahan program ' . $program['name'] . ' (Diimpor pada ' . now()->isoFormat('D MMM Y HH:mm') . ')',
            'kolom'              => ProgramCatalog::STANDARD_COLUMNS,
            'bidang'             => '2',
            'scope'              => $scope,
            'is_mustahik_source' => false,
            'jumlah_baris'       => 0,
            'created_by'         => auth()->id(),
        ]);

        $urutan = 1;
        foreach ($dataRows as $r) {
            $rawName = trim((string) ($r[$nameColIdx] ?? ''));
            if (MustahikProgramSync::isValidMustahikName($rawName)) {
                ArsipDataMasterBaris::create([
                    'arsip_id' => $arsip->id,
                    'data'     => MustahikProgramSync::buildRowData($rawName, 0, [], ''),
                    'urutan'   => $urutan++,
                ]);
            }
        }
        $arsip->update(['jumlah_baris' => $urutan - 1]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $arsip->id,
        ])->with('success', "Tabel [{$arsip->nama_tabel}] berhasil dibuat dengan {$arsip->jumlah_baris} Nama Lengkap Mustahik.");
    }

    public function importWord(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'       => 'required|string',
            'table_id'      => 'required|integer',
            'word_file'     => 'required|file|max:20480',
            'judul_dokumen' => 'nullable|string|max:150',
            'extract_mode'  => 'nullable|in:attach_only,append_rows,new_table',
        ]);

        $programKey = $request->input('program');
        $program    = ProgramCatalog::findProgram($programKey);
        abort_unless($program !== null, 404);

        $scope = ProgramCatalog::scopeFor($programKey);
        $table = ArsipDataMaster::where('id', $request->input('table_id'))->where('scope', $scope)->firstOrFail();

        $file = $request->file('word_file');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['doc', 'docx'])) {
            return back()->with('error', 'Format berkas harus berupa dokumen Microsoft Word (.doc atau .docx).');
        }

        $originalName = $file->getClientOriginalName();
        $judul        = trim((string) $request->input('judul_dokumen')) ?: pathinfo($originalName, PATHINFO_FILENAME);

        $safeName   = 'WORD_PROG_' . strtoupper($programKey) . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $storedPath = $file->storeAs('arsip/bidang2/berkas_program_word', $safeName, ArsipFileController::DISK);

        $lampiran = ArsipLampiranFile::create([
            'parent_type' => 'berkas_tabel_word',
            'parent_id'   => $table->id,
            'file_path'   => $storedPath,
            'file_name'   => $originalName,
            'file_title'  => $judul,
            'file_size'   => $file->getSize(),
            'mime_type'   => $file->getMimeType() ?: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'uploaded_by' => auth()->id(),
            'created_at'  => now(),
        ]);

        $extractMode   = $request->input('extract_mode', 'attach_only');
        $extractedMsg  = '';
        $targetTableId = $table->id;

        if ($ext === 'docx' && in_array($extractMode, ['append_rows', 'new_table'], true)) {
            $fullPath  = Storage::disk(ArsipFileController::DISK)->path($storedPath);
            $extracted = DocxGenerator::extractTablesFromDocx($fullPath);

            if (!empty($extracted['headers']) && !empty($extracted['rows'])) {
                $nameCol = MustahikProgramSync::detectNameColumn($extracted['headers']);

                if ($extractMode === 'new_table') {
                    $newTable = ArsipDataMaster::create([
                        'nama_tabel'         => mb_strtoupper($judul . ' - ' . $program['short_name']),
                        'deskripsi'          => 'Tabel hasil impor dokumen Word (' . $originalName . ') pada program ' . $program['name'],
                        'kolom'              => ProgramCatalog::STANDARD_COLUMNS,
                        'bidang'             => '2',
                        'scope'              => $scope,
                        'is_mustahik_source' => false,
                        'jumlah_baris'       => 0,
                        'created_by'         => auth()->id(),
                    ]);

                    $u = 1;
                    foreach ($extracted['rows'] as $rData) {
                        $mName = trim((string) ($rData[$nameCol] ?? reset($rData) ?? ''));
                        if (MustahikProgramSync::isValidMustahikName($mName)) {
                            ArsipDataMasterBaris::create([
                                'arsip_id' => $newTable->id,
                                'data'     => MustahikProgramSync::buildRowData($mName, 0, [], ''),
                                'urutan'   => $u++,
                            ]);
                        }
                    }
                    $newTable->update(['jumlah_baris' => $u - 1]);
                    $lampiran->update(['parent_id' => $newTable->id]);
                    $targetTableId = $newTable->id;
                    $extractedMsg  = ' Daftar nama dari dalam tabel Word berhasil dibuat menjadi tabel baru!';
                } elseif ($extractMode === 'append_rows') {
                    $urutan = ((int) $table->baris()->max('urutan')) + 1;
                    $added  = 0;
                    foreach ($extracted['rows'] as $rData) {
                        $mName = trim((string) ($rData[$nameCol] ?? reset($rData) ?? ''));
                        if (MustahikProgramSync::isValidMustahikName($mName)) {
                            ArsipDataMasterBaris::create([
                                'arsip_id' => $table->id,
                                'data'     => MustahikProgramSync::buildRowData($mName, 0, [], ''),
                                'urutan'   => $urutan++,
                            ]);
                            $added++;
                        }
                    }
                    $table->update(['jumlah_baris' => $table->baris()->count()]);
                    $extractedMsg = " Sebanyak {$added} nama dari dokumen Word berhasil ditambahkan ke tabel!";
                }
            }
        }

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $targetTableId,
        ])->with('success', "Dokumen Word [{$judul}] berhasil diimpor pada tabel [{$table->nama_tabel}].{$extractedMsg}");
    }

    public function importRowWord(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $request->validate(['word_file' => 'required|file|max:15360']);

        $file = $request->file('word_file');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['doc', 'docx'])) {
            return back()->with('error', 'Format file harus .doc atau .docx.');
        }

        $originalName = $file->getClientOriginalName();
        $safeName     = 'WORD_ROW_' . $baris->id . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $storedPath   = $file->storeAs('arsip/bidang2/berkas_program_word', $safeName, ArsipFileController::DISK);

        ArsipLampiranFile::create([
            'parent_type' => 'berkas_baris_word',
            'parent_id'   => $baris->id,
            'file_path'   => $storedPath,
            'file_name'   => $originalName,
            'file_title'  => $originalName,
            'file_size'   => $file->getSize(),
            'mime_type'   => $file->getMimeType() ?: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'uploaded_by' => auth()->id(),
            'created_at'  => now(),
        ]);

        return back()->with('success', "Dokumen Word [{$originalName}] berhasil dilampirkan pada baris #{$baris->urutan}.");
    }

    public function downloadWordFile(ArsipLampiranFile $file)
    {
        abort_unless(in_array($file->parent_type, ['berkas_tabel_word', 'berkas_baris_word'], true), 404);
        $disk = ArsipFileController::diskFor($file->file_path);
        if (!$disk) {
            return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan.');
        }

        return Storage::disk($disk)->download($file->file_path, $file->file_name);
    }

    public function destroyWordFile(Request $request, ArsipLampiranFile $file)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless(in_array($file->parent_type, ['berkas_tabel_word', 'berkas_baris_word'], true), 404);

        $filePath = $file->file_path;
        $name = $file->file_title ?: $file->file_name;
        DB::transaction(function () use ($file, $filePath) {
            $file->delete();
            DB::afterCommit(static fn () => ArsipFileController::delete($filePath));
        });

        return back()->with('success', "Berkas Word [{$name}] berhasil dihapus.");
    }

    public function storeTable(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'         => 'required|string',
            'nama_tabel'      => 'required|string|max:120',
            'deskripsi'       => 'nullable|string|max:300',
            'source_table_id' => 'nullable|integer',
        ]);

        $programKey = $request->input('program');
        $program    = ProgramCatalog::findProgram($programKey);
        abort_unless($program !== null, 404);

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => mb_strtoupper(trim($request->input('nama_tabel'))),
            'deskripsi'          => $request->input('deskripsi') ?: ('Tabel pendukung ' . $program['name']),
            'kolom'              => ProgramCatalog::STANDARD_COLUMNS,
            'bidang'             => '2',
            'scope'              => ProgramCatalog::scopeFor($programKey),
            'is_mustahik_source' => false,
            'jumlah_baris'       => 0,
            'created_by'         => auth()->id(),
        ]);

        $sourceTableId = $request->filled('source_table_id') ? (int) $request->input('source_table_id') : null;
        $names = MustahikProgramSync::extractMustahikNames($programKey, $sourceTableId);

        $urutan = 1;
        foreach ($names as $mName) {
            ArsipDataMasterBaris::create([
                'arsip_id' => $arsip->id,
                'data'     => MustahikProgramSync::buildRowData($mName, 0, [], ''),
                'urutan'   => $urutan++,
            ]);
        }
        $arsip->update(['jumlah_baris' => $urutan - 1]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $arsip->id,
        ])->with('success', "Tabel [{$arsip->nama_tabel}] berhasil dibuat dengan {$arsip->jumlah_baris} Nama Lengkap Mustahik.");
    }

    public function storeBaris(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);

        $namaMustahik = trim((string) $request->input('nama_mustahik', ''));
        if ($namaMustahik === '') {
            $cols = $request->input('cols', []);
            $namaMustahik = trim((string) ($cols[0] ?? ''));
        }
        if ($namaMustahik === '') {
            return back()->with('error', 'Nama Lengkap Mustahik wajib diisi.');
        }

        $dana = max(0.0, IndonesianParser::number($request->input('dana_dianggarkan', '0')));
        $nextUrutan = ((int) $table->baris()->max('urutan')) + 1;

        $baris = ArsipDataMasterBaris::create([
            'arsip_id' => $table->id,
            'data'     => MustahikProgramSync::buildRowData($namaMustahik, $dana, [], ''),
            'urutan'   => $nextUrutan,
        ]);
        $table->update(['jumlah_baris' => $table->baris()->count()]);

        if ($request->boolean('open_rincian')) {
            return redirect()->route('bidang2.berkas-program.baris.rincian', [$table->id, $baris->id]);
        }

        return back()->with('success', "Mustahik [{$namaMustahik}] berhasil ditambahkan ke tabel [{$table->nama_tabel}].");
    }

    public function updateBaris(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $kolom  = $table->kolom ?? ProgramCatalog::STANDARD_COLUMNS;
        $inputs = $request->input('cols', []);
        $data   = is_array($baris->data) ? $baris->data : [];

        foreach ($kolom as $idx => $colName) {
            if (isset($inputs[$idx])) {
                $data[$colName] = trim((string) $inputs[$idx]);
            }
        }
        $baris->update(['data' => $data]);

        return back()->with('success', "Data baris #{$baris->urutan} berhasil diperbarui.");
    }

    public function destroyBaris(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $no = $baris->urutan;
        DB::transaction(function () use ($table, $baris) {
            $rowWords = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')->where('parent_id', $baris->id);
            $paths = (clone $rowWords)->pluck('file_path')->filter()->all();
            $rowWords->delete();
            $baris->delete();
            $table->update(['jumlah_baris' => $table->baris()->count()]);

            DB::afterCommit(static function () use ($paths): void {
                foreach ($paths as $p) {
                    ArsipFileController::delete($p);
                }
            });
        });

        return back()->with('success', "Baris data #{$no} berhasil dihapus.");
    }

    public function batchDeleteBaris(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);

        $action = $request->input('action', 'selected');
        if ($action === 'all') {
            $rowIds = $table->baris()->pluck('id')->all();
            $count = count($rowIds);
            DB::transaction(function () use ($table, $rowIds) {
                $paths = [];
                if (!empty($rowIds)) {
                    $rowWords = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')->whereIn('parent_id', $rowIds);
                    $paths = (clone $rowWords)->pluck('file_path')->filter()->all();
                    $rowWords->delete();
                }
                $table->baris()->delete();
                $table->update(['jumlah_baris' => 0]);

                DB::afterCommit(static function () use ($paths): void {
                    foreach ($paths as $p) {
                        ArsipFileController::delete($p);
                    }
                });
            });

            return back()->with('success', "Seluruh baris data ({$count} baris) pada tabel [{$table->nama_tabel}] berhasil dihapus.");
        }

        $ids = array_values(array_filter(array_map('intval', (array) $request->input('ids', [])), fn ($id) => $id > 0));
        if (empty($ids)) {
            return back()->with('error', 'Pilih minimal 1 baris data untuk dihapus.');
        }

        $deleted = 0;
        DB::transaction(function () use ($table, $ids, &$deleted) {
            $rowIds = $table->baris()->whereIn('id', $ids)->pluck('id')->all();
            $paths = [];
            if (!empty($rowIds)) {
                $rowWords = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')->whereIn('parent_id', $rowIds);
                $paths = (clone $rowWords)->pluck('file_path')->filter()->all();
                $rowWords->delete();
                $deleted = $table->baris()->whereIn('id', $rowIds)->delete();
            }
            $table->update(['jumlah_baris' => $table->baris()->count()]);

            DB::afterCommit(static function () use ($paths): void {
                foreach ($paths as $p) {
                    ArsipFileController::delete($p);
                }
            });
        });

        return back()->with('success', "Berhasil menghapus {$deleted} baris data terpilih dari tabel [{$table->nama_tabel}].");
    }

    public function destroyTable(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        $this->assertProgramTable($table);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = ProgramCatalog::findProgram($programKey);
        $nama       = $table->nama_tabel;

        DB::transaction(function () use ($table) {
            $filesToDelete = [];
            $tableWords = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')->where('parent_id', $table->id);
            foreach ((clone $tableWords)->pluck('file_path')->filter() as $p) {
                $filesToDelete[] = $p;
            }
            $tableWords->delete();

            $rowIds = $table->baris()->pluck('id')->all();
            if (!empty($rowIds)) {
                $rowWords = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')->whereIn('parent_id', $rowIds);
                foreach ((clone $rowWords)->pluck('file_path')->filter() as $p) {
                    $filesToDelete[] = $p;
                }
                $rowWords->delete();
            }

            $table->baris()->delete();
            $table->delete();

            DB::afterCommit(static function () use ($filesToDelete): void {
                foreach ($filesToDelete as $filePath) {
                    ArsipFileController::delete($filePath);
                }
            });
        });

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'  => $program['bidang'] ?? 'ekonomi',
            'program' => $programKey ?: 'z_mart',
        ])->with('success', "Tabel [{$nama}] berhasil dihapus.");
    }
}
