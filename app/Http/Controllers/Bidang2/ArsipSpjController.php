<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\Controller;
use App\Models\ArsipDataMaster;
use App\Models\ArsipLampiranFile;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipPendistribusian;
use App\Support\Docx\DocxGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ArsipSpjController extends Controller
{
    private function modules(): array
    {
        return ['pendistribusian', 'pendayagunaan'];
    }

    public function spj(Request $request)
    {
        $rows = collect();
        if (in_array('pendistribusian', $this->modules())) {
            $rows = $rows->concat(
                ArsipPendistribusian::query()
                    ->where(function($q) {
                        $q->whereNotNull('file_lpj')->where('file_lpj', '!=', '');
                    })
                    ->when($request->filled('tahun'), fn ($q) => $q->where(function($sq) use ($request) {
                        $sq->whereYear('tanggal_penyaluran', $request->tahun)
                           ->orWhere(fn($ssq) => $ssq->whereNull('tanggal_penyaluran')->whereYear('tanggal_kegiatan', $request->tahun));
                    }))
                    ->when($request->filled('bulan'), fn ($q) => $q->where(function($sq) use ($request) {
                        $sq->whereMonth('tanggal_penyaluran', $request->bulan)
                           ->orWhere(fn($ssq) => $ssq->whereNull('tanggal_penyaluran')->whereMonth('tanggal_kegiatan', $request->bulan));
                    }))
                    ->get()
                    ->map(fn ($r) => [
                        'module' => 'pendistribusian',
                        'number' => $r->nomor_arsip,
                        'name' => $r->nama_kegiatan,
                        'recipient' => $r->nama_penerima_kelompok,
                        'date' => $r->tanggal_penyaluran ?: $r->tanggal_kegiatan ?: $r->created_at,
                        'path' => $r->file_lpj,
                        'id' => $r->id
                    ])
            );
        }
        if (in_array('pendayagunaan', $this->modules())) {
            $rows = $rows->concat(
                ArsipPendayagunaan::query()
                    ->where(function($q) {
                        $q->whereNotNull('file_dokumen')->where('file_dokumen', '!=', '');
                    })
                    ->when($request->filled('tahun'), fn ($q) => $q->where(function($sq) use ($request) {
                        $sq->whereYear('tanggal_penyerahan', $request->tahun)
                           ->orWhere(fn($ssq) => $ssq->whereNull('tanggal_penyerahan')->whereYear('tanggal_kegiatan', $request->tahun));
                    }))
                    ->when($request->filled('bulan'), fn ($q) => $q->where(function($sq) use ($request) {
                        $sq->whereMonth('tanggal_penyerahan', $request->bulan)
                           ->orWhere(fn($ssq) => $ssq->whereNull('tanggal_penyerahan')->whereMonth('tanggal_kegiatan', $request->bulan));
                    }))
                    ->get()
                    ->map(fn ($r) => [
                        'module' => 'pendayagunaan',
                        'number' => $r->nomor_arsip,
                        'name' => $r->nama_program,
                        'recipient' => $r->nama_mustahik_lembaga,
                        'date' => $r->tanggal_penyerahan ?: $r->tanggal_kegiatan ?: $r->created_at,
                        'path' => $r->file_dokumen,
                        'id' => $r->id
                    ])
            );
        }
        if ($request->filled('modul')) {
            $rows = $rows->where('module', strtolower($request->modul));
        }
        if ($request->filled('search')) {
            $rows = $rows->filter(fn ($r) => str_contains(mb_strtolower($r['number'].' '.$r['name'].' '.$r['recipient']), mb_strtolower($request->search)));
        }
        return view('bidang2.spj.index', ['rows' => $rows->sortByDesc('date')]);
    }

    public function mustahik(Request $request)
    {
        $rows = collect();

        // 1. Ambil data dari Pendayagunaan (Pemberdayaan/Produktif)
        $qDaya = ArsipPendayagunaan::query();
        if ($request->filled('tahun')) {
            $qDaya->where(function($q) use ($request) {
                $q->whereYear('tanggal_penyerahan', $request->tahun)
                  ->orWhere(fn($sq) => $sq->whereNull('tanggal_penyerahan')->whereYear('tanggal_kegiatan', $request->tahun));
            });
        }
        if ($request->filled('bulan')) {
            $qDaya->where(function($q) use ($request) {
                $q->whereMonth('tanggal_penyerahan', $request->bulan)
                  ->orWhere(fn($sq) => $sq->whereNull('tanggal_penyerahan')->whereMonth('tanggal_kegiatan', $request->bulan));
            });
        }
        $rows = $rows->concat($qDaya->get()->map(fn ($r) => [
            'module' => 'Pendayagunaan',
            'name' => $r->nama_mustahik_lembaga,
            'id' => $r->nik,
            'program' => $r->nama_program,
            'category' => $r->jenis_bantuan ?: 'Bantuan Produktif',
            'asnaf' => $r->asnaf,
            'desil' => null,
            'date' => $r->tanggal_penyerahan ?: $r->tanggal_kegiatan,
            'address' => $r->lokasi ?: $r->alamat,
            'note' => $r->catatan,
            'amount' => $r->nominal_bantuan,
            'status' => $r->status_proposal,
            'route' => 'bidang2.pendayagunaan',
            'key' => $r->id
        ]));

        // 2. Ambil data dari Pendistribusian (Darurat/Konsumtif)
        $qDist = ArsipPendistribusian::query();
        if ($request->filled('tahun')) {
            $qDist->where(function($q) use ($request) {
                $q->whereYear('tanggal_penyaluran', $request->tahun)
                  ->orWhere(fn($sq) => $sq->whereNull('tanggal_penyaluran')->whereYear('tanggal_kegiatan', $request->tahun));
            });
        }
        if ($request->filled('bulan')) {
            $qDist->where(function($q) use ($request) {
                $q->whereMonth('tanggal_penyaluran', $request->bulan)
                  ->orWhere(fn($sq) => $sq->whereNull('tanggal_penyaluran')->whereMonth('tanggal_kegiatan', $request->bulan));
            });
        }
        $rows = $rows->concat($qDist->get()->map(fn ($r) => [
            'module' => 'Pendistribusian',
            'name' => $r->nama_penerima_kelompok,
            'id' => null,
            'program' => $r->nama_kegiatan,
            'category' => 'Penerima / Kelompok',
            'asnaf' => $r->asnaf,
            'desil' => $r->desil,
            'date' => $r->tanggal_penyaluran ?: $r->tanggal_kegiatan,
            'address' => $r->lokasi_kegiatan ?: $r->alamat,
            'note' => $r->keterangan,
            'amount' => $r->total_anggaran,
            'status' => $r->status_proposal,
            'route' => 'bidang2.pendistribusian',
            'key' => $r->id
        ]));

        // Filter untuk data form input
        if ($request->filled('modul')) $rows = $rows->where('module', $request->modul);
        if ($request->filled('asnaf')) $rows = $rows->where('asnaf', $request->asnaf);
        if ($request->filled('status')) $rows = $rows->where('status', $request->status);
        if ($request->filled('search')) {
            $search = mb_strtolower($request->search);
            $rows = $rows->filter(fn ($r) => str_contains(mb_strtolower($r['name'].' '.$r['id'].' '.$r['program'].' '.$r['address'].' '.$r['category']), $search));
        }

        // 3. Data dari Tabel Impor Fleksibel (is_mustahik_source = true)
        // Dipisah dari $rows — ditampilkan dengan kolom ASLI dari file Excel, tanpa mapping
        $flexiTablesQuery = ArsipDataMaster::where('is_mustahik_source', true);

        // Filter modul untuk tabel fleksibel
        if ($request->filled('modul')) {
            $modulReq = strtolower($request->modul);
            $flexiTablesQuery->where(function($q) use ($modulReq) {
                $q->where('scope', $modulReq)
                  ->orWhereNull('scope');
            });
        }

        $flexiTables = $flexiTablesQuery->get()->map(function ($tabel) use ($request) {
            $query = $tabel->baris()->orderBy('urutan');

            // Filter search pada data fleksibel (cari di semua kolom JSON)
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->whereRaw("JSON_SEARCH(LOWER(data), 'one', LOWER(?), NULL, '\$.*') IS NOT NULL", [$s]);
                });
            }

            $barisList = $query->get();

            return [
                'id'         => $tabel->id,
                'model'      => $tabel,
                'nama_tabel' => $tabel->nama_tabel,
                'deskripsi'  => $tabel->deskripsi,
                'scope'      => $tabel->scope,
                'kolom'      => $tabel->kolom ?? [],   // kolom ASLI dari Excel
                'baris'      => $barisList,
                'jumlah'     => $barisList->count(),
            ];
        })->filter(fn($t) => count($t['kolom']) > 0);

        return view('bidang2.mustahik.index', [
            'rows'        => $rows->sortByDesc('date'),
            'flexiTables' => $flexiTables,
        ]);
    }

    /**
     * Export Word document for a specific SPJ record (real .docx via ZipArchive)
     */
    public function exportWord(Request $request, string $module, int $id)
    {
        // Validate module and authorization
        $module = strtolower($module);
        abort_unless(in_array($module, ['pendistribusian', 'pendayagunaan']), 404);
        
        $modelClass = $module === 'pendistribusian' ? ArsipPendistribusian::class : ArsipPendayagunaan::class;
        $record = $modelClass::findOrFail($id);

        // Authorization check - only pelaksana_pendistribusian and pelaksana_pendayagunaan (and admin/ketua/waka_2)
        abort_unless($request->user()->is_active && $request->user()->canAccessBidang('2'), 403);

        $isPendistribusian = $module === 'pendistribusian';

        // 1. Cek jika terdapat file Word asli/tersimpan di ArsipLampiranFile
        $wordDoc = ArsipLampiranFile::where('parent_type', 'spj_word_' . $module)
            ->where('parent_id', $id)
            ->latest()
            ->first();

        if ($wordDoc && Storage::disk('public')->exists($wordDoc->file_path)) {
            $dlName = $wordDoc->file_name ?: ('SPJ_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $record->nomor_arsip) . '.docx');
            return Storage::disk('public')->download($wordDoc->file_path, $dlName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ]);
        }

        // 2. Cek jika file_lpj atau file_dokumen utama adalah berkas Word (.docx / .doc)
        $mainFile = $isPendistribusian ? $record->file_lpj : $record->file_dokumen;
        if ($mainFile && Storage::disk('public')->exists($mainFile)) {
            $ext = strtolower(pathinfo($mainFile, PATHINFO_EXTENSION));
            if (in_array($ext, ['doc', 'docx'])) {
                $dlName = 'SPJ_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $record->nomor_arsip) . '.' . $ext;
                return Storage::disk('public')->download($mainFile, $dlName, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ]);
            }
        }

        // 3. Jika belum ada file Word tersimpan, generate Word secara otomatis on-the-fly
        $title = $isPendistribusian ? 'SURAT PERTANGGUNGJAWABAN PENYALURAN' : 'SURAT PERTANGGUNGJAWABAN PENDAYAGUNAAN';

        // Build fields
        $fields = $isPendistribusian ? [
            ['label' => 'Nomor Arsip', 'value' => $record->nomor_arsip],
            ['label' => 'Nama Kegiatan', 'value' => $record->nama_kegiatan],
            ['label' => 'Sub Kategori', 'value' => ucfirst(str_replace('_', ' ', $record->sub_kategori))],
            ['label' => 'Program RKAT', 'value' => ucfirst(str_replace('_', ' ', $record->program_rkat))],
            ['label' => 'Status Proposal', 'value' => ucfirst($record->status_proposal)],
            ['label' => 'Tanggal Kegiatan', 'value' => $record->tanggal_kegiatan ? \Carbon\Carbon::parse($record->tanggal_kegiatan)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Penyaluran', 'value' => $record->tanggal_penyaluran ? \Carbon\Carbon::parse($record->tanggal_penyaluran)->format('d/m/Y') : '-'],
            ['label' => 'Jenis Bencana', 'value' => $record->jenisBencana?->name ?? '-'],
            ['label' => 'Deskripsi Kejadian', 'value' => $record->deskripsi_kejadian ?? '-'],
            ['label' => 'Asnaf', 'value' => ucfirst($record->asnaf)],
            ['label' => 'Desil', 'value' => $record->desil ?? '-'],
            ['label' => 'Nama Penerima/Kelompok', 'value' => $record->nama_penerima_kelompok],
            ['label' => 'Jumlah KK/Jiwa', 'value' => $record->jumlah_kk_jiwa],
            ['label' => 'Lokasi Kegiatan', 'value' => $record->lokasi_kegiatan ?? '-'],
            ['label' => 'Alamat', 'value' => $record->alamat ?? '-'],
            ['label' => 'Anggaran Satuan', 'value' => $record->anggaran_satuan ? 'Rp ' . number_format($record->anggaran_satuan, 0, ',', '.') : '-'],
            ['label' => 'Jumlah Paket KK', 'value' => $record->jumlah_paket_kk ?? '-'],
            ['label' => 'Total Anggaran', 'value' => 'Rp ' . number_format($record->total_anggaran, 0, ',', '.')],
            ['label' => 'Sumber Dana', 'value' => ucfirst(str_replace('_', ' ', $record->sumber_dana))],
            ['label' => 'Keterangan', 'value' => $record->keterangan ?? '-'],
        ] : [
            ['label' => 'Nomor Arsip', 'value' => $record->nomor_arsip],
            ['label' => 'Nama Program', 'value' => $record->nama_program],
            ['label' => 'Sub Kategori', 'value' => ucfirst(str_replace('_', ' ', $record->sub_kategori))],
            ['label' => 'Program RKAT', 'value' => ucfirst(str_replace('_', ' ', $record->program_rkat))],
            ['label' => 'Jenis Program', 'value' => $record->jenisProgram?->name ?? '-'],
            ['label' => 'Status Proposal', 'value' => ucfirst($record->status_proposal)],
            ['label' => 'Nama Mustahik/Lembaga', 'value' => $record->nama_mustahik_lembaga],
            ['label' => 'NIK', 'value' => $record->nik ?? '-'],
            ['label' => 'Telepon', 'value' => $record->telepon ?? '-'],
            ['label' => 'Alamat', 'value' => $record->alamat ?? '-'],
            ['label' => 'Lokasi', 'value' => $record->lokasi ?? '-'],
            ['label' => 'Jenis Bantuan', 'value' => $record->jenis_bantuan],
            ['label' => 'Tanggal Kegiatan', 'value' => $record->tanggal_kegiatan ? \Carbon\Carbon::parse($record->tanggal_kegiatan)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Laporan Masuk', 'value' => $record->tanggal_laporan_masuk ? \Carbon\Carbon::parse($record->tanggal_laporan_masuk)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Penyerahan', 'value' => $record->tanggal_penyerahan ? \Carbon\Carbon::parse($record->tanggal_penyerahan)->format('d/m/Y') : '-'],
            ['label' => 'Asnaf', 'value' => ucfirst($record->asnaf)],
            ['label' => 'Nominal Bantuan', 'value' => 'Rp ' . number_format($record->nominal_bantuan, 0, ',', '.')],
            ['label' => 'Jumlah Penerima', 'value' => $record->jumlah_penerima],
            ['label' => 'Catatan', 'value' => $record->catatan ?? '-'],
        ];

        // Collect attachment files (images and others)
        $lampiranFiles = ArsipLampiranFile::where('parent_type', $module)
            ->where('parent_id', $id)
            ->get();

        $attachments = [];
        foreach ($lampiranFiles as $lf) {
            $realPath = Storage::disk('public')->exists($lf->file_path)
                ? Storage::disk('public')->path($lf->file_path)
                : '';
            $attachments[] = [
                'type' => $lf->mime_type ?? pathinfo($lf->file_name, PATHINFO_EXTENSION),
                'name' => $lf->file_name,
                'size' => $lf->file_size ? $this->formatFileSize($lf->file_size) : '-',
                'path' => $realPath,
            ];
        }

        // Collect uploaded SPJ Word documents
        $wordFiles = ArsipLampiranFile::where('parent_type', 'spj_word_' . $module)
            ->where('parent_id', $id)
            ->get()
            ->map(fn ($wf) => [
                'file_name' => $wf->file_name,
                'file_size' => $wf->file_size ? $this->formatFileSize($wf->file_size) : '-',
            ])
            ->toArray();

        // Build DOCX
        $generator = new DocxGenerator();
        $docxPath = $generator->create([
            'title'       => $title,
            'fields'      => $fields,
            'attachments' => $attachments,
            'word_files'  => $wordFiles,
            'creator'     => $record->creator?->name ?? 'System',
            'created_at'  => $record->created_at ? \Carbon\Carbon::parse($record->created_at)->format('d/m/Y H:i') : '-',
        ]);

        $filename = 'SPJ_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $record->nomor_arsip) . '_' . date('Ymd') . '.docx';

        return response()->download($docxPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Format file size to human-readable string
     */
    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * Import/Upload Word document for a specific SPJ record
     */
    public function importWord(Request $request, string $module, int $id)
    {
        // Validate module and authorization
        $module = strtolower($module);
        abort_unless(in_array($module, ['pendistribusian', 'pendayagunaan']), 404);
        
        $modelClass = $module === 'pendistribusian' ? ArsipPendistribusian::class : ArsipPendayagunaan::class;
        $record = $modelClass::findOrFail($id);

        // Authorization check - only pelaksana_pendistribusian and pelaksana_pendayagunaan (and admin/ketua/waka_2) can EDIT
        abort_unless($request->user()->is_active && $request->user()->canEditBidang('2'), 403);

        $request->validate([
            'word_file' => 'required|file|mimes:doc,docx|max:15360', // 15MB max
        ]);

        $file = $request->file('word_file');
        $originalName = $file->getClientOriginalName();
        
        // Validate file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['doc', 'docx'])) {
            throw ValidationException::withMessages(['word_file' => 'Format file harus .doc atau .docx']);
        }

        // Store file
        $prefix = $module === 'pendistribusian' ? 'SPJ_PDS_' : 'SPJ_PDY_';
        $filename = $prefix . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $originalName);
        $path = $file->storeAs('arsip/bidang2/spj_word', $filename, 'public');

        // Update file utama pada record agar selalu terhubung di tabel SPJ
        if ($module === 'pendistribusian') {
            $record->file_lpj = $path;
            $record->save();
        } else {
            $record->file_dokumen = $path;
            $record->save();
        }

        // Save to ArsipLampiranFile with parent_type indicating SPJ Word document
        ArsipLampiranFile::create([
            'parent_type' => 'spj_word_' . $module,
            'parent_id' => $id,
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => $request->user()->id,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Dokumen Word SPJ berhasil diunggah dan terhubung ke arsip ' . $record->nomor_arsip);
    }

    /**
     * Download attached Word document for SPJ
     */
    public function downloadSpjWord(Request $request, string $module, int $id, ArsipLampiranFile $file)
    {
        $module = strtolower($module);
        abort_unless(in_array($module, ['pendistribusian', 'pendayagunaan']), 404);
        
        $modelClass = $module === 'pendistribusian' ? ArsipPendistribusian::class : ArsipPendayagunaan::class;
        $modelClass::findOrFail($id);

        abort_unless($file->parent_type === 'spj_word_' . $module && (int) $file->parent_id === $id, 404);
        abort_unless($request->user()->is_active && $request->user()->canAccessBidang('2'), 403);

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Generate compiled SPJ Word (.docx) document with multi-section photo layout
     */
    public function generateSpjDocx(Request $request)
    {
        abort_unless($request->user()->is_active && $request->user()->canAccessBidang('2'), 403);

        $request->validate([
            'modul'            => 'required|in:pendistribusian,pendayagunaan',
            'nomor_arsip'      => 'required|string|max:100',
            'nama_kegiatan'    => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'nama_penerima'    => 'required|string|max:255',
            'total_anggaran'   => 'nullable|string',
            'keterangan'       => 'nullable|string',
        ]);

        $modul = $request->input('modul');
        $nomorArsip = $request->input('nomor_arsip');
        $namaKegiatan = $request->input('nama_kegiatan');
        $tanggalKegiatan = $request->input('tanggal_kegiatan');
        $namaPenerima = $request->input('nama_penerima');
        $totalAnggaran = $request->input('total_anggaran') ?: 0;
        $totalAnggaranClean = ArsipPendistribusianController::parseCurrencyInput($totalAnggaran);
        $keterangan = $request->input('keterangan', '-');

        // Fields table on Cover / Page 1
        $fields = [
            ['label' => 'Nomor Registrasi SPJ', 'value' => $nomorArsip],
            ['label' => 'Modul Penyaluran', 'value' => $modul === 'pendistribusian' ? 'Pendistribusian (Konsumtif / Darurat)' : 'Pendayagunaan (Produktif / Pemberdayaan)'],
            ['label' => 'Nama Kegiatan Penyaluran', 'value' => $namaKegiatan],
            ['label' => 'Tanggal Penyaluran', 'value' => \Carbon\Carbon::parse($tanggalKegiatan)->isoFormat('dddd, D MMMM Y')],
            ['label' => 'Penerima Manfaat / Kelompok', 'value' => $namaPenerima],
            ['label' => 'Total Anggaran Realisasi', 'value' => 'Rp ' . number_format($totalAnggaranClean, 0, ',', '.')],
            ['label' => 'Keterangan / Catatan', 'value' => $keterangan ?: '-'],
        ];

        // Process sections & uploaded photos
        $sectionsInput = $request->input('sections', []);
        $filesInput = $request->file('sections', []);
        $processedSections = [];

        foreach ($sectionsInput as $idx => $sec) {
            $title = $sec['title'] ?? ('Kategori ' . ($idx + 1));
            $description = $sec['description'] ?? '';
            $images = [];

            // Check if there are uploaded files for this section
            if (isset($filesInput[$idx]['images']) && is_array($filesInput[$idx]['images'])) {
                foreach ($filesInput[$idx]['images'] as $imgFile) {
                    if ($imgFile && $imgFile->isValid()) {
                        // Store image file in storage/app/public/arsip/bidang2/spj_photos/
                        $filename = 'SPJ_' . time() . '_' . uniqid() . '.' . $imgFile->getClientOriginalExtension();
                        $storedPath = $imgFile->storeAs('arsip/bidang2/spj_photos', $filename, 'public');
                        $fullPath = storage_path('app/public/' . $storedPath);

                        $images[] = [
                            'path' => $fullPath,
                            'name' => $imgFile->getClientOriginalName(),
                            'caption' => pathinfo($imgFile->getClientOriginalName(), PATHINFO_FILENAME),
                        ];
                    }
                }
            }

            $processedSections[] = [
                'title' => $title,
                'description' => $description,
                'images' => $images,
            ];
        }

        $docData = [
            'title'       => 'SURAT PERTANGGUNGJAWABAN (SPJ) PENYALURAN ZIS',
            'fields'      => $fields,
            'sections'    => $processedSections,
            'creator'     => $request->user()->name,
            'created_at'  => now()->isoFormat('D MMMM Y HH:mm'),
        ];

        $generator = new DocxGenerator();
        $tempDocx = $generator->create($docData);

        $downloadFilename = 'SPJ_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $nomorArsip) . '_' . date('Ymd_His') . '.docx';

        $actionType = $request->input('action_type', 'save');
        $shouldSave = ($actionType === 'save') || $request->boolean('simpan_ke_arsip');

        // Simpan ke database jika tombol "Simpan" ditekan atau opsi centang aktif
        if ($shouldSave && $request->user()->canEditBidang('2')) {
            $savedFilename = 'SPJ_GEN_' . time() . '_' . $downloadFilename;
            $savedPath = 'arsip/bidang2/spj_word/' . $savedFilename;
            Storage::disk('public')->put($savedPath, file_get_contents($tempDocx));

            if ($modul === 'pendistribusian') {
                $record = ArsipPendistribusian::create([
                    'sub_kategori' => 'kemanusiaan_bencana',
                    'program_rkat' => 'kemanusiaan',
                    'nomor_arsip' => $nomorArsip,
                    'status_proposal' => 'selesai',
                    'nama_kegiatan' => $namaKegiatan,
                    'tanggal_penyaluran' => $tanggalKegiatan,
                    'tanggal_kegiatan' => $tanggalKegiatan,
                    'asnaf' => 'miskin',
                    'nama_penerima_kelompok' => $namaPenerima,
                    'jumlah_kk_jiwa' => 1,
                    'jumlah_paket_kk' => 1,
                    'total_anggaran' => $totalAnggaranClean,
                    'sumber_dana' => 'baznas',
                    'file_lpj' => $savedPath,
                    'keterangan' => $keterangan ?: 'Disusun melalui generator Word SPJ.',
                    'created_by' => $request->user()->id,
                ]);
            } else {
                $record = ArsipPendayagunaan::create([
                    'sub_kategori' => 'ekonomi',
                    'program_rkat' => 'ekonomi',
                    'nomor_arsip' => $nomorArsip,
                    'status_proposal' => 'selesai',
                    'nama_program' => $namaKegiatan,
                    'tanggal_penyerahan' => $tanggalKegiatan,
                    'tanggal_kegiatan' => $tanggalKegiatan,
                    'asnaf' => 'miskin',
                    'jenis_bantuan' => 'Bantuan Produktif BAZNAS',
                    'nama_mustahik_lembaga' => $namaPenerima,
                    'nominal_bantuan' => $totalAnggaranClean,
                    'jumlah_penerima' => 1,
                    'file_dokumen' => $savedPath,
                    'catatan' => $keterangan ?: 'Disusun melalui generator Word SPJ.',
                    'created_by' => $request->user()->id,
                ]);
            }

            ArsipLampiranFile::create([
                'parent_type' => 'spj_word_' . $modul,
                'parent_id' => $record->id,
                'file_path' => $savedPath,
                'file_name' => $downloadFilename,
                'file_size' => filesize($tempDocx),
                'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'uploaded_by' => $request->user()->id,
                'created_at' => now(),
            ]);

            // Jika user memilih aksi "Simpan", arahkan kembali ke tabel arsip SPJ dengan pesan sukses
            if ($actionType === 'save') {
                if (file_exists($tempDocx)) {
                    @unlink($tempDocx);
                }
                return redirect()->route('bidang2.spj.index')->with('success', 'Dokumen SPJ [' . $nomorArsip . '] berhasil disimpan ke Daftar Berkas SPJ Terarsip! File Word (.docx) siap diunduh melalui tombol Unduh Word pada tabel.');
            }
        }

        return response()->download($tempDocx, $downloadFilename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Generate HTML content for SPJ Word document
     */
    private function generateSpjWordHtml($record, string $module): string
    {
        $isPendistribusian = $module === 'pendistribusian';
        $title = $isPendistribusian ? 'SURAT PERTANGGUNGJAWABAN PENYALURAN' : 'SURAT PERTANGGUNGJAWABAN PENDAYAGUNAAN';
        
        $fields = $isPendistribusian ? [
            ['label' => 'Nomor Arsip', 'value' => $record->nomor_arsip],
            ['label' => 'Nama Kegiatan', 'value' => $record->nama_kegiatan],
            ['label' => 'Sub Kategori', 'value' => ucfirst(str_replace('_', ' ', $record->sub_kategori))],
            ['label' => 'Program RKAT', 'value' => ucfirst(str_replace('_', ' ', $record->program_rkat))],
            ['label' => 'Status Proposal', 'value' => ucfirst($record->status_proposal)],
            ['label' => 'Tanggal Kegiatan', 'value' => $record->tanggal_kegiatan ? \Carbon\Carbon::parse($record->tanggal_kegiatan)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Penyaluran', 'value' => $record->tanggal_penyaluran ? \Carbon\Carbon::parse($record->tanggal_penyaluran)->format('d/m/Y') : '-'],
            ['label' => 'Jenis Bencana', 'value' => $record->jenisBencana?->name ?? '-'],
            ['label' => 'Deskripsi Kejadian', 'value' => $record->deskripsi_kejadian ?? '-'],
            ['label' => 'Asnaf', 'value' => ucfirst($record->asnaf)],
            ['label' => 'Desil', 'value' => $record->desil ?? '-'],
            ['label' => 'Nama Penerima/Kelompok', 'value' => $record->nama_penerima_kelompok],
            ['label' => 'Jumlah KK/Jiwa', 'value' => $record->jumlah_kk_jiwa],
            ['label' => 'Lokasi Kegiatan', 'value' => $record->lokasi_kegiatan ?? '-'],
            ['label' => 'Alamat', 'value' => $record->alamat ?? '-'],
            ['label' => 'Anggaran Satuan', 'value' => $record->anggaran_satuan ? 'Rp ' . number_format($record->anggaran_satuan, 0, ',', '.') : '-'],
            ['label' => 'Jumlah Paket KK', 'value' => $record->jumlah_paket_kk ?? '-'],
            ['label' => 'Total Anggaran', 'value' => 'Rp ' . number_format($record->total_anggaran, 0, ',', '.')],
            ['label' => 'Sumber Dana', 'value' => ucfirst(str_replace('_', ' ', $record->sumber_dana))],
            ['label' => 'Keterangan', 'value' => $record->keterangan ?? '-'],
        ] : [
            ['label' => 'Nomor Arsip', 'value' => $record->nomor_arsip],
            ['label' => 'Nama Program', 'value' => $record->nama_program],
            ['label' => 'Sub Kategori', 'value' => ucfirst(str_replace('_', ' ', $record->sub_kategori))],
            ['label' => 'Program RKAT', 'value' => ucfirst(str_replace('_', ' ', $record->program_rkat))],
            ['label' => 'Jenis Program', 'value' => $record->jenisProgram?->name ?? '-'],
            ['label' => 'Status Proposal', 'value' => ucfirst($record->status_proposal)],
            ['label' => 'Nama Mustahik/Lembaga', 'value' => $record->nama_mustahik_lembaga],
            ['label' => 'NIK', 'value' => $record->nik ?? '-'],
            ['label' => 'Telepon', 'value' => $record->telepon ?? '-'],
            ['label' => 'Alamat', 'value' => $record->alamat ?? '-'],
            ['label' => 'Lokasi', 'value' => $record->lokasi ?? '-'],
            ['label' => 'Jenis Bantuan', 'value' => $record->jenis_bantuan],
            ['label' => 'Tanggal Kegiatan', 'value' => $record->tanggal_kegiatan ? \Carbon\Carbon::parse($record->tanggal_kegiatan)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Laporan Masuk', 'value' => $record->tanggal_laporan_masuk ? \Carbon\Carbon::parse($record->tanggal_laporan_masuk)->format('d/m/Y') : '-'],
            ['label' => 'Tanggal Penyerahan', 'value' => $record->tanggal_penyerahan ? \Carbon\Carbon::parse($record->tanggal_penyerahan)->format('d/m/Y') : '-'],
            ['label' => 'Asnaf', 'value' => ucfirst($record->asnaf)],
            ['label' => 'Nominal Bantuan', 'value' => 'Rp ' . number_format($record->nominal_bantuan, 0, ',', '.')],
            ['label' => 'Jumlah Penerima', 'value' => $record->jumlah_penerima],
            ['label' => 'Catatan', 'value' => $record->catatan ?? '-'],
        ];

        $rowsHtml = '';
        foreach ($fields as $field) {
            $rowsHtml .= '<tr><td style="border:1px solid #ccc; padding:8px; background:#f5f5f5; width:30%; font-weight:bold;">' . $field['label'] . '</td><td style="border:1px solid #ccc; padding:8px;">' . $field['value'] . '</td></tr>';
        }

        $creator = $record->creator?->name ?? 'System';
        $createdAt = $record->created_at ? \Carbon\Carbon::parse($record->created_at)->format('d/m/Y H:i') : '-';

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{$title}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #164D3A; padding-bottom: 20px; }
        .header h1 { color: #164D3A; margin: 0; font-size: 24px; }
        .header p { color: #666; margin: 5px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .footer { margin-top: 40px; text-align: right; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BAZNAS KOTA GORONTALO</h1>
        <p>Badan Amil Zakat Nasional</p>
        <h2>{$title}</h2>
    </div>
    
    <table>
        {$rowsHtml}
    </table>

    <div class="footer">
        <p>Dicetak pada: " . date('d/m/Y H:i') . " WITA</p>
        <p>Data diinput oleh: {$creator} pada {$createdAt}</p>
        <p>Sistem Informasi Arsip Penerima dan Penyaluran Zakat (SIAPZ)</p>
    </div>
</body>
</html>
HTML;
    }
}
