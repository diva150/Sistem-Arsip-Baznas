<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArsipPerencanaanBidang1;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class PerencanaanController extends Controller
{
    public function index(Request $request)
    {
        $query = ArsipPerencanaanBidang1::with('creator');

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('judul_dokumen', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $perencanaans = $query->latest('tahun')->paginate(15)->withQueryString();

        return view('bidang1.perencanaan.index', compact('perencanaans'));
    }

    public function create()
    {
        return view('bidang1.perencanaan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun' => 'required|integer|min:2020|max:2035',
            'judul_dokumen' => 'required|string|max:255',
            'target_pengumpulan' => 'required|numeric|min:0',
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
            'keterangan' => 'nullable|string',
        ]);

        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $filename = 'REN_B1_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_dokumen'] = $file->storeAs('arsip/bidang1/perencanaan', $filename, 'public');
        }

        $rencana = ArsipPerencanaanBidang1::create($data);

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $rencana->id,
            "Mengunggah arsip dokumen perencanaan Bidang 1: {$rencana->judul_dokumen} (Tahun {$rencana->tahun})"
        );

        return redirect()->route('bidang1.perencanaan.index')->with('success', 'Dokumen perencanaan & laporan Bidang 1 berhasil diarsipkan.');
    }

    public function edit(ArsipPerencanaanBidang1 $perencanaan)
    {
        return view('bidang1.perencanaan.edit', compact('perencanaan'));
    }

    public function update(Request $request, ArsipPerencanaanBidang1 $perencanaan)
    {
        $data = $request->validate([
            'tahun' => 'required|integer|min:2020|max:2035',
            'judul_dokumen' => 'required|string|max:255',
            'target_pengumpulan' => 'required|numeric|min:0',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('file_dokumen')) {
            if ($perencanaan->file_dokumen && Storage::disk('public')->exists($perencanaan->file_dokumen)) {
                Storage::disk('public')->delete($perencanaan->file_dokumen);
            }
            $file = $request->file('file_dokumen');
            $filename = 'REN_B1_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_dokumen'] = $file->storeAs('arsip/bidang1/perencanaan', $filename, 'public');
        }

        $perencanaan->update($data);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $perencanaan->id,
            "Memperbarui dokumen perencanaan Bidang 1: {$perencanaan->judul_dokumen}"
        );

        return redirect()->route('bidang1.perencanaan.index')->with('success', 'Dokumen perencanaan & laporan Bidang 1 berhasil diperbarui.');
    }

    public function destroy(ArsipPerencanaanBidang1 $perencanaan)
    {
        $judul = $perencanaan->judul_dokumen;

        if ($perencanaan->file_dokumen && Storage::disk('public')->exists($perencanaan->file_dokumen)) {
            Storage::disk('public')->delete($perencanaan->file_dokumen);
        }

        $perencanaan->delete();

        ActivityLog::record('delete', 'bidang_1', (string) $perencanaan->id, "Menghapus dokumen perencanaan Bidang 1: {$judul}");

        return redirect()->route('bidang1.perencanaan.index')->with('success', 'Dokumen perencanaan berhasil dihapus.');
    }
}
