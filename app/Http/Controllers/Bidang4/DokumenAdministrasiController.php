<?php

namespace App\Http\Controllers\Bidang4;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipDokumenAdministrasi;
use App\Models\ArsipDataMaster;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use App\Support\WordTableHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenAdministrasiController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $kategori = $request->get('kategori');

        $query = ArsipDokumenAdministrasi::with('creator');

        if ($tahun) {
            $query->where('tahun', $tahun);
        }

        if ($kategori) {
            $query->where('kategori_dokumen', $kategori);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('judul_dokumen', 'like', "%{$s}%")
                  ->orWhere('nomor_dokumen', 'like', "%{$s}%")
                  ->orWhere('deskripsi', 'like', "%{$s}%");
            });
        }

        $dokumenList = $query->latest('tanggal_dokumen')->latest('id')->paginate(15)->withQueryString();

        $kategoriList = [
            'sk' => 'Surat Keputusan (SK Pimpinan)',
            'sop' => 'Standar Operasional Prosedur (SOP)',
            'peraturan' => 'Peraturan & Regulasi BAZNAS',
            'template_surat' => 'Template Dokumen & Format Surat',
            'proposal_selesai' => 'Arsip Proposal / Kerjasama Selesai',
            'dokumen_kerjasama' => 'Nota Kesepahaman / MoU Mitra',
            'lainnya' => 'Dokumen Administrasi Lainnya',
        ];

        $flexiTables = ArsipDataMaster::where('scope', 'bidang4_dokumen')->latest()->get();

        ActivityLog::record('view', 'bidang_4', null, "Melihat daftar arsip dokumen administrasi dan SK/SOP");

        return view('bidang4.dokumen.index', compact('dokumenList', 'tahun', 'kategori', 'kategoriList', 'flexiTables'));
    }

    public function create()
    {
        $kategoriList = [
            'sk' => 'Surat Keputusan (SK Pimpinan)',
            'sop' => 'Standar Operasional Prosedur (SOP)',
            'peraturan' => 'Peraturan & Regulasi BAZNAS',
            'template_surat' => 'Template Dokumen & Format Surat',
            'proposal_selesai' => 'Arsip Proposal / Kerjasama Selesai',
            'dokumen_kerjasama' => 'Nota Kesepahaman / MoU Mitra',
            'lainnya' => 'Dokumen Administrasi Lainnya',
        ];
        return view('bidang4.dokumen.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_dokumen' => 'required|in:sk,sop,peraturan,template_surat,proposal_selesai,dokumen_kerjasama,lainnya',
            'judul_dokumen' => 'required|string|max:255',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tanggal_dokumen' => 'required|date',
            'tahun' => 'required|integer|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
            'link_google_drive' => 'nullable|string|max:1000',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:15360',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $filename = 'DOK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_dokumen'] = $file->storeAs('arsip/bidang4/dokumen', $filename, 'public');
        }

        $data['created_by'] = Auth::id();

        $dokumen = ArsipDokumenAdministrasi::create($data);

        ActivityLog::record(
            'create',
            'bidang_4',
            (string) $dokumen->id,
            "Mengarsipkan Dokumen Administrasi [{$dokumen->kategori_dokumen}] {$dokumen->judul_dokumen}"
        );

        return redirect()->route('bidang4.dokumen.index')->with('success', "Dokumen {$dokumen->judul_dokumen} berhasil diarsipkan.");
    }

    public function edit(ArsipDokumenAdministrasi $dokumen)
    {
        $kategoriList = [
            'sk' => 'Surat Keputusan (SK Pimpinan)',
            'sop' => 'Standar Operasional Prosedur (SOP)',
            'peraturan' => 'Peraturan & Regulasi BAZNAS',
            'template_surat' => 'Template Dokumen & Format Surat',
            'proposal_selesai' => 'Arsip Proposal / Kerjasama Selesai',
            'dokumen_kerjasama' => 'Nota Kesepahaman / MoU Mitra',
            'lainnya' => 'Dokumen Administrasi Lainnya',
        ];
        return view('bidang4.dokumen.edit', compact('dokumen', 'kategoriList'));
    }

    public function update(Request $request, ArsipDokumenAdministrasi $dokumen)
    {
        $data = $request->validate([
            'kategori_dokumen' => 'required|in:sk,sop,peraturan,template_surat,proposal_selesai,dokumen_kerjasama,lainnya',
            'judul_dokumen' => 'required|string|max:255',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tanggal_dokumen' => 'required|date',
            'tahun' => 'required|integer|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
            'link_google_drive' => 'nullable|string|max:1000',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:15360',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_dokumen')) {
            if ($dokumen->file_dokumen && Storage::disk('public')->exists($dokumen->file_dokumen)) {
                Storage::disk('public')->delete($dokumen->file_dokumen);
            }
            $file = $request->file('file_dokumen');
            $filename = 'DOK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_dokumen'] = $file->storeAs('arsip/bidang4/dokumen', $filename, 'public');
        }

        $dokumen->update($data);

        ActivityLog::record(
            'update',
            'bidang_4',
            (string) $dokumen->id,
            "Memperbarui arsip dokumen {$dokumen->judul_dokumen}"
        );

        return redirect()->route('bidang4.dokumen.index')->with('success', "Dokumen {$dokumen->judul_dokumen} berhasil diperbarui.");
    }

    public function destroy(ArsipDokumenAdministrasi $dokumen)
    {
        $judul = $dokumen->judul_dokumen;
        $id = $dokumen->id;

        if ($dokumen->file_dokumen && Storage::disk('public')->exists($dokumen->file_dokumen)) {
            Storage::disk('public')->delete($dokumen->file_dokumen);
        }

        $dokumen->delete();

        ActivityLog::record('delete', 'bidang_4', (string) $id, "Menghapus arsip dokumen {$judul}");

        return redirect()->route('bidang4.dokumen.index')->with('success', "Dokumen {$judul} berhasil dihapus.");
    }

    public function show(ArsipDokumenAdministrasi $dokumen)
    {
        $dokumen->load('creator');
        return view('bidang4.dokumen.show', compact('dokumen'));
    }

    public function exportExcel(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $q = ArsipDokumenAdministrasi::query();
        if ($tahun) $q->where('tahun', $tahun);
        $rows = $q->latest('tanggal_dokumen')->get();
        $headers = ['No', 'Kategori', 'Judul Dokumen', 'Nomor Dokumen', 'Tanggal Dokumen', 'Tahun', 'Link Google Drive', 'Deskripsi'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                strtoupper(str_replace('_', ' ', $r->kategori_dokumen)),
                $r->judul_dokumen,
                $r->nomor_dokumen ?: '-',
                $r->tanggal_dokumen?->format('d/m/Y') ?? '-',
                $r->tahun,
                $r->link_google_drive ?: '-',
                $r->deskripsi ?: '-',
            ];
        }
        return Xlsx::download('Arsip_Dokumen_Administrasi_' . ($tahun ?: 'Semua') . '_' . date('Ymd_His') . '.xlsx', $headers, $data);
    }

    public function exportWord(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $q = ArsipDokumenAdministrasi::query();
        if ($tahun) $q->where('tahun', $tahun);
        $rows = $q->latest('tanggal_dokumen')->get();
        $headers = ['No', 'Kategori', 'Judul Dokumen', 'Nomor Dokumen', 'Tanggal', 'Tahun', 'Link Google Drive'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                strtoupper(str_replace('_', ' ', $r->kategori_dokumen)),
                $r->judul_dokumen,
                $r->nomor_dokumen ?: '-',
                $r->tanggal_dokumen?->format('d/m/Y') ?? '-',
                $r->tahun,
                $r->link_google_drive ?: '-',
            ];
        }
        $temp = WordTableHelper::createTableDocx(
            'DAFTAR ARSIP DOKUMEN ADMINISTRASI ' . ($tahun ? "TAHUN {$tahun}" : ''),
            'Bidang 4 — Administrasi, SDM & Umum BAZNAS Kota Gorontalo',
            $headers,
            $data,
            Auth::user()->name ?? 'Admin'
        );
        return response()->download($temp, 'Arsip_Dokumen_Administrasi_' . date('Ymd_His') . '.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function exportItemWord(ArsipDokumenAdministrasi $dokumen)
    {
        $fields = [
            ['label' => 'Kategori Dokumen', 'value' => strtoupper(str_replace('_', ' ', $dokumen->kategori_dokumen))],
            ['label' => 'Judul Dokumen', 'value' => $dokumen->judul_dokumen],
            ['label' => 'Nomor Dokumen', 'value' => $dokumen->nomor_dokumen ?: '-'],
            ['label' => 'Tanggal Dokumen', 'value' => $dokumen->tanggal_dokumen?->isoFormat('D MMMM Y') ?? '-'],
            ['label' => 'Tahun', 'value' => (string) $dokumen->tahun],
            ['label' => 'Link Google Drive', 'value' => $dokumen->link_google_drive ?: '-'],
            ['label' => 'Deskripsi', 'value' => $dokumen->deskripsi ?: '-'],
        ];
        $temp = WordTableHelper::createDetailDocx('RINCIAN DOKUMEN ADMINISTRASI', $fields, Auth::user()->name ?? 'Admin');
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $dokumen->judul_dokumen);
        return response()->download($temp, "Dokumen_{$safe}.docx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function importWord(Request $request)
    {
        $request->validate(['file_word' => 'required|file|mimes:docx|max:15360']);
        $file = $request->file('file_word');
        $parsed = WordTableHelper::parseDocx($file->getRealPath());
        $savedPath = $file->storeAs('arsip/bidang4/dokumen', 'DOK_WORD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName()), 'public');
        $created = 0;

        if (!empty($parsed['tables'])) {
            usort($parsed['tables'], fn ($a, $b) => count($b) <=> count($a));
            $tbl = $parsed['tables'][0];
            $headers = array_map(fn ($h) => mb_strtolower(trim($h)), array_shift($tbl));
            $findCol = function (array $keys) use ($headers) {
                foreach ($headers as $idx => $h) {
                    foreach ($keys as $k) {
                        if (str_contains($h, $k)) return $idx;
                    }
                }
                return null;
            };
            $cJud = $findCol(['judul', 'nama', 'dokumen', 'perihal']);
            $cNo = $findCol(['nomor', 'no.']);
            $cTgl = $findCol(['tanggal', 'tgl']);
            $cDrv = $findCol(['drive', 'link', 'tautan', 'url']);
            $cDesk = $findCol(['deskripsi', 'keterangan', 'uraian']);

            foreach ($tbl as $i => $r) {
                $judul = trim((string) ($cJud !== null ? ($r[$cJud] ?? '') : ($r[2] ?? $r[1] ?? $r[0] ?? '')));
                if ($judul === '') continue;
                $tgl = WordTableHelper::parseFlexibleDate($cTgl !== null ? ($r[$cTgl] ?? null) : null);
                ArsipDokumenAdministrasi::create([
                    'kategori_dokumen'  => 'lainnya',
                    'judul_dokumen'     => $judul,
                    'nomor_dokumen'     => $cNo !== null ? (trim((string) ($r[$cNo] ?? '')) ?: null) : null,
                    'tanggal_dokumen'   => $tgl,
                    'tahun'             => (int) date('Y', strtotime($tgl)),
                    'deskripsi'         => $cDesk !== null ? trim((string) ($r[$cDesk] ?? '')) : ('Diimpor dari Word: ' . $file->getClientOriginalName()),
                    'link_google_drive' => $cDrv !== null ? WordTableHelper::normalizeUrl($r[$cDrv] ?? null) : null,
                    'file_dokumen'      => $savedPath,
                    'created_by'        => Auth::id(),
                ]);
                $created++;
            }
        }

        if ($created === 0) {
            ArsipDokumenAdministrasi::create([
                'kategori_dokumen' => 'lainnya',
                'judul_dokumen'    => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'nomor_dokumen'    => 'DOK/IMP/' . date('Ymd/His'),
                'tanggal_dokumen'  => date('Y-m-d'),
                'tahun'            => (int) date('Y'),
                'deskripsi'        => implode("\n", array_slice($parsed['paragraphs'], 0, 10)) ?: 'Diimpor dari Word',
                'file_dokumen'     => $savedPath,
                'created_by'       => Auth::id(),
            ]);
            $created = 1;
        }

        ActivityLog::record('import', 'bidang_4', null, "Impor {$created} Dokumen Administrasi dari Word ({$file->getClientOriginalName()})");
        return redirect()->route('bidang4.dokumen.index')->with('success', "Berhasil mengimpor {$created} Dokumen Administrasi dari file Word.");
    }
}
