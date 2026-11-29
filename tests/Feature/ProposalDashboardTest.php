<?php

namespace Tests\Feature;

use App\Models\ArsipPendistribusian;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProposalDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_waka_sees_status_counts_and_only_completed_budget(): void
    {
        $role = Role::create(['name' => 'waka_2', 'display_name' => 'Waka II']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $base = [
            'sub_kategori' => 'paket_logistik', 'program_rkat' => 'kemanusiaan',
            'nama_kegiatan' => 'Bantuan Paket Logistik', 'tanggal_kegiatan' => date('Y-m-d'),
            'asnaf' => 'miskin', 'nama_penerima_kelompok' => 'Kelompok',
            'jumlah_kk_jiwa' => 1, 'sumber_dana' => 'baznas',
        ];
        ArsipPendistribusian::create($base + ['nomor_arsip' => 'P-1', 'status_proposal' => 'masuk', 'total_anggaran' => 500]);
        ArsipPendistribusian::create($base + ['nomor_arsip' => 'P-2', 'status_proposal' => 'selesai', 'tanggal_penyaluran' => date('Y-m-d'), 'total_anggaran' => 100]);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Anggaran terpakai: Rp 100')->assertSee('Proposal Pendistribusian');
        $this->followingRedirects()->get(route('bidang2.pendistribusian.index', ['status_proposal' => 'masuk']))->assertOk()->assertSee('P-1')->assertDontSee('P-2');
        $this->get(route('waka2.disposisi.index'))->assertOk();
        $this->get(route('bidang4.disposisi.index'))->assertForbidden();
    }
}
