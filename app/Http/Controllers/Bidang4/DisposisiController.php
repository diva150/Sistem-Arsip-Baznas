<?php

namespace App\Http\Controllers\Bidang4;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipDisposisi;
use App\Models\ArsipSuratMasuk;
use App\Models\ArsipDataMaster;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use App\Support\WordTableHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DisposisiController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $pemberi = $request->get('pemberi_disposisi');

        $query = ArsipDisposisi::with(['suratMasuk', 'creator'])->whereYear('tanggal_disposisi', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_disposisi', $bulan);
        }

        if ($pemberi) {
            $query->where('pemberi_disposisi', $pemberi);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nomor_surat_rujukan', 'like', "%{$s}%")
                  ->orWhere('perihal', 'like', "%{$s}%")
                  ->orWhere('tujuan_disposisi', 'like', "%{$s}%")
                  ->orWhere('catatan_instruksi', 'like', "%{$s}%");
            });
        }

        $disposisiList = $query->latest('tanggal_disposisi')->latest('id')->paginate(15)->withQueryString();
        $flexiTables = ArsipDataMaster::where('scope', 'bidang4_disposisi')->latest()->get();

        ActivityLog::record('view', 'bidang_4', null, "Melihat daftar arsip lembar disposisi fisik Tahun {$tahun}");

        return view('bidang4.disposisi.index', compact('disposisiList', 'tahun', 'bulan', 'pemberi', 'flexiTables'));
    }

    public function create(Request $request)
    {
        $suratMasukId = $request->get('surat_masuk_id');
        $suratMasuk = null;
        if ($suratMasukId) {
            $suratMasuk = ArsipSuratMasuk::find($suratMasukId);
        }

        $suratMasukList = ArsipSuratMasuk::latest('tanggal_diterima')->take(50)->get();

        return view('bidang4.disposisi.create', compact('suratMasuk', 'suratMasukList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'surat_masuk_id' => 'nullable|exists:arsip_surat_masuk,id',
            'nomor_surat_rujukan' => 'required|string|max:100',
            'tanggal_disposisi' => 'required|date',
            'pemberi_disposisi' => 'required|string|max:100',
            'tujuan_disposisi' => 'required|string|max:150',
            'perihal' => 'required|string',
            'catatan_instruksi' => 'required|string',
            'link_google_drive' => 'nullable|string|max:1000',
            'file_lembar_disposisi' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_lembar_disposisi')) {
            $file = $request->file('file_lembar_disposisi');
            $filename = 'DISP_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_lembar_disposisi'] = $file->storeAs('arsip/bidang4/disposisi', $filename, 'public');
        }

        $data['created_by'] = Auth::id();

        $disposisi = ArsipDisposisi::create($data);

        ActivityLog::record(
            'create',
            'bidang_4',
            (string) $disposisi->id,
            "Mengarsipkan lembar fisik disposisi surat No. {$disposisi->nomor_surat_rujukan} dari {$disposisi->pemberi_disposisi}"
        );

        $route = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi.index' : 'bidang4.disposisi.index';
        return redirect()->route($route)->with('success', 'Arsip lembar disposisi fisik berhasil disimpan.');
    }

    public function show(ArsipDisposisi $disposisi)
    {
        $disposisi->load(['suratMasuk', 'creator']);
        return view('bidang4.disposisi.show', compact('disposisi'));
    }

    public function edit(ArsipDisposisi $disposisi)
    {
        $suratMasukList = ArsipSuratMasuk::latest('tanggal_diterima')->take(50)->get();
        return view('bidang4.disposisi.edit', compact('disposisi', 'suratMasukList'));
    }

    public function update(Request $request, ArsipDisposisi $disposisi)
    {
        $data = $request->validate([
            'surat_masuk_id' => 'nullable|exists:arsip_surat_masuk,id',
            'nomor_surat_rujukan' => 'required|string|max:100',
            'tanggal_disposisi' => 'required|date',
            'pemberi_disposisi' => 'required|string|max:100',
            'tujuan_disposisi' => 'required|string|max:150',
            'perihal' => 'required|string',
            'catatan_instruksi' => 'required|string',
            'link_google_drive' => 'nullable|string|max:1000',
            'file_lembar_disposisi' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_lembar_disposisi')) {
            if ($disposisi->file_lembar_disposisi && Storage::disk('public')->exists($disposisi->file_lembar_disposisi)) {
                Storage::disk('public')->delete($disposisi->file_lembar_disposisi);
            }
            $file = $request->file('file_lembar_disposisi');
            $filename = 'DISP_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_lembar_disposisi'] = $file->storeAs('arsip/bidang4/disposisi', $filename, 'public');
        }

        $disposisi->update($data);

        ActivityLog::record(
            'update',
            'bidang_4',
            (string) $disposisi->id,
            "Memperbarui arsip lembar disposisi surat No. {$disposisi->nomor_surat_rujukan}"
        );

        $route = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi.index' : 'bidang4.disposisi.index';
        return redirect()->route($route)->with('success', 'Arsip lembar disposisi berhasil diperbarui.');
    }

    public function destroy(ArsipDisposisi $disposisi)
    {
        $no = $disposisi->nomor_surat_rujukan;
        $id = $disposisi->id;

        if ($disposisi->file_lembar_disposisi && Storage::disk('public')->exists($disposisi->file_lembar_disposisi)) {
            Storage::disk('public')->delete($disposisi->file_lembar_disposisi);
        }

        $disposisi->delete();

        ActivityLog::record('delete', 'bidang_4', (string) $id, "Menghapus arsip lembar disposisi No. {$no}");

        $route = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi.index' : 'bidang4.disposisi.index';
        return redirect()->route($route)->with('success', 'Arsip lembar disposisi berhasil dihapus.');
    }

    public function exportWord(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $rows = ArsipDisposisi::whereYear('tanggal_disposisi', $tahun)->latest('tanggal_disposisi')->get();
        $headers = ['No', 'No. Surat Rujukan', 'Tgl Disposisi', 'Pemberi Disposisi', 'Diteruskan Kepada', 'Perihal', 'Catatan Instruksi', 'Link Google Drive'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                $r->nomor_surat_rujukan,
                $r->tanggal_disposisi?->format('d/m/Y') ?? '-',
                $r->pemberi_disposisi,
                $r->tujuan_disposisi,
                $r->perihal,
                $r->catatan_instruksi,
                $r->link_google_drive ?: '-',
            ];
        }
        $temp = WordTableHelper::createTableDocx(
            "DAFTAR ARSIP LEMBAR DISPOSISI TAHUN {$tahun}",
            'Bidang 4 — Administrasi, SDM & Umum BAZNAS Kota Gorontalo',
            $headers,
            $data,
            Auth::user()->name ?? 'Admin'
        );
        return response()->download($temp, "Arsip_Disposisi_{$tahun}_" . date('Ymd_His') . '.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function exportItemWord(ArsipDisposisi $disposisi)
    {
        $fields = [
            ['label' => 'Nomor Surat Rujukan', 'value' => $disposisi->nomor_surat_rujukan],
            ['label' => 'Tanggal Disposisi', 'value' => $disposisi->tanggal_disposisi?->isoFormat('D MMMM Y') ?? '-'],
            ['label' => 'Pemberi Disposisi', 'value' => $disposisi->pemberi_disposisi],
            ['label' => 'Diteruskan Kepada', 'value' => $disposisi->tujuan_disposisi],
            ['label' => 'Perihal', 'value' => $disposisi->perihal],
            ['label' => 'Catatan Instruksi', 'value' => $disposisi->catatan_instruksi],
            ['label' => 'Link Google Drive', 'value' => $disposisi->link_google_drive ?: '-'],
        ];
        $temp = WordTableHelper::createDetailDocx('RINCIAN ARSIP LEMBAR DISPOSISI', $fields, Auth::user()->name ?? 'Admin');
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $disposisi->nomor_surat_rujukan);
        return response()->download($temp, "Disposisi_{$safe}.docx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Ekspor Data Disposisi ke Spreadsheet Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $pemberi = $request->get('pemberi_disposisi');

        $query = ArsipDisposisi::with(['suratMasuk', 'creator'])->whereYear('tanggal_disposisi', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_disposisi', $bulan);
        }

        if ($pemberi) {
            $query->where('pemberi_disposisi', $pemberi);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_surat_rujukan', 'like', "%{$s}%")
                    ->orWhere('perihal', 'like', "%{$s}%")
                    ->orWhere('tujuan_disposisi', 'like', "%{$s}%")
                    ->orWhere('catatan_instruksi', 'like', "%{$s}%");
            });
        }

        $records = $query->latest('tanggal_disposisi')->latest('id')->get();

        $headers = [
            'NO',
            'NO. SURAT RUJUKAN',
            'TANGGAL DISPOSISI',
            'PEMBERI DISPOSISI',
            'DITERUSKAN KEPADA',
            'PERIHAL',
            'CATATAN / INSTRUKSI',
            'STATUS BERKAS',
            'DIARSIPKAN OLEH',
            'TANGGAL ARSIP',
        ];

        $rows = [];
        $no = 1;
        foreach ($records as $r) {
            $rows[] = [
                $no++,
                $r->nomor_surat_rujukan ?? '-',
                $r->tanggal_disposisi ? Carbon::parse($r->tanggal_disposisi)->format('d/m/Y') : '-',
                $r->pemberi_disposisi ?? '-',
                $r->tujuan_disposisi ?? '-',
                $r->perihal ?? '-',
                $r->catatan_instruksi ?? '-',
                $r->file_lembar_disposisi ? 'Ada Berkas' : 'Tidak Ada',
                $r->creator?->name ?? 'Sistem',
                $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-',
            ];
        }

        $pemberiClean = $pemberi ? preg_replace('/[^a-zA-Z0-9_-]/', '_', $pemberi) . '_' : '';
        $filename = 'Arsip_Disposisi_' . $pemberiClean . $tahun . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'disp_xlsx_') . '.xlsx';
        Xlsx::write($headers, $rows, $tempPath);

        ActivityLog::record('export', 'bidang_4', null, "Mengekspor arsip lembar disposisi Tahun {$tahun} ke Excel");

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Impor Lembar Disposisi dari Dokumen Word (.docx / .doc)
     * Data yang diekstrak langsung tersimpan ke tabel arsip_disposisi.
     */
    public function importWord(Request $request)
    {
        $request->validate([
            'word_file' => 'required|file|max:20480',
        ]);

        $file = $request->file('word_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['docx', 'doc'])) {
            return back()->with('error', 'Berkas harus berupa dokumen Microsoft Word (.docx atau .doc).');
        }

        $filename = 'DISP_WORD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $storedPath = $file->storeAs('arsip/bidang4/disposisi', $filename, 'public');
        $fullPath = storage_path('app/public/' . $storedPath);

        $parsedRecords = [];
        if ($ext === 'docx') {
            $parsedRecords = $this->parseWordDisposisi($fullPath);
        }

        if (empty($parsedRecords)) {
            $plainText = '';
            if (file_exists($fullPath)) {
                $content = @file_get_contents($fullPath);
                if ($content) {
                    $plainText = preg_replace('/[^\x20-\x7E\r\n\t]/', '', $content);
                    $plainText = trim(preg_replace('/\s+/', ' ', $plainText));
                }
            }
            $parsedRecords[] = [
                'nomor_surat_rujukan' => null,
                'tanggal_disposisi' => null,
                'pemberi_disposisi' => null,
                'tujuan_disposisi' => null,
                'perihal' => null,
                'catatan_instruksi' => !empty($plainText) ? mb_substr($plainText, 0, 500) : null,
            ];
        }

        $defaultPemberi = $request->input('default_pemberi') ?: (Auth::user()->hasRole('waka_2') ? 'Wakil Ketua II' : 'Ketua BAZNAS');
        $defaultTujuan = $request->input('default_tujuan') ?: 'Pelaksana Pendistribusian & Pendayagunaan';
        $defaultTanggal = $request->input('default_tanggal') ?: date('Y-m-d');
        $defaultPerihal = $request->input('default_perihal');

        $createdRecords = [];
        $createdCount = 0;

        foreach ($parsedRecords as $rec) {
            $nomorRujukan = !empty($rec['nomor_surat_rujukan'])
                ? trim($rec['nomor_surat_rujukan'])
                : ('DISP/' . date('Y') . '/' . date('md') . '/' . rand(100, 999));

            $tanggalDisposisi = !empty($rec['tanggal_disposisi']) ? $rec['tanggal_disposisi'] : $defaultTanggal;
            $pemberiDisposisi = !empty($rec['pemberi_disposisi']) ? trim($rec['pemberi_disposisi']) : $defaultPemberi;
            $tujuanDisposisi = !empty($rec['tujuan_disposisi']) ? trim($rec['tujuan_disposisi']) : $defaultTujuan;
            $perihal = !empty($rec['perihal'])
                ? trim($rec['perihal'])
                : ($defaultPerihal ?: ('Disposisi: ' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)));
            $catatanInstruksi = !empty($rec['catatan_instruksi'])
                ? trim($rec['catatan_instruksi'])
                : ('Diimpor dari dokumen Word ' . $file->getClientOriginalName() . '. Diteruskan untuk ditindaklanjuti.');

            $disposisi = ArsipDisposisi::create([
                'nomor_surat_rujukan' => $nomorRujukan,
                'tanggal_disposisi' => $tanggalDisposisi,
                'pemberi_disposisi' => $pemberiDisposisi,
                'tujuan_disposisi' => $tujuanDisposisi,
                'perihal' => $perihal,
                'catatan_instruksi' => $catatanInstruksi,
                'file_lembar_disposisi' => $storedPath,
                'created_by' => Auth::id(),
            ]);

            $createdRecords[] = $disposisi;
            $createdCount++;

            ActivityLog::record(
                'create',
                'bidang_4',
                (string) $disposisi->id,
                "Mengimpor berkas Word lembar disposisi No. {$disposisi->nomor_surat_rujukan} dari {$disposisi->pemberi_disposisi}"
            );
        }

        $targetYear = date('Y', strtotime($createdRecords[0]->tanggal_disposisi ?? date('Y-m-d')));
        $route = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi.index' : 'bidang4.disposisi.index';

        return redirect()->route($route, ['tahun' => $targetYear])
            ->with('success', "Berhasil mengimpor {$createdCount} data arsip lembar disposisi dari dokumen Word '{$file->getClientOriginalName()}'. Data telah tersimpan dan langsung masuk ke tabel.");
    }

    /**
     * Parsing Dokumen Word (.docx) untuk mengekstrak data Lembar Disposisi
     */
    private function parseWordDisposisi(string $filePath): array
    {
        $results = [];
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $xmlContent = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xmlContent) {
            return [];
        }

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadXML($xmlContent, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        // 1. Periksa tabel-tabel di dalam dokumen
        $tableNodes = $xpath->query('//w:tbl');
        $allTables = [];

        foreach ($tableNodes as $tbl) {
            $parsedTable = [];
            $trNodes = $xpath->query('.//w:tr', $tbl);
            foreach ($trNodes as $tr) {
                $tcList = $xpath->query('.//w:tc', $tr);
                $rowVals = [];
                foreach ($tcList as $tc) {
                    $tNodes = $xpath->query('.//w:t', $tc);
                    $cellText = '';
                    foreach ($tNodes as $tNode) {
                        $cellText .= $tNode->nodeValue;
                    }
                    $rowVals[] = trim($cellText);
                }
                if (!empty(array_filter($rowVals, fn ($v) => $v !== ''))) {
                    $parsedTable[] = $rowVals;
                }
            }
            if (!empty($parsedTable)) {
                $allTables[] = $parsedTable;
            }
        }

        // Periksa apakah ada tabel multi-baris data rekap disposisi
        foreach ($allTables as $table) {
            if (count($table) >= 2) {
                $firstRow = array_map('mb_strtolower', $table[0]);
                $isRecordsTable = false;
                foreach ($firstRow as $col) {
                    if (str_contains($col, 'nomor') || str_contains($col, 'surat') || str_contains($col, 'perihal') || str_contains($col, 'tujuan') || str_contains($col, 'disposisi')) {
                        $isRecordsTable = true;
                        break;
                    }
                }

                if ($isRecordsTable && count($firstRow) >= 3) {
                    $headers = $table[0];
                    for ($r = 1; $r < count($table); $r++) {
                        $row = $table[$r];
                        $record = [];
                        foreach ($headers as $colIdx => $hName) {
                            $val = $row[$colIdx] ?? '';
                            $hLower = mb_strtolower(trim($hName));
                            if (str_contains($hLower, 'nomor') || str_contains($hLower, 'no.') || str_contains($hLower, 'rujukan')) {
                                $record['nomor_surat_rujukan'] = $val;
                            } elseif (str_contains($hLower, 'tanggal') || str_contains($hLower, 'tgl')) {
                                $record['tanggal_disposisi'] = $this->parseIndonesianDate($val);
                            } elseif (str_contains($hLower, 'pemberi') || str_contains($hLower, 'dari')) {
                                $record['pemberi_disposisi'] = $val;
                            } elseif (str_contains($hLower, 'tujuan') || str_contains($hLower, 'diteruskan') || str_contains($hLower, 'kepada')) {
                                $record['tujuan_disposisi'] = $val;
                            } elseif (str_contains($hLower, 'perihal') || str_contains($hLower, 'hal')) {
                                $record['perihal'] = $val;
                            } elseif (str_contains($hLower, 'catatan') || str_contains($hLower, 'instruksi') || str_contains($hLower, 'isi')) {
                                $record['catatan_instruksi'] = $val;
                            }
                        }
                        if (!empty($record['nomor_surat_rujukan']) || !empty($record['perihal']) || !empty($record['catatan_instruksi'])) {
                            $results[] = $record;
                        }
                    }
                    if (!empty($results)) {
                        return $results;
                    }
                }
            }
        }

        // 2. Format Lembar Disposisi Tunggal (Form Key-Value)
        $singleData = [
            'nomor_surat_rujukan' => null,
            'tanggal_disposisi'   => null,
            'pemberi_disposisi'   => null,
            'tujuan_disposisi'    => null,
            'perihal'             => null,
            'catatan_instruksi'   => null,
        ];

        foreach ($allTables as $table) {
            foreach ($table as $row) {
                if (count($row) == 2) {
                    $k = mb_strtolower(trim($row[0]));
                    $v = trim($row[1]);
                    $this->assignDisposisiField($singleData, $k, $v);
                } else {
                    foreach ($row as $cell) {
                        if (str_contains($cell, ':')) {
                            [$k, $v] = array_map('trim', explode(':', $cell, 2));
                            $this->assignDisposisiField($singleData, mb_strtolower($k), $v);
                        }
                    }
                }
            }
        }

        // 3. Pindai Paragraf Dokumen Word
        $pNodes = $xpath->query('//w:body/w:p');
        $allParagraphs = [];
        foreach ($pNodes as $p) {
            $tNodes = $xpath->query('.//w:t', $p);
            $line = '';
            foreach ($tNodes as $t) {
                $line .= $t->nodeValue;
            }
            $line = trim($line);
            if ($line !== '') {
                $allParagraphs[] = $line;
                if (str_contains($line, ':')) {
                    [$k, $v] = array_map('trim', explode(':', $line, 2));
                    $this->assignDisposisiField($singleData, mb_strtolower($k), $v);
                }
            }
        }

        if (empty($singleData['nomor_surat_rujukan'])) {
            foreach ($allParagraphs as $para) {
                if (preg_match('/(?:nomor|no\.?)\s*[:=]?\s*([0-9a-zA-Z\/\.\-_]+)/i', $para, $match)) {
                    $singleData['nomor_surat_rujukan'] = trim($match[1]);
                    break;
                }
            }
        }

        if (empty($singleData['perihal'])) {
            foreach ($allParagraphs as $para) {
                if (preg_match('/(?:perihal|hal|mengenai)\s*[:=]?\s*(.+)/i', $para, $match)) {
                    $singleData['perihal'] = trim($match[1]);
                    break;
                }
            }
        }

        if (empty($singleData['catatan_instruksi'])) {
            $instruksiLines = [];
            foreach ($allParagraphs as $para) {
                if (!str_contains(mb_strtolower($para), 'lembar disposisi') && !str_contains(mb_strtolower($para), 'badan amil zakat')) {
                    $instruksiLines[] = $para;
                }
            }
            if (!empty($instruksiLines)) {
                $singleData['catatan_instruksi'] = implode("\n", array_slice($instruksiLines, 0, 5));
            }
        }

        $results[] = $singleData;
        return $results;
    }

    private function assignDisposisiField(array &$data, string $key, string $val): void
    {
        if (empty($val)) return;

        if (str_contains($key, 'nomor') || str_contains($key, 'no.') || str_contains($key, 'rujukan') || str_contains($key, 'agenda')) {
            if (empty($data['nomor_surat_rujukan'])) $data['nomor_surat_rujukan'] = $val;
        } elseif (str_contains($key, 'tanggal') || str_contains($key, 'tgl')) {
            if (empty($data['tanggal_disposisi'])) $data['tanggal_disposisi'] = $this->parseIndonesianDate($val);
        } elseif (str_contains($key, 'pemberi') || str_contains($key, 'dari') || str_contains($key, 'asal')) {
            if (empty($data['pemberi_disposisi'])) $data['pemberi_disposisi'] = $val;
        } elseif (str_contains($key, 'tujuan') || str_contains($key, 'diteruskan') || str_contains($key, 'kepada')) {
            if (empty($data['tujuan_disposisi'])) $data['tujuan_disposisi'] = $val;
        } elseif (str_contains($key, 'perihal') || str_contains($key, 'hal') || str_contains($key, 'mengenai')) {
            if (empty($data['perihal'])) $data['perihal'] = $val;
        } elseif (str_contains($key, 'catatan') || str_contains($key, 'instruksi') || str_contains($key, 'petunjuk') || str_contains($key, 'isi disposisi')) {
            if (empty($data['catatan_instruksi'])) $data['catatan_instruksi'] = $val;
        }
    }

    private function parseIndonesianDate(?string $dateStr): ?string
    {
        if (empty($dateStr)) return null;

        $dateStr = trim($dateStr);
        $months = [
            'januari' => 'January', 'februari' => 'February', 'maret' => 'March',
            'april' => 'April', 'mei' => 'May', 'juni' => 'June',
            'juli' => 'July', 'agustus' => 'August', 'september' => 'September',
            'oktober' => 'October', 'november' => 'November', 'desember' => 'December',
            'jan' => 'Jan', 'feb' => 'Feb', 'mar' => 'Mar', 'apr' => 'Apr',
            'agu' => 'Aug', 'agt' => 'Aug', 'sep' => 'Sep', 'okt' => 'Oct', 'nov' => 'Nov', 'des' => 'Dec'
        ];
        $normalized = str_ireplace(array_keys($months), array_values($months), $dateStr);

        try {
            return Carbon::parse($normalized)->format('Y-m-d');
        } catch (\Throwable $e) {
            if (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})/', $dateStr, $m)) {
                return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            }
            return null;
        }
    }
}
