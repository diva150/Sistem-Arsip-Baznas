<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterAkunAmil;
use App\Models\TransaksiAmil;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AmilController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $akunId = $request->get('akun_id');

        $akuns = MasterAkunAmil::where('is_active', true)->get();

        $query = TransaksiAmil::with(['akunAmil', 'creator'])->whereYear('tanggal', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($akunId) {
            $query->where('master_akun_amil_id', $akunId);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('deskripsi', 'like', "%{$s}%")
                  ->orWhere('kode_rkat', 'like', "%{$s}%");
            });
        }

        $transaksis = $query->latest('tanggal')->latest('id')->paginate(15)->withQueryString();

        // Calculate totals
        $totalDebit = (float) (clone $query)->where('jenis_transaksi', 'debit')->sum('nominal');
        $totalKredit = (float) (clone $query)->where('jenis_transaksi', 'kredit')->sum('nominal');
        $saldoPeriode = $totalDebit - $totalKredit;

        // Hitung total saldo semua akun amil (saldo awal + akumulasi debit - akumulasi kredit)
        $akunBalances = $akuns->map(function($a) {
            $debit = (float) TransaksiAmil::where('master_akun_amil_id', $a->id)->where('jenis_transaksi', 'debit')->sum('nominal');
            $kredit = (float) TransaksiAmil::where('master_akun_amil_id', $a->id)->where('jenis_transaksi', 'kredit')->sum('nominal');
            $a->saldo_sekarang = (float) $a->saldo_awal + $debit - $kredit;
            return $a;
        });

        $totalSemuaKas = $akunBalances->sum('saldo_sekarang');

        ActivityLog::record('view', 'bidang_3', null, "Melihat buku kas & bank amil Tahun {$tahun}");

        return view('bidang3.amil.index', compact(
            'tahun',
            'bulan',
            'akunId',
            'akuns',
            'transaksis',
            'totalDebit',
            'totalKredit',
            'saldoPeriode',
            'akunBalances',
            'totalSemuaKas'
        ));
    }

    public function create()
    {
        $akuns = MasterAkunAmil::where('is_active', true)->get();
        return view('bidang3.amil.create', compact('akuns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'master_akun_amil_id' => 'required|exists:master_akun_amil,id',
            'tanggal' => 'required|date',
            'jenis_transaksi' => 'required|in:debit,kredit',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|string',
            'kode_rkat' => 'nullable|string|max:50',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'BUKTI_AMIL_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang3/amil', $filename, 'public');
        }

        $data['created_by'] = Auth::id();

        $transaksi = TransaksiAmil::create($data);

        $jenisStr = $transaksi->jenis_transaksi === 'debit' ? 'Penerimaan/Debit' : 'Pengeluaran/Kredit';
        ActivityLog::record(
            'create',
            'bidang_3',
            (string) $transaksi->id,
            "Mencatat transaksi amil {$jenisStr} sebesar Rp " . number_format($transaksi->nominal, 0, ',', '.') . " ({$transaksi->deskripsi})"
        );

        return redirect()->route('bidang3.amil.index')->with('success', 'Transaksi amil berhasil dicatat.');
    }

    public function edit(TransaksiAmil $amil)
    {
        $akuns = MasterAkunAmil::where('is_active', true)->get();
        return view('bidang3.amil.edit', compact('amil', 'akuns'));
    }

    public function update(Request $request, TransaksiAmil $amil)
    {
        $data = $request->validate([
            'master_akun_amil_id' => 'required|exists:master_akun_amil,id',
            'tanggal' => 'required|date',
            'jenis_transaksi' => 'required|in:debit,kredit',
            'nominal' => 'required|numeric|min:1',
            'deskripsi' => 'required|string',
            'kode_rkat' => 'nullable|string|max:50',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_bukti')) {
            if ($amil->file_bukti && Storage::disk('public')->exists($amil->file_bukti)) {
                Storage::disk('public')->delete($amil->file_bukti);
            }
            $file = $request->file('file_bukti');
            $filename = 'BUKTI_AMIL_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang3/amil', $filename, 'public');
        }

        $amil->update($data);

        ActivityLog::record(
            'update',
            'bidang_3',
            (string) $amil->id,
            "Memperbarui transaksi amil ID {$amil->id} ({$amil->deskripsi})"
        );

        return redirect()->route('bidang3.amil.index')->with('success', 'Transaksi amil berhasil diperbarui.');
    }

    public function destroy(TransaksiAmil $amil)
    {
        $desk = $amil->deskripsi;
        $id = $amil->id;

        if ($amil->file_bukti && Storage::disk('public')->exists($amil->file_bukti)) {
            Storage::disk('public')->delete($amil->file_bukti);
        }

        $amil->delete();

        ActivityLog::record('delete', 'bidang_3', (string) $id, "Menghapus transaksi amil ({$desk})");

        return redirect()->route('bidang3.amil.index')->with('success', 'Transaksi amil berhasil dihapus.');
    }

    public function storeAkun(Request $request)
    {
        $data = $request->validate([
            'kode_akun' => 'required|string|max:50|unique:master_akun_amil,kode_akun',
            'nama_akun' => 'required|string|max:255',
            'nomor_rekening' => 'nullable|string|max:50',
            'saldo_awal' => 'required|numeric|min:0',
        ]);

        MasterAkunAmil::create($data);

        return redirect()->route('bidang3.amil.index')->with('success', 'Rekening/Akun amil baru berhasil ditambahkan.');
    }
}
