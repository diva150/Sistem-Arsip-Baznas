<?php

namespace App\Http\Controllers\Bidang4;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipSuratKeluar;
use App\Models\ArsipDataMaster;
use App\Models\MasterCategory;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use App\Support\WordTableHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $kategori = $request->get('kategori');

        $query = ArsipSuratKeluar::with('creator')->whereYear('tanggal_surat', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_surat', $bulan);
        }

        if ($kategori) {
            $query->where('kategori_surat', $kategori);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nomor_surat', 'like', "%{$s}%")
                  ->orWhere('tujuan', 'like', "%{$s}%")
                  ->orWhere('perihal', 'like', "%{$s}%")
                  ->orWhere('lokasi_fisik_berkas', 'like', "%{$s}%");
            });
        }

        $suratKeluarList = $query->latest('tanggal_surat')->latest('id')->paginate(15)->withQueryString();

        $totalSurat = (clone $query)->count();
        $kategoriList = MasterCategory::where('group', 'surat_keluar')->where('is_active', true)->get();
        $flexiTables = ArsipDataMaster::where('scope', 'bidang4_surat_keluar')->latest()->get();

        ActivityLog::record('view', 'bidang_4', null, "Melihat daftar arsip surat keluar Tahun {$tahun}");

        return view('bidang4.surat-keluar.index', compact(
            'suratKeluarList',
            'tahun',
            'bulan',
            'kategori',
            'kategoriList',
            'totalSurat',
            'flexiTables'
        ));
    }

    public function create()
    {
        $kategoriList = MasterCategory::where('group', 'surat_keluar')->where('is_active', true)->get();
        return view('bidang4.surat-keluar.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string',
            'kategori_surat' => 'nullable|string|max:100',
            'lokasi_fisik_berkas' => 'nullable|string|max:255',
            'link_google_drive' => 'nullable|string|max:1000',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $filename = 'SK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_surat'] = $file->storeAs('arsip/bidang4/surat_keluar', $filename, 'public');
        }

        $data['created_by'] = Auth::id();

        $surat = ArsipSuratKeluar::create($data);

        ActivityLog::record(
            'create',
            'bidang_4',
            (string) $surat->id,
            "Mengarsipkan Surat Keluar No. {$surat->nomor_surat} tujuan {$surat->tujuan}"
        );

        return redirect()->route('bidang4.surat-keluar.index')->with('success', "Surat Keluar No. {$surat->nomor_surat} berhasil diarsipkan.");
    }

    public function show(ArsipSuratKeluar $surat_keluar)
    {
        $surat_keluar->load('creator');
        return view('bidang4.surat-keluar.show', compact('surat_keluar'));
    }

    public function edit(ArsipSuratKeluar $surat_keluar)
    {
        $kategoriList = MasterCategory::where('group', 'surat_keluar')->where('is_active', true)->get();
        return view('bidang4.surat-keluar.edit', compact('surat_keluar', 'kategoriList'));
    }

    public function update(Request $request, ArsipSuratKeluar $surat_keluar)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string',
            'kategori_surat' => 'nullable|string|max:100',
            'lokasi_fisik_berkas' => 'nullable|string|max:255',
            'link_google_drive' => 'nullable|string|max:1000',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_surat')) {
            if ($surat_keluar->file_surat && Storage::disk('public')->exists($surat_keluar->file_surat)) {
                Storage::disk('public')->delete($surat_keluar->file_surat);
            }
            $file = $request->file('file_surat');
            $filename = 'SK_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_surat'] = $file->storeAs('arsip/bidang4/surat_keluar', $filename, 'public');
        }

        $surat_keluar->update($data);

        ActivityLog::record(
            'update',
            'bidang_4',
            (string) $surat_keluar->id,
            "Memperbarui arsip Surat Keluar No. {$surat_keluar->nomor_surat}"
        );

        return redirect()->route('bidang4.surat-keluar.index')->with('success', "Arsip Surat Keluar No. {$surat_keluar->nomor_surat} berhasil diperbarui.");
    }

    public function destroy(ArsipSuratKeluar $surat_keluar)
    {
        $nomor = $surat_keluar->nomor_surat;
        $id = $surat_keluar->id;

        if ($surat_keluar->file_surat && Storage::disk('public')->exists($surat_keluar->file_surat)) {
            Storage::disk('public')->delete($surat_keluar->file_surat);
        }

        $surat_keluar->delete();

        ActivityLog::record('delete', 'bidang_4', (string) $id, "Menghapus arsip Surat Keluar No. {$nomor}");

        return redirect()->route('bidang4.surat-keluar.index')->with('success', "Arsip Surat Keluar No. {$nomor} berhasil dihapus.");
    }

    public function exportExcel(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $rows = ArsipSuratKeluar::whereYear('tanggal_surat', $tahun)->latest('tanggal_surat')->get();
        $headers = ['No', 'Nomor Surat', 'Tanggal Surat', 'Tujuan / Penerima', 'Perihal', 'Kategori', 'Lokasi Fisik', 'Link Google Drive', 'Keterangan'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                $r->nomor_surat,
                $r->tanggal_surat?->format('d/m/Y') ?? '-',
                $r->tujuan,
                $r->perihal,
                $r->kategori_surat ?: '-',
                $r->lokasi_fisik_berkas ?: '-',
                $r->link_google_drive ?: '-',
                $r->keterangan ?: '-',
            ];
        }
        return Xlsx::download('Arsip_Surat_Keluar_' . $tahun . '_' . date('Ymd_His') . '.xlsx', $headers, $data);
    }

    public function exportWord(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $rows = ArsipSuratKeluar::whereYear('tanggal_surat', $tahun)->latest('tanggal_surat')->get();
        $headers = ['No', 'Nomor Surat', 'Tanggal Surat', 'Tujuan', 'Perihal', 'Kategori', 'Link Google Drive'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                $r->nomor_surat,
                $r->tanggal_surat?->format('d/m/Y') ?? '-',
                $r->tujuan,
                $r->perihal,
                $r->kategori_surat ?: '-',
                $r->link_google_drive ?: '-',
            ];
        }
        $temp = WordTableHelper::createTableDocx(
            "DAFTAR ARSIP SURAT KELUAR TAHUN {$tahun}",
            'Bidang 4 — Administrasi, SDM & Umum BAZNAS Kota Gorontalo',
            $headers,
            $data,
            Auth::user()->name ?? 'Admin'
        );
        return response()->download($temp, "Arsip_Surat_Keluar_{$tahun}_" . date('Ymd_His') . '.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function exportItemWord(ArsipSuratKeluar $suratKeluar)
    {
        $fields = [
            ['label' => 'Nomor Surat', 'value' => $suratKeluar->nomor_surat],
            ['label' => 'Tanggal Surat', 'value' => $suratKeluar->tanggal_surat?->isoFormat('D MMMM Y') ?? '-'],
            ['label' => 'Tujuan / Penerima', 'value' => $suratKeluar->tujuan],
            ['label' => 'Perihal', 'value' => $suratKeluar->perihal],
            ['label' => 'Kategori Surat', 'value' => $suratKeluar->kategori_surat ?: '-'],
            ['label' => 'Lokasi Fisik Berkas', 'value' => $suratKeluar->lokasi_fisik_berkas ?: '-'],
            ['label' => 'Link Google Drive', 'value' => $suratKeluar->link_google_drive ?: '-'],
            ['label' => 'Keterangan', 'value' => $suratKeluar->keterangan ?: '-'],
        ];
        $temp = WordTableHelper::createDetailDocx('RINCIAN ARSIP SURAT KELUAR', $fields, Auth::user()->name ?? 'Admin');
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $suratKeluar->nomor_surat);
        return response()->download($temp, "Surat_Keluar_{$safe}.docx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function importWord(Request $request)
    {
        $request->validate(['file_word' => 'required|file|mimes:docx|max:15360']);
        $file = $request->file('file_word');
        $parsed = WordTableHelper::parseDocx($file->getRealPath());
        $savedPath = $file->storeAs('arsip/bidang4/surat_keluar', 'SK_WORD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName()), 'public');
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
            $cNo = $findCol(['nomor', 'no. surat', 'no surat']);
            $cTgl = $findCol(['tanggal', 'tgl']);
            $cTuj = $findCol(['tujuan', 'penerima', 'kepada']);
            $cPer = $findCol(['perihal', 'uraian', 'isi']);
            $cKat = $findCol(['kategori']);
            $cDrv = $findCol(['drive', 'link', 'tautan', 'url']);

            foreach ($tbl as $i => $r) {
                $nomor = trim((string) ($cNo !== null ? ($r[$cNo] ?? '') : ($r[1] ?? $r[0] ?? '')));
                $tujuan = trim((string) ($cTuj !== null ? ($r[$cTuj] ?? '') : ($r[3] ?? $r[2] ?? '')));
                $perihal = trim((string) ($cPer !== null ? ($r[$cPer] ?? '') : ($r[4] ?? $r[3] ?? '')));
                if ($nomor === '' && $tujuan === '' && $perihal === '') continue;

                $tgl = WordTableHelper::parseFlexibleDate($cTgl !== null ? ($r[$cTgl] ?? null) : null);

                ArsipSuratKeluar::create([
                    'nomor_surat'       => $nomor ?: ('SK/IMP/' . date('Ymd') . '/' . ($i + 1)),
                    'tanggal_surat'     => $tgl,
                    'tujuan'            => $tujuan ?: 'Impor Word',
                    'perihal'           => $perihal ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'kategori_surat'    => $cKat !== null ? (trim((string) ($r[$cKat] ?? '')) ?: null) : null,
                    'link_google_drive' => $cDrv !== null ? WordTableHelper::normalizeUrl($r[$cDrv] ?? null) : null,
                    'file_surat'        => $savedPath,
                    'keterangan'        => 'Diimpor dari Word: ' . $file->getClientOriginalName(),
                    'created_by'        => Auth::id(),
                ]);
                $created++;
            }
        }

        if ($created === 0) {
            ArsipSuratKeluar::create([
                'nomor_surat'   => 'SK/IMP/' . date('Ymd/His'),
                'tanggal_surat' => date('Y-m-d'),
                'tujuan'        => 'Impor Dokumen Word',
                'perihal'       => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'file_surat'    => $savedPath,
                'keterangan'    => implode("\n", array_slice($parsed['paragraphs'], 0, 10)) ?: 'Diimpor dari Word',
                'created_by'    => Auth::id(),
            ]);
            $created = 1;
        }

        ActivityLog::record('import', 'bidang_4', null, "Impor {$created} data Surat Keluar dari Word ({$file->getClientOriginalName()})");
        return redirect()->route('bidang4.surat-keluar.index')->with('success', "Berhasil mengimpor {$created} data Surat Keluar dari file Word.");
    }
}
