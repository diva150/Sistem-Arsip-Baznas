<?php

namespace Tests\Feature;

use App\Models\ArsipPendistribusian;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsnafDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporting_staff_can_open_source_archive_from_asnaf_detail(): void
    {
        $role = Role::create(['name' => 'pelaksana_pelaporan_keuangan', 'display_name' => 'Pelaporan']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $arsip = ArsipPendistribusian::create([
            'sub_kategori' => 'paket_logistik', 'program_rkat' => 'kemanusiaan',
            'nomor_arsip' => 'ASNAF-1', 'nama_kegiatan' => 'Bantuan pangan',
            'tanggal_kegiatan' => date('Y-m-d'), 'tanggal_penyaluran' => date('Y-m-d'),
            'status_proposal' => 'selesai', 'asnaf' => 'fakir',
            'nama_penerima_kelompok' => 'Keluarga A', 'jumlah_kk_jiwa' => 1,
            'total_anggaran' => 100, 'sumber_dana' => 'baznas',
        ]);

        $this->actingAs($user)->get(route('bidang3.asnaf.index', ['asnaf' => 'Fakir']))
            ->assertOk()->assertSee(route('bidang2.pendistribusian.show', $arsip));
        $this->get(route('bidang2.pendistribusian.show', $arsip))->assertOk();
    }
}
