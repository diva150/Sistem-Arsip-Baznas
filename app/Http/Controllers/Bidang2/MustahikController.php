<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mustahik;
use App\Models\ActivityLog;
use Illuminate\Validation\Rule;

class MustahikController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $asnaf = $request->get('asnaf');
        $statusAktif = $request->get('status_aktif');

        $query = Mustahik::with('creator')
            ->whereYear('created_at', $tahun);

        if ($asnaf) {
            $query->where('asnaf', $asnaf);
        }

        if ($statusAktif) {
            $query->where('status_aktif', $statusAktif);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kartu', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%");
            });
        }

        $mustahiks = $query->latest()->paginate(15)->withQueryString();

        $totalAktif = (clone $query)->where('status_aktif', 'aktif')->count();
        $totalTidakAktif = (clone $query)->where('status_aktif', 'tidak_aktif')->count();

        return view('bidang2.mustahik.index', compact(
            'mustahiks',
            'tahun',
            'asnaf',
            'statusAktif',
            'totalAktif',
            'totalTidakAktif'
        ));
    }

    public function create()
    {
        return view('bidang2.mustahik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kartu' => 'required|string|max:50|unique:mustahik,nomor_kartu',
            'nik' => 'nullable|string|max:30',
            'no_kk' => 'nullable|string|max:30',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'rt_rw' => 'nullable|string|max:20',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:30',
            'asnaf' => 'required|in:fakir,miskin,muallaf,riqab,gharimin,fisabilillah,ibnu_sabil,amil',
            'desil' => 'nullable|integer|between:1,10',
            'status_aktif' => 'required|in:aktif,tidak_aktif',
            'catatan' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $mustahik = Mustahik::create($validated);

        ActivityLog::record(
            'create',
            'bidang_2',
            (string) $mustahik->id,
            "Menambahkan data mustahik: {$mustahik->nomor_kartu} - {$mustahik->nama}"
        );

        return redirect()->route('bidang2.mustahik.index')->with('success', 'Data mustahik berhasil disimpan.');
    }

    public function show(Mustahik $mustahik)
    {
        $mustahik->load('creator');
        return view('bidang2.mustahik.show', compact('mustahik'));
    }

    public function edit(Mustahik $mustahik)
    {
        return view('bidang2.mustahik.edit', compact('mustahik'));
    }

    public function update(Request $request, Mustahik $mustahik)
    {
        $validated = $request->validate([
            'nomor_kartu' => 'required|string|max:50|unique:mustahik,nomor_kartu,' . $mustahik->id,
            'nik' => 'nullable|string|max:30',
            'no_kk' => 'nullable|string|max:30',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'rt_rw' => 'nullable|string|max:20',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:30',
            'asnaf' => 'required|in:fakir,miskin,muallaf,riqab,gharimin,fisabilillah,ibnu_sabil,amil',
            'desil' => 'nullable|integer|between:1,10',
            'status_aktif' => 'required|in:aktif,tidak_aktif',
            'catatan' => 'nullable|string',
        ]);

        $mustahik->update($validated);

        ActivityLog::record(
            'update',
            'bidang_2',
            (string) $mustahik->id,
            "Memperbarui data mustahik: {$mustahik->nomor_kartu} - {$mustahik->nama}"
        );

        return redirect()->route('bidang2.mustahik.index')->with('success', 'Data mustahik berhasil diperbarui.');
    }

    public function destroy(Mustahik $mustahik)
    {
        $nomorKartu = $mustahik->nomor_kartu;
        $nama = $mustahik->nama;
        $id = (string) $mustahik->id;

        $mustahik->delete();

        ActivityLog::record(
            'delete',
            'bidang_2',
            $id,
            "Menghapus data mustahik: {$nomorKartu} - {$nama}"
        );

        return redirect()->route('bidang2.mustahik.index')->with('success', 'Data mustahik berhasil dihapus.');
    }
}
