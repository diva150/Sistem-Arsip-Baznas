<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use App\Models\KonfirmasiPengumpulan;
use App\Models\Muzaki;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\ActivityLog;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelaporanPengumpulanController extends Controller
{
    private const SOURCES = [
        'penerimaan' => PenerimaanPengumpulan::class,
        'opd' => PenerimaanOpd::class,
        'fitrah' => PenerimaanZakatFitrah::class,
        'muzaki' => Muzaki::class,
    ];

    private function source(string $type, int $id)
    {
        abort_unless(isset(self::SOURCES[$type]), 404);
        $model = self::SOURCES[$type];
        return $model::findOrFail($id);
    }

    private function rows(Request $request)
    {
        $year = (int) $request->input('tahun', date('Y'));
        $month = $request->input('bulan');
        $records = collect();
        $queries = [
            'penerimaan' => PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $year)->when($month, fn ($q) => $q->whereMonth('tanggal_penerimaan', $month))->get()->map(fn ($r) => ['type' => 'penerimaan', 'id' => $r->id, 'date' => $r->tanggal_penerimaan, 'name' => $r->keterangan, 'ref' => $r->nomor_bukti, 'detail' => 'Zakat, infak, dan infak terikat', 'amount' => (float) $r->total_penerimaan, 'file' => $r->file_bukti]),
            'opd' => PenerimaanOpd::with('opd')->where('tahun', $year)->when($month, fn ($q) => $q->where('bulan', $month))->get()->map(fn ($r) => ['type' => 'opd', 'id' => $r->id, 'date' => $r->tanggal_setor, 'name' => $r->opd?->name ?? 'OPD', 'ref' => sprintf('%02d/%d', $r->bulan, $r->tahun), 'detail' => ($r->nama_pegawai ? $r->nama_pegawai.' - ' : '').'Potongan zakat Rp '.number_format($r->potongan_zakat, 0, ',', '.').' / infak Rp '.number_format($r->potongan_infak, 0, ',', '.'), 'amount' => (float) $r->total_potongan, 'file' => $r->file_bukti]),
            'fitrah' => PenerimaanZakatFitrah::where('tahun_masehi', $year)->when($month, fn ($q) => $q->whereMonth('tanggal', $month))->get()->map(fn ($r) => ['type' => 'fitrah', 'id' => $r->id, 'date' => $r->tanggal, 'name' => $r->nama_upz_muzaki, 'ref' => $r->tahun_hijriah, 'detail' => number_format($r->jumlah_jiwa).' jiwa • '.number_format($r->jumlah_beras_kg, 1, ',', '.').' kg beras', 'amount' => (float) $r->nominal_uang, 'file' => $r->file_bukti]),
            'muzaki' => Muzaki::with('opd')->whereYear('created_at', $year)->when($month, fn ($q) => $q->whereMonth('created_at', $month))->get()->map(fn ($r) => ['type' => 'muzaki', 'subtype' => $r->type, 'id' => $r->id, 'date' => $r->created_at, 'name' => $r->name, 'ref' => $r->npwz, 'detail' => ucfirst($r->type).' • '.($r->opd?->name ?? 'Individu'), 'amount' => null, 'file' => null]),
        ];

        foreach ($queries as $type => $items) {
            foreach ($items as $item) $records->push($item);
        }
        if ($request->filled('jenis')) $records = $records->where('type', $request->jenis);
        if ($request->filled('subjenis')) $records = $records->filter(fn ($r) => $r['type'] === 'muzaki' && ($r['subtype'] ?? null) === $request->subjenis);
        if ($request->filled('search')) {
            $term = mb_strtolower($request->search);
            $records = $records->filter(fn ($r) => str_contains(mb_strtolower(($r['name'] ?? '').' '.($r['ref'] ?? '').' '.($r['detail'] ?? '')), $term));
        }
        $history = $records->isEmpty() ? collect() : KonfirmasiPengumpulan::where(function ($q) use ($records) {
            foreach ($records->groupBy('type') as $type => $rows) $q->orWhere(fn ($part) => $part->where('source_type', $type)->whereIn('source_id', $rows->pluck('id')));
        })->latest('tanggal_konfirmasi')->latest()->get()->groupBy(fn ($r) => $r->source_type.':'.$r->source_id);
        $records = $records->map(function ($row) use ($history) {
            $events = $history->get($row['type'].':'.$row['id'], collect());
            $row['status'] = $events->first()?->status ?? 'belum_dikonfirmasi';
            $row['history_count'] = $events->count();
            return $row;
        });
        if ($request->filled('status')) $records = $records->where('status', $request->status);
        return $records->sortByDesc('date')->values();
    }

    public function index(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|min:2000|max:2100',
            'bulan' => 'nullable|integer|between:1,12',
            'jenis' => ['nullable', Rule::in(['penerimaan', 'opd', 'fitrah', 'muzaki'])],
            'subjenis' => ['nullable', Rule::in(['individu', 'opd', 'korporasi'])],
            'status' => ['nullable', Rule::in(['belum_dikonfirmasi', 'dalam_proses', 'terkonfirmasi', 'perlu_perbaikan'])],
            'search' => 'nullable|string|max:100',
        ]);
        $rows = $this->rows($request);
        if ($request->boolean('export')) {
            $path = tempnam(sys_get_temp_dir(), 'pengumpulan_');
            Xlsx::write(['Jenis', 'Tanggal', 'Nama', 'Referensi', 'Rincian', 'Nominal', 'Status Konfirmasi'], $rows->map(fn ($r) => [$r['type'], $r['date'], $r['name'], $r['ref'], $r['detail'], $r['amount'], $r['status']])->all(), $path);
            return response()->download($path, 'rekap-pengumpulan.xlsx')->deleteFileAfterSend(true);
        }
        return view('bidang1.pelaporan-pengumpulan.index', compact('rows'));
    }

    public function create(string $source_type, int $source_id)
    {
        $record = $this->source($source_type, $source_id);
        return view('bidang1.pelaporan-pengumpulan.create', compact('record', 'source_type'));
    }

    public function store(Request $request, string $source_type, int $source_id)
    {
        $this->source($source_type, $source_id);
        $data = $request->validate([
            'tanggal_konfirmasi' => 'required|date', 'narahubung' => 'nullable|string|max:255',
            'media_konfirmasi' => ['required', Rule::in(['whatsapp', 'telepon', 'email', 'langsung', 'surat'])],
            'status' => ['required', Rule::in(['belum_dikonfirmasi', 'dalam_proses', 'terkonfirmasi', 'perlu_perbaikan'])],
            'hasil_konfirmasi' => 'nullable|string', 'catatan_petugas' => 'nullable|string',
        ]);
        $data += ['source_type' => $source_type, 'source_id' => $source_id, 'created_by' => auth()->id()];
        KonfirmasiPengumpulan::create($data);
        ActivityLog::record('create', 'bidang_1', $source_type.':'.$source_id, 'Mencatat riwayat konfirmasi pengumpulan dengan status '.$data['status']);
        return redirect()->route('bidang1.pelaporan-pengumpulan.index')->with('success', 'Riwayat konfirmasi berhasil disimpan.');
    }

    public function history(string $source_type, int $source_id)
    {
        $this->source($source_type, $source_id);
        $history = KonfirmasiPengumpulan::with('creator')->where(compact('source_type', 'source_id'))->latest('tanggal_konfirmasi')->latest()->get();
        return view('bidang1.pelaporan-pengumpulan.history', compact('history', 'source_type', 'source_id'));
    }
}
