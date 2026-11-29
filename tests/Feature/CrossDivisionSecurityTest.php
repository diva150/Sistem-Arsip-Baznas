<?php

namespace Tests\Feature;

use App\Http\Controllers\ArsipFileController;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\MasterCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrossDivisionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_batch_delete_data_master_only_deletes_bidang_two_non_program_tables(): void
    {
        $b2Role = Role::create(['name' => 'pelaksana_pendistribusian', 'display_name' => 'Pendistribusian']);
        $b2User = User::factory()->create(['role_id' => $b2Role->id, 'is_active' => true]);

        $b2Table = ArsipDataMaster::create([
            'nama_tabel' => 'TABEL B2', 'kolom' => ['Nama'], 'bidang' => '2', 'scope' => 'pendistribusian', 'jumlah_baris' => 0,
        ]);
        $programTable = ArsipDataMaster::create([
            'nama_tabel' => 'TABEL PROGRAM', 'kolom' => ['Nama'], 'bidang' => '2', 'scope' => 'berkas_program_ekonomi', 'jumlah_baris' => 0,
        ]);
        $b4Table = ArsipDataMaster::create([
            'nama_tabel' => 'TABEL B4', 'kolom' => ['Nama'], 'bidang' => '4', 'scope' => 'bidang4_surat_masuk', 'jumlah_baris' => 0,
        ]);

        $this->actingAs($b2User)->post(route('batch-delete.destroy', 'data-master'), [
            'action' => 'all',
        ])->assertRedirect();

        $this->assertDatabaseMissing('arsip_data_master', ['id' => $b2Table->id]);
        $this->assertDatabaseHas('arsip_data_master', ['id' => $programTable->id]);
        $this->assertDatabaseHas('arsip_data_master', ['id' => $b4Table->id]);
    }

    public function test_admin_batch_delete_categories_uses_master_category(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $admin = User::factory()->create(['role_id' => $adminRole->id, 'is_active' => true]);
        $cat = MasterCategory::create(['bidang' => '4', 'group' => 'surat_masuk', 'name' => 'Uji Kategori', 'is_active' => true]);

        $this->actingAs($admin)->post(route('batch-delete.destroy', 'categories'), [
            'action' => 'selected',
            'ids' => [$cat->id],
        ])->assertRedirect();

        $this->assertDatabaseMissing('master_categories', ['id' => $cat->id]);
    }

    public function test_data_master_blocks_scope_spoofing_and_cross_table_row_idor(): void
    {
        $b2Role = Role::create(['name' => 'pelaksana_pendistribusian', 'display_name' => 'Pendistribusian']);
        $b2User = User::factory()->create(['role_id' => $b2Role->id, 'is_active' => true]);

        // Bidang 2 user spoofing bidang=2 while targeting bidang4 scope must be blocked
        $this->actingAs($b2User)->post(route('bidang2.data-master.store-manual'), [
            'nama_tabel' => 'SPOOF',
            'kolom_raw' => 'A,B',
            'modul' => 'bidang4_surat_masuk',
            'bidang' => '2',
        ])->assertForbidden();

        // Cross-table row IDOR returns 404
        $b2Table = ArsipDataMaster::create([
            'nama_tabel' => 'B2', 'kolom' => ['Nama'], 'bidang' => '2', 'scope' => 'pendistribusian', 'jumlah_baris' => 1,
        ]);
        $b4Table = ArsipDataMaster::create([
            'nama_tabel' => 'B4', 'kolom' => ['Nama'], 'bidang' => '4', 'scope' => 'bidang4_surat_masuk', 'jumlah_baris' => 1,
        ]);
        $b4Row = ArsipDataMasterBaris::create([
            'arsip_id' => $b4Table->id, 'data' => ['Nama' => 'Rahasia'], 'urutan' => 1,
        ]);

        $this->actingAs($b2User)
            ->delete(route('bidang2.data-master.baris.destroy', [$b2Table, $b4Row]))
            ->assertNotFound();

        $this->assertDatabaseHas('arsip_data_master_baris', ['id' => $b4Row->id]);
    }

    public function test_private_arsip_file_route_enforces_auth_and_bidang_access(): void
    {
        Storage::fake(ArsipFileController::DISK);
        Storage::disk(ArsipFileController::DISK)->put('arsip/bidang4/disposisi/disp.pdf', '%PDF-1.4 test');
        Storage::disk(ArsipFileController::DISK)->put('arsip/bidang4/surat_masuk/sm.pdf', '%PDF-1.4 test');

        $this->get(route('arsip.file', ['path' => 'arsip/bidang4/surat_masuk/sm.pdf']))
            ->assertRedirect(route('login'));

        $b1Role = Role::create(['name' => 'pelaksana_pengumpulan', 'display_name' => 'Pengumpulan']);
        $b1User = User::factory()->create(['role_id' => $b1Role->id, 'is_active' => true]);
        $this->actingAs($b1User)
            ->get(route('arsip.file', ['path' => 'arsip/bidang4/surat_masuk/sm.pdf']))
            ->assertForbidden();

        $waka2Role = Role::create(['name' => 'waka_2', 'display_name' => 'Waka II']);
        $waka2 = User::factory()->create(['role_id' => $waka2Role->id, 'is_active' => true]);
        $this->actingAs($waka2)
            ->get(route('arsip.file', ['path' => 'arsip/bidang4/disposisi/disp.pdf']))
            ->assertOk();
        $this->actingAs($waka2)
            ->get(route('arsip.file', ['path' => 'arsip/bidang4/surat_masuk/sm.pdf']))
            ->assertForbidden();
    }
}
