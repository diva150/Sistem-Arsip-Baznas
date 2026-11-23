<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_and_print_use_real_columns_and_period_totals(): void
    {
        $role = Role::create(['name' => 'pelaksana_keuangan', 'display_name' => 'Keuangan']);
        $this->actingAs(User::factory()->create(['role_id' => $role->id, 'is_active' => true]));

        foreach (['2026-10-05', '2026-09-05', '2025-10-05'] as $date) {
            DB::table('penerimaan_zakat_fitrah')->insert([
                'tanggal' => $date, 'tahun_masehi' => substr($date, 0, 4),
                'nama_upz_muzaki' => 'Uji', 'nominal_uang' => 100,
            ]);
            DB::table('arsip_pendistribusian')->insert([
                'nomor_arsip' => $date, 'nama_kegiatan' => 'Uji',
                'sub_kategori' => 'paket_logistik', 'program_rkat' => 'kemanusiaan',
                'tanggal_kegiatan' => $date, 'tanggal_penyaluran' => $date,
                'nama_penerima_kelompok' => 'Uji', 'total_anggaran' => 30,
            ]);
            DB::table('arsip_pendayagunaan')->insert([
                'nomor_arsip' => $date, 'nama_program' => 'Uji',
                'sub_kategori' => 'kesehatan_preventif', 'program_rkat' => 'kesehatan',
                'nama_mustahik_lembaga' => 'Uji', 'jenis_bantuan' => 'Uji',
                'tanggal_kegiatan' => $date, 'tanggal_penyerahan' => $date,
                'nominal_bantuan' => 20,
            ]);
        }

        foreach ([['tahun' => 2026, 'bulan' => 10], ['tahun' => 2026]] as $filter) {
            $factor = isset($filter['bulan']) ? 1 : 2;
            foreach (['bidang3.laporan.index', 'bidang3.laporan.cetak'] as $route) {
                $response = $this->get(route($route, $filter))->assertOk()
                    ->assertViewHas('totFitrah', 100.0 * $factor)
                    ->assertViewHas('totPenerimaan', 100.0 * $factor)
                    ->assertViewHas('totPenyaluran', 50.0 * $factor)
                    ->assertViewHas('surplusDefisit', 50.0 * $factor);
                if ($route === 'bidang3.laporan.cetak') {
                    $response->assertViewHas('progPeduli', 30.0 * $factor)
                        ->assertViewHas('progSehat', 20.0 * $factor);
                }
            }
        }
    }

    public function test_finance_archive_pages_use_real_columns_and_period_filters(): void
    {
        $this->test_report_and_print_use_real_columns_and_period_totals();
        DB::table('arsip_pendistribusian')->update(['asnaf' => 'miskin', 'keterangan' => 'Infak Terikat']);
        DB::table('arsip_pendayagunaan')->update(['asnaf' => 'miskin']);

        $this->get(route('bidang3.rkat.index', ['tahun' => 2026]))->assertOk()
            ->assertViewHas('realZakatFitrah', 200.0)
            ->assertViewHas('realKemanusiaan', 60.0)
            ->assertViewHas('realKesehatan', 40.0);

        foreach ([['tahun' => 2026, 'bulan' => 10], ['tahun' => 2026]] as $filter) {
            $factor = isset($filter['bulan']) ? 1 : 2;
            $this->get(route('bidang3.asnaf.index', $filter + ['asnaf' => 'Miskin']))->assertOk()
                ->assertViewHas('totalSemuaAnggaran', 50.0 * $factor)
                ->assertViewHas('detailKegiatan', fn ($rows) => $rows->count() === 2 * $factor
                    && $rows->every(fn ($row) => $row->tanggal_penyaluran && $row->total_anggaran > 0));
            $this->get(route('bidang3.program.index', $filter + ['program' => 'Gorontalo Sehat']))->assertOk()
                ->assertViewHas('grandTotalRealisasi', 50.0 * $factor)
                ->assertViewHas('kegiatanList', fn ($rows) => $rows->count() === $factor
                    && $rows->every(fn ($row) => (float) $row->total_anggaran === 20.0));
            $this->get(route('bidang3.infak-terikat.index', $filter + ['search' => 'Uji']))->assertOk()
                ->assertViewHas('totalKeluar', 30.0 * $factor);
        }
    }
}
