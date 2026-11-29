<?php

namespace Tests\Feature;

use App\Models\ArsipPendayagunaan;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipSuratKeluar;
use App\Models\ArsipSuratMasuk;
use App\Models\MasterAkunAmil;
use App\Models\Opd;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\Role;
use App\Models\TransaksiAmil;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QueryOptimizationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $role = Role::create(['name' => 'admin', 'display_name' => 'Admin Sistem']);

        return User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
    }

    public function test_consolidated_financial_aggregates_return_exact_totals(): void
    {
        $admin = $this->createAdmin();
        $year = (int) date('Y');
        $today = "{$year}-06-15";

        PenerimaanPengumpulan::create([
            'tanggal_penerimaan' => $today,
            'nomor_bukti' => 'ZIS-001',
            'keterangan' => 'Zakat & infak',
            'jumlah_zakat' => 1000000,
            'jumlah_infak' => 250000,
            'jumlah_infak_terikat' => 150000,
            'total_penerimaan' => 1400000,
            'jumlah_muzaki' => 4,
        ]);
        PenerimaanPengumpulan::create([
            'tanggal_penerimaan' => $today,
            'nomor_bukti' => 'ZIS-002',
            'keterangan' => 'Zakat saja',
            'jumlah_zakat' => 500000,
            'jumlah_infak' => 0,
            'jumlah_infak_terikat' => 0,
            'total_penerimaan' => 500000,
            'jumlah_muzaki' => 2,
        ]);

        $opd = Opd::create(['name' => 'Dinas Pendidikan', 'code' => 'DISDIK']);
        PenerimaanOpd::create([
            'opd_id' => $opd->id,
            'tanggal_setor' => $today,
            'bulan' => 6,
            'tahun' => $year,
            'nama_pegawai' => 'Pegawai A',
            'penghasilan_kotor' => 5000000,
            'potongan_zakat' => 125000,
            'potongan_infak' => 25000,
            'total_potongan' => 150000,
        ]);

        PenerimaanZakatFitrah::create([
            'tanggal' => $today,
            'tahun_masehi' => $year,
            'nama_upz_muzaki' => 'UPZ Masjid A',
            'jenis_sumber' => 'kelurahan',
            'jumlah_jiwa' => 10,
            'bentuk_zakat' => 'keduanya',
            'nominal_uang' => 400000,
            'jumlah_beras_kg' => 25.5,
        ]);

        ArsipPendistribusian::create([
            'sub_kategori' => 'paket_logistik',
            'program_rkat' => 'kemanusiaan',
            'nomor_arsip' => 'DIST-001',
            'nama_kegiatan' => 'Bantuan logistik',
            'tanggal_kegiatan' => $today,
            'tanggal_penyaluran' => $today,
            'status_proposal' => 'selesai',
            'asnaf' => 'fakir',
            'nama_penerima_kelompok' => 'Keluarga Fakir',
            'jumlah_kk_jiwa' => 5,
            'total_anggaran' => 300000,
            'sumber_dana' => 'baznas',
        ]);

        ArsipPendayagunaan::create([
            'sub_kategori' => 'ekonomi',
            'program_rkat' => 'ekonomi',
            'nomor_arsip' => 'DAYA-001',
            'nama_program' => 'Z-Mart',
            'tanggal_kegiatan' => $today,
            'tanggal_penyerahan' => $today,
            'status_proposal' => 'selesai',
            'asnaf' => 'miskin',
            'nama_mustahik_lembaga' => 'Pelaku UMKM',
            'jenis_bantuan' => 'Modal Usaha',
            'jumlah_penerima' => 3,
            'nominal_bantuan' => 450000,
        ]);

        $akun = MasterAkunAmil::create([
            'kode_akun' => 'KAS-01',
            'nama_akun' => 'Kas Tunai Amil',
            'saldo_awal' => 1000000,
            'is_active' => true,
        ]);
        TransaksiAmil::create([
            'master_akun_amil_id' => $akun->id,
            'tanggal' => $today,
            'jenis_transaksi' => 'debit',
            'nominal' => 200000,
            'deskripsi' => 'Dana operasional',
        ]);
        TransaksiAmil::create([
            'master_akun_amil_id' => $akun->id,
            'tanggal' => $today,
            'jenis_transaksi' => 'kredit',
            'nominal' => 75000,
            'deskripsi' => 'ATK kantor',
        ]);

        // Dashboard
        $this->actingAs($admin)->get('/dashboard?tahun=' . $year)
            ->assertOk()
            ->assertViewHas('totalZakatMaal', 1500000.0)
            ->assertViewHas('totalInfak', 250000.0)
            ->assertViewHas('totalInfakTerikat', 150000.0)
            ->assertViewHas('totalPengumpulan', 1900000.0)
            ->assertViewHas('totalZakatFitrahUang', 400000.0)
            ->assertViewHas('totalZakatFitrahBeras', 25.5)
            ->assertViewHas('totalJiwaFitrah', 10)
            ->assertViewHas('totalPenyaluranB2', 750000.0)
            ->assertViewHas('totalMustahikB2', 8)
            ->assertViewHas('totalDebitAmil', 200000.0)
            ->assertViewHas('totalKreditAmil', 75000.0)
            ->assertViewHas('saldoKasAmil', 1125000.0);

        // Bidang 1 indexes
        $this->get(route('bidang1.penerimaan.index', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('totalZakat', 1500000.0)
            ->assertViewHas('totalInfak', 250000.0)
            ->assertViewHas('totalInfakTerikat', 150000.0)
            ->assertViewHas('grandTotal', 1900000.0)
            ->assertViewHas('totalMuzaki', 6);

        $this->get(route('bidang1.opd.index', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('totalGaji', 5000000.0)
            ->assertViewHas('totalZakat', 125000.0)
            ->assertViewHas('totalInfak', 25000.0)
            ->assertViewHas('grandTotal', 150000.0);

        $this->get(route('bidang1.fitrah.index', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('totalJiwa', 10)
            ->assertViewHas('totalUang', 400000.0)
            ->assertViewHas('totalBeras', 25.5)
            ->assertViewHas('countKelurahan', 1)
            ->assertViewHas('countPerorangan', 0);

        $this->get(route('bidang1.infak.index', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('totalTerikat', 150000.0)
            ->assertViewHas('totalTidakTerikat', 250000.0)
            ->assertViewHas('grandTotal', 400000.0)
            ->assertViewHas('totalTransaksi', 1);

        // Bidang 3 RKAT, Laporan (index + cetak), Asnaf
        $this->get(route('bidang3.rkat.index', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('realZakatMaal', 1500000.0)
            ->assertViewHas('realKemanusiaan', 300000.0)
            ->assertViewHas('realEkonomi', 450000.0)
            ->assertViewHas('realPendidikan', 0.0);

        $this->get(route('bidang3.laporan.cetak', ['tahun' => $year]))
            ->assertOk()
            ->assertViewHas('totPenerimaan', 2300000.0)
            ->assertViewHas('progPeduli', 300000.0)
            ->assertViewHas('progMakmur', 450000.0)
            ->assertViewHas('totAmilMasuk', 200000.0)
            ->assertViewHas('totAmilKeluar', 75000.0);

        $this->get(route('bidang3.asnaf.index', ['tahun' => $year, 'asnaf' => 'Fakir']))
            ->assertOk()
            ->assertViewHas('rekapInfak', fn ($r) => $r['Infak Terikat']['penerimaan'] === 150000.0 && $r['Infak Bebas']['penerimaan'] === 250000.0)
            ->assertViewHas('detailKegiatan', fn ($items) => $items->count() === 1 && $items->first()->nomor_arsip === 'DIST-001');
    }

    public function test_amil_index_avoids_n_plus_one_queries_across_many_accounts(): void
    {
        $admin = $this->createAdmin();
        $year = (int) date('Y');

        for ($i = 1; $i <= 6; $i++) {
            $akun = MasterAkunAmil::create([
                'kode_akun' => "AKUN-0{$i}",
                'nama_akun' => "Rekening {$i}",
                'saldo_awal' => $i * 100000,
                'is_active' => true,
            ]);
            TransaksiAmil::create([
                'master_akun_amil_id' => $akun->id,
                'tanggal' => "{$year}-05-01",
                'jenis_transaksi' => 'debit',
                'nominal' => 50000,
                'deskripsi' => "Masuk {$i}",
            ]);
            TransaksiAmil::create([
                'master_akun_amil_id' => $akun->id,
                'tanggal' => "{$year}-05-02",
                'jenis_transaksi' => 'kredit',
                'nominal' => 10000,
                'deskripsi' => "Keluar {$i}",
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($admin)->get(route('bidang3.amil.index', ['tahun' => $year]));
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        // 6 akun: saldo_awal sum (2.100.000) + 6*(50.000 - 10.000) = 2.340.000
        $response->assertOk()
            ->assertViewHas('totalDebit', 300000.0)
            ->assertViewHas('totalKredit', 60000.0)
            ->assertViewHas('totalSemuaKas', 2340000.0);

        $amilSelectCount = collect($queries)->filter(
            fn (array $q) => str_contains(strtolower($q['query']), 'from "transaksi_amil"')
        )->count();

        // Sebelum optimasi: 16+ query pada transaksi_amil (2*6 + paginate + count + 2 sum).
        // Sesudah optimasi: tepat 4 query (paginate count, paginate rows, period sum, group-by balances).
        $this->assertLessThanOrEqual(5, $amilSelectCount);
    }

    public function test_paginated_page_two_and_empty_periods_preserve_exact_totals(): void
    {
        $admin = $this->createAdmin();
        $year = (int) date('Y');
        $today = "{$year}-07-10";

        $opd = Opd::create(['name' => 'Dinas Sosial', 'code' => 'DINSOS']);
        $akun = MasterAkunAmil::create([
            'kode_akun' => 'KAS-PAGE2',
            'nama_akun' => 'Kas Operasional',
            'saldo_awal' => 0,
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 18; $i++) {
            PenerimaanPengumpulan::create([
                'tanggal_penerimaan' => $today,
                'nomor_bukti' => "PG2-{$i}",
                'keterangan' => 'Setoran infak terikat',
                'jumlah_zakat' => 1000,
                'jumlah_infak' => 200,
                'jumlah_infak_terikat' => 300,
                'total_penerimaan' => 1500,
                'jumlah_muzaki' => 1,
            ]);
            PenerimaanOpd::create([
                'opd_id' => $opd->id,
                'tanggal_setor' => $today,
                'bulan' => 7,
                'tahun' => $year,
                'nama_pegawai' => "Pegawai {$i}",
                'penghasilan_kotor' => 10000,
                'potongan_zakat' => 250,
                'potongan_infak' => 50,
                'total_potongan' => 300,
            ]);
            PenerimaanZakatFitrah::create([
                'tanggal' => $today,
                'tahun_masehi' => $year,
                'nama_upz_muzaki' => "Muzaki {$i}",
                'jenis_sumber' => 'perorangan',
                'jumlah_jiwa' => 2,
                'bentuk_zakat' => 'uang',
                'nominal_uang' => 50000,
                'jumlah_beras_kg' => 0,
            ]);
            TransaksiAmil::create([
                'master_akun_amil_id' => $akun->id,
                'tanggal' => $today,
                'jenis_transaksi' => 'debit',
                'nominal' => 5000,
                'deskripsi' => "Trx {$i}",
            ]);
            ArsipSuratMasuk::create([
                'nomor_surat' => "SM-{$i}",
                'tanggal_surat' => $today,
                'tanggal_diterima' => $today,
                'pengirim' => 'Instansi',
                'perihal' => "Perihal {$i}",
            ]);
            ArsipSuratKeluar::create([
                'nomor_surat' => "SK-{$i}",
                'tanggal_surat' => $today,
                'tujuan' => 'Instansi',
                'perihal' => "Perihal {$i}",
            ]);
        }

        $this->actingAs($admin);

        // Halaman ke-2 harus tetap menampilkan total keseluruhan 18 baris (bukan Rp 0)
        $this->get(route('bidang1.penerimaan.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('totalZakat', 18000.0)
            ->assertViewHas('grandTotal', 27000.0)
            ->assertViewHas('totalMuzaki', 18);

        $this->get(route('bidang1.opd.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('grandTotal', 5400.0);

        $this->get(route('bidang1.fitrah.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('totalJiwa', 36)
            ->assertViewHas('totalUang', 900000.0);

        $this->get(route('bidang3.amil.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('totalDebit', 90000.0);

        $this->get(route('bidang3.infak-terikat.index', ['tahun' => $year, 'page_masuk' => 2]))
            ->assertOk()
            ->assertViewHas('totalMasuk', 5400.0);

        $this->get(route('bidang4.surat-masuk.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('totalSurat', 18);

        $this->get(route('bidang4.surat-keluar.index', ['tahun' => $year, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('totalSurat', 18);

        // Tahun kosong pada seluruh controller yang dioptimasi tidak error dan mengembalikan 0
        $emptyYear = $year - 5;
        $this->get('/dashboard?tahun=' . $emptyYear)
            ->assertOk()
            ->assertViewHas('totalZakatMaal', 0.0)
            ->assertViewHas('totalPengumpulan', 0.0)
            ->assertViewHas('totalZakatFitrahUang', 0.0)
            ->assertViewHas('totalPenyaluranB2', 0.0)
            ->assertViewHas('totalMustahikB2', 0)
            ->assertViewHas('totalDebitAmil', 0.0)
            ->assertViewHas('totalKreditAmil', 0.0);

        $this->get(route('bidang1.penerimaan.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalZakat', 0.0)
            ->assertViewHas('grandTotal', 0.0)
            ->assertViewHas('totalMuzaki', 0);

        $this->get(route('bidang1.opd.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalGaji', 0.0)
            ->assertViewHas('grandTotal', 0.0);

        $this->get(route('bidang1.fitrah.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalJiwa', 0)
            ->assertViewHas('totalUang', 0.0)
            ->assertViewHas('countPerorangan', 0);

        $this->get(route('bidang1.infak.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('grandTotal', 0.0)
            ->assertViewHas('totalTransaksi', 0);

        $this->get(route('bidang3.rkat.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('realZakatMaal', 0.0)
            ->assertViewHas('realKemanusiaan', 0.0);

        $this->get(route('bidang3.laporan.cetak', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totPenerimaan', 0.0)
            ->assertViewHas('totPenyaluran', 0.0)
            ->assertViewHas('totAmilMasuk', 0.0);

        $this->get(route('bidang3.asnaf.index', ['tahun' => $emptyYear, 'asnaf' => 'Fakir']))
            ->assertOk()
            ->assertViewHas('totalSemuaAnggaran', 0)
            ->assertViewHas('detailKegiatan', fn ($items) => $items->isEmpty());

        $this->get(route('bidang3.amil.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalDebit', 0.0)
            ->assertViewHas('totalKredit', 0.0);

        $this->get(route('bidang3.infak-terikat.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalMasuk', 0.0);

        $this->get(route('bidang4.surat-masuk.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalSurat', 0);

        $this->get(route('bidang4.surat-keluar.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalSurat', 0);

        // Cabang saat belum ada akun amil aktif sama sekali (guard isNotEmpty)
        MasterAkunAmil::query()->update(['is_active' => false]);
        $this->get('/dashboard?tahun=' . $emptyYear)
            ->assertOk()
            ->assertViewHas('saldoKasAmil', 0.0);
        $this->get(route('bidang3.amil.index', ['tahun' => $emptyYear]))
            ->assertOk()
            ->assertViewHas('totalSemuaKas', 0);
    }
}
