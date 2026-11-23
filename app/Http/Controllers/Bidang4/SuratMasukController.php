<?php

namespace App\Http\Controllers\Bidang4;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipSuratMasuk;
use App\Models\ArsipDataMaster;
use App\Models\MasterCategory;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use App\Support\WordTableHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $kategori = $request->get('kategori');

        $query = ArsipSuratMasuk::with('creator')->whereYear('tanggal_diterima', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_diterima', $bulan);
        }

        if ($kategori) {
            $query->where('kategori_surat', $kategori);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nomor_surat', 'like', "%{$s}%")
                  ->orWhere('pengirim', 'like', "%{$s}%")
                  ->orWhere('perihal', 'like', "%{$s}%")
                  ->orWhere('lokasi_fisik_berkas', 'like', "%{$s}%");
            });
        }

        $suratMasukList = $query->latest('tanggal_diterima')->latest('id')->paginate(15)->withQueryString();

        $totalSurat = (clone $query)->count();
        $kategoriList = MasterCategory::where('group', 'surat_masuk')->where('is_active', true)->get();
        $flexiTables = ArsipDataMaster::where('scope', 'bidang4_surat_masuk')->latest()->get();

        ActivityLog::record('view', 'bidang_4', null, "Melihat daftar arsip surat masuk Tahun {$tahun}");

        return view('bidang4.surat-masuk.index', compact(
            'suratMasukList',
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
        $kategoriList = MasterCategory::where('group', 'surat_masuk')->where('is_active', true)->get();
        return view('bidang4.surat-masuk.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'pengirim' => 'required|string|max:255',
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
            $filename = 'SM_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_surat'] = $file->storeAs('arsip/bidang4/surat_masuk', $filename, 'public');
        }

        $data['created_by'] = Auth::id();

        $surat = ArsipSuratMasuk::create($data);

        ActivityLog::record(
            'create',
            'bidang_4',
            (string) $surat->id,
            "Mengarsipkan Surat Masuk No. {$surat->nomor_surat} dari {$surat->pengirim}"
        );

        return redirect()->route('bidang4.surat-masuk.index')->with('success', "Surat Masuk No. {$surat->nomor_surat} berhasil diarsipkan.");
    }

    public function show(ArsipSuratMasuk $surat_masuk)
    {
        $surat_masuk->load(['creator', 'disposisi']);
        return view('bidang4.surat-masuk.show', compact('surat_masuk'));
    }

    public function edit(ArsipSuratMasuk $surat_masuk)
    {
        $kategoriList = MasterCategory::where('group', 'surat_masuk')->where('is_active', true)->get();
        return view('bidang4.surat-masuk.edit', compact('surat_masuk', 'kategoriList'));
    }

    public function update(Request $request, ArsipSuratMasuk $surat_masuk)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string',
            'kategori_surat' => 'nullable|string|max:100',
            'lokasi_fisik_berkas' => 'nullable|string|max:255',
            'link_google_drive' => 'nullable|string|max:1000',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $data['link_google_drive'] = WordTableHelper::normalizeUrl($data['link_google_drive'] ?? null);

        if ($request->hasFile('file_surat')) {
            if ($surat_masuk->file_surat && Storage::disk('public')->exists($surat_masuk->file_surat)) {
                Storage::disk('public')->delete($surat_masuk->file_surat);
            }
            $file = $request->file('file_surat');
            $filename = 'SM_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_surat'] = $file->storeAs('arsip/bidang4/surat_masuk', $filename, 'public');
        }

        $surat_masuk->update($data);

        ActivityLog::record(
            'update',
            'bidang_4',
            (string) $surat_masuk->id,
            "Memperbarui arsip Surat Masuk No. {$surat_masuk->nomor_surat}"
        );

        return redirect()->route('bidang4.surat-masuk.index')->with('success', "Arsip Surat Masuk No. {$surat_masuk->nomor_surat} berhasil diperbarui.");
    }

    public function destroy(ArsipSuratMasuk $surat_masuk)
    {
        $nomor = $surat_masuk->nomor_surat;
        $id = $surat_masuk->id;

        if ($surat_masuk->file_surat && Storage::disk('public')->exists($surat_masuk->file_surat)) {
            Storage::disk('public')->delete($surat_masuk->file_surat);
        }

        $surat_masuk->delete();

        ActivityLog::record('delete', 'bidang_4', (string) $id, "Menghapus arsip Surat Masuk No. {$nomor}");

        return redirect()->route('bidang4.surat-masuk.index')->with('success', "Arsip Surat Masuk No. {$nomor} berhasil dihapus.");
    }

    public function exportExcel(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $rows = ArsipSuratMasuk::whereYear('tanggal_diterima', $tahun)->latest('tanggal_diterima')->get();
        $headers = ['No', 'Nomor Surat', 'Tanggal Surat', 'Tanggal Diterima', 'Pengirim', 'Perihal', 'Kategori', 'Lokasi Fisik', 'Link Google Drive', 'Keterangan'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                $r->nomor_surat,
                $r->tanggal_surat?->format('d/m/Y') ?? '-',
                $r->tanggal_diterima?->format('d/m/Y') ?? '-',
                $r->pengirim,
                $r->perihal,
                $r->kategori_surat ?: '-',
                $r->lokasi_fisik_berkas ?: '-',
                $r->link_google_drive ?: '-',
                $r->keterangan ?: '-',
            ];
        }
        return Xlsx::download('Arsip_Surat_Masuk_' . $tahun . '_' . date('Ymd_His') . '.xlsx', $headers, $data);
    }

    public function exportWord(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $rows = ArsipSuratMasuk::whereYear('tanggal_diterima', $tahun)->latest('tanggal_diterima')->get();
        $headers = ['No', 'Nomor Surat', 'Tgl Surat', 'Tgl Diterima', 'Pengirim', 'Perihal', 'Kategori', 'Link Google Drive'];
        $data = [];
        foreach ($rows as $i => $r) {
            $data[] = [
                $i + 1,
                $r->nomor_surat,
                $r->tanggal_surat?->format('d/m/Y') ?? '-',
                $r->tanggal_diterima?->format('d/m/Y') ?? '-',
                $r->pengirim,
                $r->perihal,
                $r->kategori_surat ?: '-',
                $r->link_google_drive ?: '-',
            ];
        }
        $temp = WordTableHelper::createTableDocx(
            "DAFTAR ARSIP SURAT MASUK TAHUN {$tahun}",
            'Bidang 4 — Administrasi, SDM & Umum BAZNAS Kota Gorontalo',
            $headers,
            $data,
            Auth::user()->name ?? 'Admin'
        );
        return response()->download($temp, "Arsip_Surat_Masuk_{$tahun}_" . date('Ymd_His') . '.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function exportItemWord(ArsipSuratMasuk $suratMasuk)
    {
        $fields = [
            ['label' => 'Nomor Surat', 'value' => $suratMasuk->nomor_surat],
            ['label' => 'Tanggal Surat', 'value' => $suratMasuk->tanggal_surat?->isoFormat('D MMMM Y') ?? '-'],
            ['label' => 'Tanggal Diterima', 'value' => $suratMasuk->tanggal_diterima?->isoFormat('D MMMM Y') ?? '-'],
            ['label' => 'Pengirim / Instansi', 'value' => $suratMasuk->pengirim],
            ['label' => 'Perihal', 'value' => $suratMasuk->perihal],
            ['label' => 'Kategori Surat', 'value' => $suratMasuk->kategori_surat ?: '-'],
            ['label' => 'Lokasi Fisik Berkas', 'value' => $suratMasuk->lokasi_fisik_berkas ?: '-'],
            ['label' => 'Link Google Drive', 'value' => $suratMasuk->link_google_drive ?: '-'],
            ['label' => 'Keterangan', 'value' => $suratMasuk->keterangan ?: '-'],
        ];
        $temp = WordTableHelper::createDetailDocx('RINCIAN ARSIP SURAT MASUK', $fields, Auth::user()->name ?? 'Admin');
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $suratMasuk->nomor_surat);
        return response()->download($temp, "Surat_Masuk_{$safe}.docx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function importWord(Request $request)
    {
        $request->validate(['file_word' => 'required|file|mimes:docx|max:15360']);
        $file = $request->file('file_word');
        $parsed = WordTableHelper::parseDocx($file->getRealPath());
        $savedPath = $file->storeAs('arsip/bidang4/surat_masuk', 'SM_WORD_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName()), 'public');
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
            $cTglS = $findCol(['tgl surat', 'tanggal surat']);
            $cTglT = $findCol(['diterima', 'terima']);
            $cPeng = $findCol(['pengirim', 'asal', 'instansi']);
            $cPer = $findCol(['perihal', 'uraian', 'isi']);
            $cKat = $findCol(['kategori']);
            $cDrv = $findCol(['drive', 'link', 'tautan', 'url']);

            foreach ($tbl as $i => $r) {
                $nomor = trim((string) ($cNo !== null ? ($r[$cNo] ?? '') : ($r[1] ?? $r[0] ?? '')));
                $pengirim = trim((string) ($cPeng !== null ? ($r[$cPeng] ?? '') : ($r[4] ?? $r[2] ?? '')));
                $perihal = trim((string) ($cPer !== null ? ($r[$cPer] ?? '') : ($r[5] ?? $r[3] ?? '')));
                if ($nomor === '' && $pengirim === '' && $perihal === '') continue;

                $tglS = WordTableHelper::parseFlexibleDate($cTglS !== null ? ($r[$cTglS] ?? null) : null);
                $tglT = WordTableHelper::parseFlexibleDate($cTglT !== null ? ($r[$cTglT] ?? null) : null, $tglS);

                ArsipSuratMasuk::create([
                    'nomor_surat'       => $nomor ?: ('SM/IMP/' . date('Ymd') . '/' . ($i + 1)),
                    'tanggal_surat'     => $tglS,
                    'tanggal_diterima'  => $tglT,
                    'pengirim'          => $pengirim ?: 'Impor Word',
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
            ArsipSuratMasuk::create([
                'nomor_surat'      => 'SM/IMP/' . date('Ymd/His'),
                'tanggal_surat'    => date('Y-m-d'),
                'tanggal_diterima' => date('Y-m-d'),
                'pengirim'         => 'Impor Dokumen Word',
                'perihal'          => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'file_surat'       => $savedPath,
                'keterangan'       => implode("\n", array_slice($parsed['paragraphs'], 0, 10)) ?: 'Diimpor dari Word',
                'created_by'       => Auth::id(),
            ]);
            $created = 1;
        }

        ActivityLog::record('import', 'bidang_4', null, "Impor {$created} data Surat Masuk dari Word ({$file->getClientOriginalName()})");
        return redirect()->route('bidang4.surat-masuk.index')->with('success', "Berhasil mengimpor {$created} data Surat Masuk dari file Word.");
    }
}
