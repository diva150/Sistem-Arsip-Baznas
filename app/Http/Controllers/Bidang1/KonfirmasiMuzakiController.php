<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KonfirmasiMuzaki;
use App\Models\Muzaki;
use App\Models\PenerimaanPengumpulan;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class KonfirmasiMuzakiController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('bidang1.penerimaan.index');
    }

    public function create(Request $request)
    {
        $muzakis = Muzaki::orderBy('name')->get();
        $penerimaans = PenerimaanPengumpulan::latest('tanggal_penerimaan')->take(100)->get();
        $selectedMuzakiId = $request->get('muzaki_id');
        $selectedPenerimaanId = $request->get('penerimaan_id');

        return view('bidang1.konfirmasi.create', compact('muzakis', 'penerimaans', 'selectedMuzakiId', 'selectedPenerimaanId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'muzaki_id' => 'required|exists:muzaki,id',
            'penerimaan_id' => 'nullable|exists:penerimaan_pengumpulan,id',
            'tanggal_konfirmasi' => 'required|date',
            'nomor_bukti' => 'required|string|max:100',
            'media_konfirmasi' => 'required|in:whatsapp,email,cetak_langsung,surat',
            'status' => 'required|in:terkirim,tertunda,gagal',
            'catatan' => 'nullable|string',
            'file_kuitansi' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_kuitansi')) {
            $file = $request->file('file_kuitansi');
            $filename = 'KUITANSI_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_kuitansi'] = $file->storeAs('arsip/bidang1/kuitansi', $filename, 'public');
        }

        $konfirmasi = KonfirmasiMuzaki::create($data);
        $muzakiName = Muzaki::find($data['muzaki_id'])?->name ?? 'Muzaki';

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $konfirmasi->id,
            "Mencatat konfirmasi kuitansi No. {$konfirmasi->nomor_bukti} kepada {$muzakiName} (Status: {$konfirmasi->status})"
        );

        return redirect()->route('bidang1.penerimaan.index')->with('success', 'Catatan konfirmasi kuitansi muzaki berhasil disimpan.');
    }

    public function edit(KonfirmasiMuzaki $konfirmasi)
    {
        $muzakis = Muzaki::orderBy('name')->get();
        $penerimaans = PenerimaanPengumpulan::latest('tanggal_penerimaan')->take(50)->get();

        return view('bidang1.konfirmasi.edit', compact('konfirmasi', 'muzakis', 'penerimaans'));
    }

    public function update(Request $request, KonfirmasiMuzaki $konfirmasi)
    {
        $data = $request->validate([
            'muzaki_id' => 'required|exists:muzaki,id',
            'penerimaan_id' => 'nullable|exists:penerimaan_pengumpulan,id',
            'tanggal_konfirmasi' => 'required|date',
            'nomor_bukti' => 'required|string|max:100',
            'media_konfirmasi' => 'required|in:whatsapp,email,cetak_langsung,surat',
            'status' => 'required|in:terkirim,tertunda,gagal',
            'catatan' => 'nullable|string',
            'file_kuitansi' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('file_kuitansi')) {
            if ($konfirmasi->file_kuitansi && Storage::disk('public')->exists($konfirmasi->file_kuitansi)) {
                Storage::disk('public')->delete($konfirmasi->file_kuitansi);
            }
            $file = $request->file('file_kuitansi');
            $filename = 'KUITANSI_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_kuitansi'] = $file->storeAs('arsip/bidang1/kuitansi', $filename, 'public');
        }

        $konfirmasi->update($data);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $konfirmasi->id,
            "Memperbarui konfirmasi kuitansi No. {$konfirmasi->nomor_bukti}"
        );

        return redirect()->route('bidang1.penerimaan.index')->with('success', 'Catatan konfirmasi kuitansi berhasil diperbarui.');
    }

    public function destroy(KonfirmasiMuzaki $konfirmasi)
    {
        $no = $konfirmasi->nomor_bukti;

        if ($konfirmasi->file_kuitansi && Storage::disk('public')->exists($konfirmasi->file_kuitansi)) {
            Storage::disk('public')->delete($konfirmasi->file_kuitansi);
        }

        $konfirmasi->delete();

        ActivityLog::record('delete', 'bidang_1', (string) $konfirmasi->id, "Menghapus catatan konfirmasi kuitansi No. {$no}");

        return redirect()->route('bidang1.penerimaan.index')->with('success', 'Catatan konfirmasi kuitansi berhasil dihapus.');
    }
}
