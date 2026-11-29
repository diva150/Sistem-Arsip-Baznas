<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\ArsipFileController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipPendistribusian;
use App\Models\MasterCategory;
use App\Models\ActivityLog;
use App\Models\ArsipLampiranFile;
use App\Support\IndonesianParser;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ArsipPendistribusianController extends Controller
{
    public function index(Request $request)
    {
        $params = array_merge(['modul' => 'pendistribusian'], $request->all());
        if ($request->filled('status_proposal') && !$request->filled('table_id')) {
            $params['table_id'] = 'form_input';
        }

        return redirect()->route('bidang2.data-master.index', $params);
    }

    public function create(Request $request)
    {
        $defaultSub = $request->get('sub_kategori', 'kemanusiaan_bencana');
        $jenisBencanaList = MasterCategory::where('group', 'jenis_bencana')->where('is_active', true)->get();
        return view('bidang2.pendistribusian.create', compact('defaultSub', 'jenisBencanaList'));
    }

    /**
     * Parse input mata uang (Rupiah dengan titik pemisah ribuan, Rp, dsb.) ke float murni
     */
    public static function parseCurrencyInput($value): float
    {
        return max(0.0, IndonesianParser::number($value));
    }

    private function sanitizeFinancialInputs(Request $request): void
    {
        $totalClean = self::parseCurrencyInput($request->input('total_anggaran'));
        $satuanClean = self::parseCurrencyInput($request->input('anggaran_satuan'));
        $qty = max(1, (int) ($request->input('jumlah_kk_jiwa') ?: ($request->input('jumlah_paket_kk') ?: 1)));

        if ($satuanClean <= 0 && $totalClean > 0) {
            $satuanClean = round($totalClean / $qty, 2);
        } elseif ($totalClean <= 0 && $satuanClean > 0) {
            $totalClean = round($satuanClean * $qty, 2);
        }

        $request->merge([
            'total_anggaran' => $totalClean,
            'anggaran_satuan' => $satuanClean,
        ]);
    }

    /**
     * Lengkapi nilai turunan untuk 2 jenis bantuan kemanusiaan (Bencana & Paket Logistik)
     * sebelum divalidasi, agar form khusus tidak perlu mengirim kolom generik.
     */
    private function prepareKemanusiaan(Request $request): void
    {
        $sub = $request->input('sub_kategori');
        if ($sub === 'rlhb') {
            $request->merge([
                'program_rkat' => $request->input('program_rkat') ?: 'kemanusiaan',
                'tanggal_penyaluran' => $request->input('tanggal_penyaluran') ?: $request->input('tanggal_kegiatan'),
                'jumlah_paket_kk' => max(1, (int) ($request->input('jumlah_paket_kk') ?: 1)),
            ]);
            return;
        }
        if (!in_array($sub, ['kemanusiaan_bencana', 'paket_logistik'], true)) {
            return;
        }

        $merge = [
            'program_rkat' => 'kemanusiaan',
            'tanggal_penyaluran' => $request->input('tanggal_kegiatan'),
            'jumlah_kk_jiwa' => $request->input('jumlah_kk_jiwa')
                ?: ($sub === 'paket_logistik' ? $request->input('jumlah_paket_kk') : null) ?: 1,
        ];

        if ($sub === 'kemanusiaan_bencana') {
            $merge['nama_kegiatan'] = 'Bantuan Bencana - ' . trim((string) $request->input('nama_bencana'));
            $merge['sumber_dana'] = $request->input('sumber_dana') ?: 'baznas';
        } else {
            $merge['nama_kegiatan'] = trim((string) $request->input('program_manual'));
            $merge['sumber_dana'] = preg_match('/luar|eksternal|mitra|csr/i', (string) $request->input('asal_proposal'))
                ? 'luar_baznas' : 'baznas';
        }

        $request->merge($merge);
    }

    private function rules(Request $request, ?ArsipPendistribusian $arsip = null): array
    {
        $sub = $request->input('sub_kategori');
        $isKemanusiaan = in_array($sub, ['kemanusiaan_bencana', 'paket_logistik'], true);

        $rules = [
            'sub_kategori' => 'required|in:kemanusiaan_bencana,paket_logistik,dakwah_advokasi,kesehatan_darurat,rlhb',
            'program_rkat' => 'required|in:kemanusiaan,pendidikan,kesehatan,ekonomi,dakwah_advokasi',
            'nomor_arsip' => 'required|string|max:100|unique:arsip_pendistribusian,nomor_arsip' . ($arsip ? ',' . $arsip->id : ''),
            'status_proposal' => 'required|in:masuk,disetujui,proses,selesai',
            'nama_kegiatan' => ($isKemanusiaan || $sub === 'rlhb')
                ? 'required|string|max:255'
                : ['required', 'string', 'max:255', Rule::in(MasterCategory::distributionActivities($arsip?->nama_kegiatan))],
            'tanggal_kegiatan' => 'required|date',
            'tanggal_penyaluran' => 'required_if:status_proposal,selesai|nullable|date',
            'tanggal_laporan_kejadian' => $sub === 'kemanusiaan_bencana' ? 'required|date' : 'nullable|date',
            'jenis_bencana_id' => 'nullable|exists:master_categories,id',
            'nama_bencana' => $sub === 'kemanusiaan_bencana' ? 'required|string|max:150' : 'nullable|string|max:150',
            'program_manual' => $sub === 'paket_logistik' ? 'required|string|max:255' : 'nullable|string|max:255',
            'asal_proposal' => $sub === 'paket_logistik' ? 'required|string|max:255' : 'nullable|string|max:255',
            'deskripsi_kejadian' => 'nullable|string',
            'asnaf' => 'required|in:fakir,miskin,muallaf,riqab,gharimin,fisabilillah,ibnu_sabil,amil',
            'desil' => 'nullable|integer|between:1,10',
            'nama_penerima_kelompok' => 'required|string|max:255',
            'jumlah_kk_jiwa' => 'required|integer|min:1',
            'lokasi_kegiatan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'anggaran_satuan' => 'nullable|numeric|min:0',
            'jumlah_paket_kk' => 'nullable|integer|min:1',
            'total_anggaran' => 'required|numeric|min:0',
            'sumber_dana' => 'required|in:baznas,luar_baznas,kemitraan',
            'keterangan' => 'nullable|string',
            'file_bast' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp|max:15360',
            'file_lpj' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp|max:15360',
            'lampiran_tambahan' => 'nullable|array|max:20',
            'lampiran_tambahan.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp|max:15360',
        ];

        foreach (['foto_bukti_bencana', 'foto_bukti_penyaluran', 'foto_bukti_logistik'] as $foto) {
            $rules[$foto] = 'nullable|array|max:20';
            $rules[$foto . '.*'] = 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp|max:15360';
        }

        return $rules;
    }

    private function storeFotos(Request $request, ArsipPendistribusian $arsip): void
    {
        ArsipLampiranFile::storeTitled($request, $arsip, 'pendistribusian', 'lampiran_tambahan', 'Bukti Penyaluran');
        ArsipLampiranFile::storeTitled($request, $arsip, 'pendistribusian', 'foto_bukti_bencana', 'Foto Bukti Bencana');
        ArsipLampiranFile::storeTitled($request, $arsip, 'pendistribusian', 'foto_bukti_penyaluran', 'Foto Bukti Penyaluran');
        ArsipLampiranFile::storeTitled($request, $arsip, 'pendistribusian', 'foto_bukti_logistik', 'Foto Bukti Penyaluran Paket Logistik');
    }

    private function cleanData(array $data): array
    {
        unset($data['foto_bukti_bencana'], $data['foto_bukti_penyaluran'], $data['foto_bukti_logistik'], $data['lampiran_tambahan']);
        $data['jumlah_paket_kk'] = max(1, (int) ($data['jumlah_paket_kk'] ?? 1));
        return $data;
    }

    public function store(Request $request)
    {
        $this->sanitizeFinancialInputs($request);
        $this->prepareKemanusiaan($request);
        $data = $this->cleanData($request->validate($this->rules($request)));

        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_bast')) {
            $file = $request->file('file_bast');
            $filename = 'BAST_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bast'] = $file->storeAs('arsip/bidang2/bast', $filename, ArsipFileController::DISK);
        }

        if ($request->hasFile('file_lpj')) {
            $file = $request->file('file_lpj');
            $filename = 'LPJ_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_lpj'] = $file->storeAs('arsip/bidang2/lpj', $filename, ArsipFileController::DISK);
        }

        $arsip = ArsipPendistribusian::create($data);

        $this->storeFotos($request, $arsip);

        ActivityLog::record(
            'create',
            'bidang_2',
            (string) $arsip->id,
            "Mengarsipkan penyaluran tuntas No. {$arsip->nomor_arsip} ({$arsip->nama_kegiatan}) senilai Rp " . number_format($arsip->total_anggaran, 0, ',', '.')
        );

        return redirect()->route('bidang2.data-master.index', ['modul' => 'pendistribusian'])->with('success', 'Arsip kegiatan penyaluran berhasil disimpan.');
    }

    public function show(ArsipPendistribusian $pendistribusian)
    {
        $arsip = $pendistribusian->load('jenisBencana', 'creator', 'lampiranFiles');
        return view('bidang2.pendistribusian.show', compact('arsip'));
    }

    public function edit(ArsipPendistribusian $pendistribusian)
    {
        $arsip = $pendistribusian;
        $jenisBencanaList = MasterCategory::where('group', 'jenis_bencana')->where('is_active', true)->get();
        return view('bidang2.pendistribusian.edit', compact('arsip', 'jenisBencanaList'));
    }

    public function update(Request $request, ArsipPendistribusian $pendistribusian)
    {
        $arsip = $pendistribusian;

        $this->sanitizeFinancialInputs($request);
        $this->prepareKemanusiaan($request);
        $data = $this->cleanData($request->validate($this->rules($request, $arsip)));

        if ($request->hasFile('file_bast')) {
            ArsipFileController::delete($arsip->file_bast);
            $file = $request->file('file_bast');
            $filename = 'BAST_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bast'] = $file->storeAs('arsip/bidang2/bast', $filename, ArsipFileController::DISK);
        }

        if ($request->hasFile('file_lpj')) {
            ArsipFileController::delete($arsip->file_lpj);
            $file = $request->file('file_lpj');
            $filename = 'LPJ_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_lpj'] = $file->storeAs('arsip/bidang2/lpj', $filename, ArsipFileController::DISK);
        }

        $arsip->update($data);
        $this->storeFotos($request, $arsip);

        ActivityLog::record(
            'update',
            'bidang_2',
            (string) $arsip->id,
            "Memperbarui arsip penyaluran No. {$arsip->nomor_arsip}"
        );

        return redirect()->route('bidang2.data-master.index', ['modul' => 'pendistribusian'])->with('success', 'Arsip penyaluran berhasil diperbarui.');
    }

    public function destroy(ArsipPendistribusian $pendistribusian)
    {
        $arsip = $pendistribusian;
        $no = $arsip->nomor_arsip;
        $arsipId = (string) $arsip->id;

        DB::transaction(function () use ($arsip) {
            $filesToDelete = array_filter([$arsip->file_bast, $arsip->file_lpj]);
            $lampiran = ArsipLampiranFile::whereIn('parent_type', ['pendistribusian', 'spj_word_distribusi', 'word_pendistribusian'])
                ->where('parent_id', $arsip->id);
            foreach ((clone $lampiran)->pluck('file_path')->filter() as $p) {
                $filesToDelete[] = $p;
            }
            $lampiran->delete();
            $arsip->delete();

            DB::afterCommit(static function () use ($filesToDelete): void {
                foreach ($filesToDelete as $filePath) {
                    ArsipFileController::delete($filePath);
                }
            });
        });

        ActivityLog::record('delete', 'bidang_2', $arsipId, "Menghapus arsip penyaluran No. {$no}");

        return redirect()->route('bidang2.data-master.index', ['modul' => 'pendistribusian'])->with('success', 'Arsip penyaluran berhasil dihapus.');
    }
}
