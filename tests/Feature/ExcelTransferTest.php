<?php

namespace Tests\Feature;

use App\Models\Muzaki;
use App\Models\PenerimaanPengumpulan;
use App\Models\Role;
use App\Models\User;
use App\Support\Xlsx;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ExcelTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_excel_roundtrip_imports_valid_rows_and_rejects_invalid_rows_atomically(): void
    {
        $role = Role::create(['name' => 'pelaksana_pengumpulan', 'display_name' => 'Pengumpulan']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $columns = ['name', 'npwz', 'nik', 'phone', 'email', 'address', 'opd_id', 'type'];
        $path = tempnam(sys_get_temp_dir(), 'xlsx_');
        Xlsx::write($columns, [['Siti', '', '', '', '', '', '', 'individu']], $path);
        $this->actingAs($user)->post(route('excel.import', 'muzaki'), [
            'excel' => new UploadedFile($path, 'muzaki.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
        ])->assertSessionHasNoErrors();
        $this->assertSame('Siti', Muzaki::first()->name);

        Xlsx::write($columns, [['Ali', '', '', '', '', '', '', 'individu'], ['', '', '', '', '', '', '', 'salah']], $path);
        $this->post(route('excel.import', 'muzaki'), [
            'excel' => new UploadedFile($path, 'muzaki.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
        ])->assertSessionHasErrors('excel');
        $this->assertSame(1, Muzaki::count());
        unlink($path);
    }

    public function test_import_reuses_receipt_validation_and_calculates_total(): void
    {
        $role = Role::create(['name' => 'pelaksana_pengumpulan', 'display_name' => 'Pengumpulan']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $path = tempnam(sys_get_temp_dir(), 'xlsx_');
        $headers = ['tanggal_penerimaan', 'nomor_bukti', 'keterangan', 'jumlah_zakat', 'jumlah_infak', 'jumlah_infak_terikat', 'jumlah_muzaki'];
        Xlsx::write($headers, [[date('Y-m-d'), 'ZIS-1', 'Setoran', 100, 20, 5, 1]], $path);
        $this->actingAs($user)->post(route('excel.import', 'penerimaan'), [
            'excel' => new UploadedFile($path, 'penerimaan.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
        ])->assertSessionHasNoErrors();
        $this->assertEquals(125, PenerimaanPengumpulan::firstOrFail()->total_penerimaan);
        unlink($path);
    }

    public function test_computed_bidang_three_reports_export(): void
    {
        $role = Role::create(['name' => 'waka_3', 'display_name' => 'Waka III']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        foreach (['asnaf', 'program', 'infak-terikat', 'laporan', 'rkat-realisasi'] as $report) {
            $this->actingAs($user)->get(route('excel.report', $report))->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        }
    }
}
