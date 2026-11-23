<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_lands_on_its_own_page_after_login(): void
    {
        $homes = [
            'admin' => 'dashboard',
            'ketua' => 'dashboard',
            'waka_1' => 'bidang1.penerimaan.index',
            'pelaksana_pengumpulan' => 'bidang1.penerimaan.index',
            'pelaksana_pelaporan_perencanaan' => 'bidang1.perencanaan.index',
            'waka_2' => 'dashboard',
            'pelaksana_pendistribusian' => 'dashboard',
            'pelaksana_pendayagunaan' => 'bidang2.pendayagunaan.index',
            'waka_3' => 'bidang3.laporan.index',
            'pelaksana_keuangan' => 'bidang3.laporan.index',
            'pelaksana_pelaporan_keuangan' => 'bidang3.laporan.index',
            'pelaksana_administrasi' => 'bidang4.surat-masuk.index',
        ];

        foreach ($homes as $name => $home) {
            $role = Role::create(['name' => $name, 'display_name' => $name]);
            $user = User::factory()->create(['role_id' => $role->id, 'username' => $name, 'password' => 'test-password', 'is_active' => true]);

            $this->withSession(['url.intended' => route('bidang1.penerimaan.index')])
                ->post('/login', ['login' => $name, 'password' => 'test-password'])
                ->assertRedirect(route($home))
                ->assertSessionMissing('url.intended');
            $this->assertAuthenticatedAs($user);
            $this->assertSame($home, $user->homeRoute());

            if ($home !== 'dashboard') {
                $this->get('/dashboard')->assertRedirect(route($home));
            }
            $this->get(route($home))->assertOk();
            $this->post('/logout')->assertRedirect(route('login'));
        }
    }

    public function test_invalid_accounts_cannot_open_dashboard(): void
    {
        $role = Role::create(['name' => 'unknown', 'display_name' => 'Unknown']);
        foreach ([['role_id' => null], ['role_id' => $role->id], ['is_active' => false]] as $attributes) {
            $user = User::factory()->create($attributes);
            $this->actingAs($user)->get('/dashboard')->assertForbidden();
        }
    }
}
