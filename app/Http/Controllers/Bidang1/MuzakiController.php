<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Muzaki;
use App\Models\Opd;
use App\Models\PenerimaanZakatFitrah;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanPengumpulan;
use App\Models\KonfirmasiMuzaki;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class MuzakiController extends Controller
{
    public function index(Request $request)
    {
        $query = Muzaki::with('opd', 'konfirmasi');

        // Filter Kategori
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter Instansi OPD
        if ($request->filled('opd_id')) {
            $query->where('opd_id', $request->opd_id);
        }

        // Filter Kegiatan RKAT
        if ($request->filled('kegiatan_rkat')) {
            $query->where('kegiatan_rkat', $request->kegiatan_rkat);
        }

        // Filter Via Asal Setoran
        if ($request->filled('via')) {
            $query->where('via', $request->via);
        }

        // Filter Sumber Data
        if ($request->filled('sumber_data')) {
            $query->where('sumber_data', $request->sumber_data);
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('npwz', 'like', "%{$s}%")
                  ->orWhere('nik', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $muzakis = $query->latest('id')->paginate(15)->withQueryString();
        $opds = Opd::orderBy('name')->get();

        // Statistik Master Muzaki
        $stats = [
            'total'        => Muzaki::count(),
            'individu'     => Muzaki::where('type', 'individu')->count(),
            'opd'          => Muzaki::where('type', 'opd')->orWhereNotNull('opd_id')->count(),
            'fitrah'       => Muzaki::where('kegiatan_rkat', 'zakat_fitrah')->count(),
            'maal'         => Muzaki::whereIn('kegiatan_rkat', ['maal_perorangan', 'maal_badan_usaha'])->count(),
            'totalNominal' => (float) Muzaki::sum('nominal_terakhir'),
        ];

        return view('bidang1.muzaki.index', compact('muzakis', 'opds', 'stats'));
    }

    public function create()
    {
        $opds = Opd::orderBy('name')->get();
        return view('bidang1.muzaki.create', compact('opds'));
    }

    public function store(Request $request)
    {
        if ($request->filled('tambah_zakat')) {
            $request->merge([
                'tambah_zakat' => \App\Http\Controllers\Bidang2\ArsipPendistribusianController::parseCurrencyInput($request->input('tambah_zakat')),
            ]);
        }

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'npwz'          => 'nullable|string|max:50',
            'nik'           => 'nullable|string|max:30',
            'phone'         => 'nullable|string|max:30',
            'email'         => 'nullable|email|max:255',
            'address'       => 'nullable|string',
            'opd_id'        => 'nullable|exists:opd,id',
            'type'          => 'required|in:individu,opd,korporasi',
            'kegiatan_rkat' => 'nullable|in:zakat_fitrah,maal_perorangan,maal_badan_usaha,opd',
            'via'           => 'nullable|string|max:50',
            'tambah_zakat'  => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable|string',
        ]);

        $tambahZakat = (float) ($request->tambah_zakat ?? 0);
        unset($data['tambah_zakat']);
        $data['nominal_terakhir'] = $tambahZakat;
        $data['sumber_data'] = 'manual';

        DB::transaction(function () use ($data, $tambahZakat, $request, &$muzaki) {
            $muzaki = Muzaki::create($data);

            // Jika ada nominal setoran zakat awal, otomatis bukukan ke transaksi terkait & buat konfirmasi
            if ($tambahZakat > 0) {
                $viaLabel = match ($request->via) {
                    'bank_bsi'     => 'Bank BSI',
                    'bank_sulutgo' => 'Bank SulutGo',
                    'bank_bri'     => 'Bank BRI',
                    'bank_mandiri' => 'Bank Mandiri',
                    'bank_bca'     => 'Bank BCA',
                    'bank_btn'     => 'Bank BTN',
                    'bank_muamalat'=> 'Bank Muamalat',
                    'bank_lainnya' => 'Bank / Transfer',
                    default        => 'Uang Tunai / Kasir',
                };

                if ($request->kegiatan_rkat === 'zakat_fitrah') {
                    // Masukkan ke penerimaan_zakat_fitrah sesuai kolom tabel sebenarnya
                    PenerimaanZakatFitrah::create([
                        'tanggal'          => now()->toDateString(),
                        'tahun_masehi'     => (int) date('Y'),
                        'tahun_hijriah'    => '1447 H',
                        'nama_upz_muzaki'  => $muzaki->name,
                        'lokasi'           => $muzaki->address ?: 'Kota Gorontalo',
                        'jumlah_jiwa'      => 1,
                        'bentuk_zakat'     => 'uang',
                        'nominal_uang'     => $tambahZakat,
                        'jumlah_beras_kg'  => 0,
                        'keterangan'       => ($request->keterangan ?: 'Setoran Zakat Fitrah via Form Tambah Muzaki') . " [Via: {$viaLabel}]",
                        'created_by'       => auth()->id(),
                    ]);
                } else {
                    // Masukkan ke penerimaan_pengumpulan (ZIS Bulanan)
                    $nomorBukti = 'B1-ZIS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
                    $penerimaan = PenerimaanPengumpulan::create([
                        'tanggal_penerimaan'   => now()->toDateString(),
                        'nomor_bukti'          => $nomorBukti,
                        'keterangan'           => ($request->keterangan ?: "Penerimaan Zakat (" . ($request->kegiatan_rkat ?: 'ZIS') . ") dari {$muzaki->name}") . " [Via: {$viaLabel}]",
                        'jumlah_zakat'         => $tambahZakat,
                        'jumlah_infak'         => 0,
                        'jumlah_infak_terikat' => 0,
                        'total_penerimaan'     => $tambahZakat,
                        'jumlah_muzaki'        => 1,
                        'created_by'           => auth()->id(),
                    ]);

                    // Otomatis terbitkan Konfirmasi Kuitansi sesuai kolom tabel konfirmasi_muzaki
                    KonfirmasiMuzaki::create([
                        'muzaki_id'          => $muzaki->id,
                        'penerimaan_id'      => $penerimaan->id,
                        'nomor_bukti'        => $nomorBukti,
                        'tanggal_konfirmasi' => now()->toDateString(),
                        'media_konfirmasi'   => 'cetak_langsung',
                        'status'             => 'terkirim',
                        'catatan'            => "Kuitansi otomatis saat entri formulir Master Muzaki [Via: {$viaLabel}].",
                        'created_by'         => auth()->id(),
                    ]);
                }
            }
        });

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $muzaki->id,
            "Menambahkan master data muzaki: {$muzaki->name} (NPWZ: " . ($muzaki->npwz ?: '-') . ")" . ($tambahZakat > 0 ? " dengan setoran Rp " . number_format($tambahZakat, 0, ',', '.') : '')
        );

        $msg = "Data muzaki {$muzaki->name} berhasil ditambahkan.";
        if ($tambahZakat > 0) {
            $msg .= " Setoran zakat sebesar Rp " . number_format($tambahZakat, 0, ',', '.') . " telah otomatis dibukukan ke sistem penerimaan.";
        }

        return redirect()->route('bidang1.muzaki.index')->with('success', $msg);
    }

    public function show(Muzaki $muzaki)
    {
        $muzaki->load('opd', 'konfirmasi.penerimaan');
        return view('bidang1.muzaki.show', compact('muzaki'));
    }

    public function edit(Muzaki $muzaki)
    {
        $opds = Opd::orderBy('name')->get();
        return view('bidang1.muzaki.edit', compact('muzaki', 'opds'));
    }

    public function update(Request $request, Muzaki $muzaki)
    {
        if ($request->filled('nominal_terakhir')) {
            $request->merge([
                'nominal_terakhir' => \App\Http\Controllers\Bidang2\ArsipPendistribusianController::parseCurrencyInput($request->input('nominal_terakhir')),
            ]);
        }

        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'npwz'             => 'nullable|string|max:50',
            'nik'              => 'nullable|string|max:30',
            'phone'            => 'nullable|string|max:30',
            'email'            => 'nullable|email|max:255',
            'address'          => 'nullable|string',
            'opd_id'           => 'nullable|exists:opd,id',
            'type'             => 'required|in:individu,opd,korporasi',
            'kegiatan_rkat'    => 'nullable|in:zakat_fitrah,maal_perorangan,maal_badan_usaha,opd',
            'via'              => 'nullable|string|max:50',
            'nominal_terakhir' => 'nullable|numeric|min:0',
            'keterangan'       => 'nullable|string',
        ]);

        $muzaki->update($data);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $muzaki->id,
            "Memperbarui data muzaki: {$muzaki->name}"
        );

        return redirect()->route('bidang1.muzaki.index')->with('success', 'Data muzaki berhasil diperbarui.');
    }

    public function destroy(Muzaki $muzaki)
    {
        $name = $muzaki->name;
        $muzaki->delete();

        ActivityLog::record(
            'delete',
            'bidang_1',
            (string) $muzaki->id,
            "Menghapus master data muzaki: {$name}"
        );

        return redirect()->route('bidang1.muzaki.index')->with('success', 'Data muzaki berhasil dihapus.');
    }

    /**
     * Sinkronisasi Semua Data dari Seluruh Tabel ke Master Muzaki
     */
    public function syncFromAllTablesAction(Request $request)
    {
        $count = $this->syncFromAllTables();

        return redirect()->route('bidang1.muzaki.index')->with('success', "Sinkronisasi selesai! {$count} data muzaki baru dari tabel Zakat Fitrah, Potongan OPD, dan Penerimaan ZIS berhasil diintegrasikan ke Master Muzaki.");
    }

    /**
     * Helper Mesin Sinkronisasi Lintas Tabel
     */
    public static function syncFromAllTables(): int
    {
        $created = 0;

        // 1. Sinkronisasi dari Zakat Fitrah
        $fitrahs = PenerimaanZakatFitrah::whereNotNull('nama_upz_muzaki')
            ->where('nama_upz_muzaki', '!=', '')
            ->get();

        foreach ($fitrahs as $f) {
            $name = trim($f->nama_upz_muzaki);
            if ($name === '' || is_numeric($name)) continue;

            $m = Muzaki::firstOrNew(['name' => $name]);
            if (!$m->exists) {
                $m->type = $f->jenis_sumber === 'opd' ? 'opd' : 'individu';
                $m->kegiatan_rkat = 'zakat_fitrah';
                $m->via = 'tunai';
                $m->nominal_terakhir = (float) $f->nominal_uang > 0 ? (float) $f->nominal_uang : 0;
                $m->sumber_data = 'zakat_fitrah';
                $m->keterangan = $f->keterangan ?: "Zakat Fitrah {$f->tahun_hijriah}";
                $m->address = $f->lokasi ?: 'Kota Gorontalo';
                $m->save();
                $created++;
            }
        }

        // 2. Sinkronisasi dari Potongan OPD
        $opds = PenerimaanOpd::with('opd')->get();
        foreach ($opds as $o) {
            $name = trim($o->nama_pegawai ?: ($o->opd?->name ?? ''));
            if ($name === '' || is_numeric($name)) continue;

            $m = Muzaki::firstOrNew(['name' => $name]);
            if (!$m->exists) {
                $m->opd_id = $o->opd_id;
                $m->type = $o->nama_pegawai ? 'individu' : 'opd';
                $m->kegiatan_rkat = 'opd';
                $m->via = 'bank_sulutgo';
                $m->nominal_terakhir = (float) $o->total_potongan;
                $m->sumber_data = 'opd';
                $m->keterangan = "Potongan ZIS " . ($o->opd?->name ?? 'OPD') . " Bulan " . $o->bulan . "/" . $o->tahun;
                $m->address = 'Kota Gorontalo';
                $m->save();
                $created++;
            }
        }

        // 3. Sinkronisasi dari Konfirmasi / Penerimaan ZIS Bulanan
        $konfirmasis = KonfirmasiMuzaki::with('muzaki')->get();
        foreach ($konfirmasis as $k) {
            if ($k->muzaki && !$k->muzaki->kegiatan_rkat) {
                $k->muzaki->kegiatan_rkat = 'maal_perorangan';
                $k->muzaki->via = $k->metode_pembayaran ?: 'tunai';
                $k->muzaki->sumber_data = 'zis_bulanan';
                $k->muzaki->save();
            }
        }

        return $created;
    }
}
