<?php

namespace App\Support\BerkasProgram;

use App\Http\Controllers\ArsipFileController;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipLampiranFile;
use App\Support\Docx\DocxGenerator;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramExporter
{
    public static function exportRowExcel(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        $programKey      = str_replace('berkas_program_', '', (string) $table->scope);
        $program         = ProgramCatalog::findProgram($programKey);
        $namaMustahik    = $baris->data['Nama Lengkap Mustahik'] ?? MustahikProgramSync::extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $totalHarga      = (float) ($baris->data['_total_harga'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '-');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        $headers = [
            'No',
            'Nama Lengkap Mustahik',
            'Program Pendayagunaan',
            'Kolom Bahan',
            'Nama / Rincian Bahan',
            'Harga Bahan (Rp)',
            'Rincian Dana yang Dianggarkan (Rp)',
            'Keterangan Anggaran',
        ];

        $dataRows = [];
        if (empty($itemsBahan)) {
            $dataRows[] = [1, $namaMustahik, $program['name'] ?? '-', 'Bahan 1', '(Belum ada rincian bahan)', 0, $danaDianggarkan, $catatanAnggaran ?: '-'];
        } else {
            foreach ($itemsBahan as $idx => $item) {
                $no = $idx + 1;
                $dataRows[] = [
                    $no,
                    $idx === 0 ? $namaMustahik : '',
                    $idx === 0 ? ($program['name'] ?? '-') : '',
                    'Bahan ' . $no,
                    $item['nama_bahan'] ?? '-',
                    (float) ($item['harga'] ?? 0),
                    $idx === 0 ? $danaDianggarkan : '',
                    $idx === 0 ? ($catatanAnggaran ?: '-') : '',
                ];
            }
        }

        $dataRows[] = [
            '',
            $namaMustahik,
            '',
            'TOTAL OTOMATIS',
            'TOTAL HARGA BAHAN KESELURUHAN',
            $totalHarga,
            $danaDianggarkan,
            'Selisih / Sisa Anggaran: Rp ' . number_format($danaDianggarkan - $totalHarga, 0, ',', '.'),
        ];

        $safeMustahik = preg_replace('/[^a-zA-Z0-9_-]/', '_', $namaMustahik);
        $filename     = 'Rincian_Harga_Bahan_' . $safeMustahik . '_' . date('Ymd_His') . '.xlsx';

        return Xlsx::download($filename, $headers, $dataRows);
    }

    public static function exportTable(Request $request, ArsipDataMaster $table)
    {
        $format     = strtolower($request->get('format', 'excel'));
        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = ProgramCatalog::findProgram($programKey);

        $columns = $table->kolom ?? ProgramCatalog::STANDARD_COLUMNS;
        $search  = trim((string) $request->get('search', ''));

        $query = $table->baris()->orderBy('urutan');
        if ($search !== '') {
            $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
        }
        foreach ($columns as $idx => $colName) {
            $filterVal = trim((string) $request->get('f_col_' . $idx, ''));
            if ($filterVal !== '') {
                $query->whereRaw(
                    "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                    ['$."' . $colName . '"', '%' . mb_strtolower($filterVal) . '%']
                );
            }
        }

        $barisList = $query->get();
        $cleanTableName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $table->nama_tabel);

        $maxBahanCount = 0;
        $grandTotalAnggaran = 0.0;
        $grandTotalHargaBahan = 0.0;

        foreach ($barisList as $b) {
            $items = $b->data['_items_bahan'] ?? [];
            $maxBahanCount = max($maxBahanCount, count($items));
            $grandTotalAnggaran   += (float) ($b->data['_dana_dianggarkan'] ?? 0);
            $grandTotalHargaBahan += (float) ($b->data['_total_harga'] ?? 0);
        }

        if ($format === 'word' || $format === 'docx') {
            $rekapHeaders = [
                'Nama Lengkap Mustahik',
                'Rincian Dana yang Dianggarkan (Rp)',
                'Daftar Rincian Bahan & Harga',
                'Total Harga Bahan Otomatis (Rp)',
                'Sisa / Selisih Anggaran (Rp)',
            ];

            $rekapRows = [];
            $multipleGrids = [];

            foreach ($barisList as $idx => $b) {
                $noUrut          = $idx + 1;
                $namaMustahik    = $b->data['Nama Lengkap Mustahik'] ?? MustahikProgramSync::extractNameFromArbitraryRow($table, $b);
                $danaDianggarkan = (float) ($b->data['_dana_dianggarkan'] ?? 0);
                $totalHarga      = (float) ($b->data['_total_harga'] ?? 0);
                $selisih         = $danaDianggarkan - $totalHarga;
                $catatanAnggaran = (string) ($b->data['_catatan_anggaran'] ?? '');
                $itemsBahan      = $b->data['_items_bahan'] ?? [];

                $rincianTextParts = [];
                foreach ($itemsBahan as $bIdx => $it) {
                    $bNo = $bIdx + 1;
                    $rincianTextParts[] = "Bahan {$bNo}: " . ($it['nama_bahan'] ?? '-') . " (Rp " . number_format((float) ($it['harga'] ?? 0), 0, ',', '.') . ")";
                }
                $rincianSummary = !empty($rincianTextParts)
                    ? implode('; ', $rincianTextParts)
                    : ($b->data['Daftar Rincian Bahan & Harga'] ?? 'Belum ada rincian harga bahan');

                $rekapRows[] = [
                    $namaMustahik,
                    'Rp ' . number_format($danaDianggarkan, 0, ',', '.'),
                    $rincianSummary,
                    'Rp ' . number_format($totalHarga, 0, ',', '.'),
                    'Rp ' . number_format($selisih, 0, ',', '.'),
                ];

                $detailRows = [];
                if (empty($itemsBahan)) {
                    $detailRows[] = ['Bahan 1', '(Belum ada rincian bahan yang diinput)', 'Rp 0'];
                } else {
                    foreach ($itemsBahan as $bIdx => $it) {
                        $detailRows[] = [
                            'Bahan ' . ($bIdx + 1),
                            (string) ($it['nama_bahan'] ?? '-'),
                            'Rp ' . number_format((float) ($it['harga'] ?? 0), 0, ',', '.'),
                        ];
                    }
                }
                $detailRows[] = ['TOTAL OTOMATIS', 'TOTAL HARGA BAHAN KESELURUHAN', 'Rp ' . number_format($totalHarga, 0, ',', '.')];
                $detailRows[] = ['DANA ANGGARAN', 'RINCIAN DANA YANG DIANGGARKAN' . ($catatanAnggaran !== '' ? " ({$catatanAnggaran})" : ''), 'Rp ' . number_format($danaDianggarkan, 0, ',', '.')];
                $detailRows[] = ['SELISIH / SISA', 'SELISIH / SISA DANA YANG DIANGGARKAN', 'Rp ' . number_format($selisih, 0, ',', '.')];

                $multipleGrids[] = [
                    'heading'  => "RINCIAN MUSTAHIK #{$noUrut}: " . mb_strtoupper($namaMustahik),
                    'subtitle' => "Program: " . ($program['name'] ?? '-') . " | Rincian Dana yang Dianggarkan: Rp " . number_format($danaDianggarkan, 0, ',', '.') . " | Total Harga Bahan Otomatis: Rp " . number_format($totalHarga, 0, ',', '.'),
                    'headers'  => ['Kolom Bahan', 'Nama / Rincian Bahan', 'Harga Bahan (Rp)'],
                    'rows'     => $detailRows,
                ];
            }

            if (!empty($rekapRows)) {
                $rekapRows[] = [
                    'GRAND TOTAL KESELURUHAN (' . count($barisList) . ' MUSTAHIK)',
                    'Rp ' . number_format($grandTotalAnggaran, 0, ',', '.'),
                    'Rekapitulasi Seluruh Rincian Harga Bahan Mustahik',
                    'Rp ' . number_format($grandTotalHargaBahan, 0, ',', '.'),
                    'Rp ' . number_format($grandTotalAnggaran - $grandTotalHargaBahan, 0, ',', '.'),
                ];
            }

            $wordFiles = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->where('parent_id', $table->id)
                ->get()
                ->map(fn ($wf) => [
                    'file_name' => ($wf->file_title ? $wf->file_title . ' (' . $wf->file_name . ')' : $wf->file_name),
                ])->toArray();

            $docxPath = (new DocxGenerator())->create([
                'title'              => 'DAFTAR RINCIAN HARGA BAHAN & ANGGARAN MUSTAHIK - ' . mb_strtoupper($program['name'] ?? $table->nama_tabel),
                'fields'             => [
                    ['label' => 'Bidang Pendayagunaan', 'value' => $program ? ucfirst($program['bidang']) : 'Pendayagunaan BAZNAS'],
                    ['label' => 'Nama Program', 'value' => $program['name'] ?? '-'],
                    ['label' => 'Nama Tabel / Berkas', 'value' => $table->nama_tabel],
                    ['label' => 'Jumlah Mustahik Terdata', 'value' => count($barisList) . ' Orang Mustahik'],
                    ['label' => 'Total Keseluruhan Dana Dianggarkan', 'value' => 'Rp ' . number_format($grandTotalAnggaran, 0, ',', '.')],
                    ['label' => 'Total Keseluruhan Harga Bahan', 'value' => 'Rp ' . number_format($grandTotalHargaBahan, 0, ',', '.')],
                    ['label' => 'Tanggal Cetak / Ekspor', 'value' => now()->isoFormat('dddd, D MMMM Y HH:mm') . ' WITA'],
                ],
                'data_grid'          => [
                    'heading'  => 'I. REKAPITULASI DAFTAR MUSTAHIK & RINCIAN HARGA BAHAN (' . count($barisList) . ' MUSTAHIK)',
                    'subtitle' => 'Data lengkap seluruh nama mustahik beserta rincian dana yang dianggarkan dan total harga bahan otomatis.',
                    'headers'  => $rekapHeaders,
                    'rows'     => $rekapRows,
                ],
                'multiple_grids'     => $multipleGrids,
                'word_files'         => $wordFiles,
                'include_signatures' => true,
                'creator'            => auth()->user()->name ?? 'Pelaksana Dayaguna',
                'created_at'         => $table->created_at ? $table->created_at->format('d/m/Y H:i') : date('d/m/Y H:i'),
            ]);

            $filename = 'Word_Lengkap_' . $cleanTableName . '_' . date('Ymd_His') . '.docx';

            return response()->download($docxPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);
        }

        $numBahanCols = max(3, $maxBahanCount);
        $excelHeaders = [
            'No',
            'Nama Lengkap Mustahik',
            'Program Pendayagunaan',
            'Rincian Dana yang Dianggarkan (Rp)',
            'Keterangan Anggaran',
        ];
        for ($i = 1; $i <= $numBahanCols; $i++) {
            $excelHeaders[] = "Bahan {$i}";
            $excelHeaders[] = "Harga Bahan {$i} (Rp)";
        }
        $excelHeaders[] = 'Total Harga Bahan Otomatis (Rp)';
        $excelHeaders[] = 'Selisih / Sisa Anggaran (Rp)';

        $excelRows = [];
        foreach ($barisList as $idx => $b) {
            $namaMustahik    = $b->data['Nama Lengkap Mustahik'] ?? MustahikProgramSync::extractNameFromArbitraryRow($table, $b);
            $danaDianggarkan = (float) ($b->data['_dana_dianggarkan'] ?? 0);
            $totalHarga      = (float) ($b->data['_total_harga'] ?? 0);
            $catatanAnggaran = (string) ($b->data['_catatan_anggaran'] ?? '-');
            $itemsBahan      = $b->data['_items_bahan'] ?? [];

            $row = [$idx + 1, $namaMustahik, $program['name'] ?? '-', $danaDianggarkan, $catatanAnggaran ?: '-'];
            for ($i = 0; $i < $numBahanCols; $i++) {
                $row[] = $itemsBahan[$i]['nama_bahan'] ?? '';
                $row[] = isset($itemsBahan[$i]['harga']) ? (float) $itemsBahan[$i]['harga'] : '';
            }
            $row[] = $totalHarga;
            $row[] = $danaDianggarkan - $totalHarga;
            $excelRows[] = $row;
        }

        $filename = 'Excel_Lengkap_' . $cleanTableName . '_' . date('Ymd_His') . '.xlsx';

        return Xlsx::download($filename, $excelHeaders, $excelRows);
    }

    public static function exportRowWord(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        $attachedWord = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')
            ->where('parent_id', $baris->id)
            ->latest('id')
            ->first();

        if ($attachedWord && ($disk = ArsipFileController::diskFor($attachedWord->file_path))) {
            return Storage::disk($disk)->download($attachedWord->file_path, $attachedWord->file_name);
        }

        $programKey      = str_replace('berkas_program_', '', (string) $table->scope);
        $program         = ProgramCatalog::findProgram($programKey);
        $namaMustahik    = $baris->data['Nama Lengkap Mustahik'] ?? MustahikProgramSync::extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $totalHarga      = (float) ($baris->data['_total_harga'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '-');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        $fields = [
            ['label' => 'Nama Lengkap Mustahik', 'value' => $namaMustahik],
            ['label' => 'Program Pendayagunaan', 'value' => $program['name'] ?? 'Program Pendayagunaan'],
            ['label' => 'Dokumen / Tabel Sumber', 'value' => $table->nama_tabel],
            ['label' => 'Rincian Dana yang Dianggarkan', 'value' => 'Rp ' . number_format($danaDianggarkan, 0, ',', '.')],
            ['label' => 'Keterangan Dana Anggaran', 'value' => $catatanAnggaran ?: '-'],
            ['label' => 'Total Harga Bahan (Otomatis)', 'value' => 'Rp ' . number_format($totalHarga, 0, ',', '.')],
            ['label' => 'Sisa / Selisih Dana Anggaran', 'value' => 'Rp ' . number_format($danaDianggarkan - $totalHarga, 0, ',', '.')],
        ];

        $gridRows = [];
        if (empty($itemsBahan)) {
            $gridRows[] = ['Bahan 1', '(Belum ada rincian bahan)', 'Rp 0'];
        } else {
            foreach ($itemsBahan as $idx => $it) {
                $gridRows[] = [
                    'Bahan ' . ($idx + 1),
                    (string) ($it['nama_bahan'] ?? '-'),
                    'Rp ' . number_format((float) ($it['harga'] ?? 0), 0, ',', '.'),
                ];
            }
        }
        $gridRows[] = ['TOTAL OTOMATIS', 'TOTAL HARGA BAHAN KESELURUHAN', 'Rp ' . number_format($totalHarga, 0, ',', '.')];
        $gridRows[] = ['DANA ANGGARAN', 'RINCIAN DANA YANG DIANGGARKAN', 'Rp ' . number_format($danaDianggarkan, 0, ',', '.')];

        $docxPath = (new DocxGenerator())->create([
            'title'              => 'DAFTAR RINCIAN HARGA BAHAN MUSTAHIK - ' . mb_strtoupper($namaMustahik),
            'fields'             => $fields,
            'data_grid'          => [
                'heading' => 'DAFTAR RINCIAN HARGA BAHAN (' . mb_strtoupper($namaMustahik) . ')',
                'headers' => ['Kolom Bahan', 'Nama / Rincian Bahan', 'Harga Bahan (Rp)'],
                'rows'    => $gridRows,
            ],
            'include_signatures' => true,
            'creator'            => auth()->user()->name ?? 'Pelaksana Dayaguna',
            'created_at'         => now()->format('d/m/Y H:i'),
        ]);

        $safeMustahik = preg_replace('/[^a-zA-Z0-9_-]/', '_', $namaMustahik);
        $filename     = 'Word_Rincian_Bahan_' . $safeMustahik . '.docx';

        return response()->download($docxPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
