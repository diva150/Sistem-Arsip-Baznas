<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    public function test_roles_see_their_sidebar_archives(): void
    {
        $groups = [
            'collection' => ['bidang1.penerimaan', 'bidang1.opd', 'bidang1.fitrah', 'bidang1.konfirmasi'],
            'muzaki' => ['bidang1.muzaki'],
            'planning' => ['bidang1.perencanaan'],
            'distribution' => ['bidang2.pendistribusian'],
            'utilization' => ['bidang2.pendayagunaan'],
            'finance' => ['bidang3.laporan', 'bidang3.rkat', 'bidang3.asnaf', 'bidang3.program', 'bidang3.infak-terikat', 'bidang3.amil'],
            'administration' => ['bidang4.surat-masuk', 'bidang4.surat-keluar', 'bidang4.disposisi', 'bidang4.dokumen'],
        ];
        $roles = [
            'admin' => array_keys($groups),
            'ketua' => array_keys($groups),
            'waka_1' => ['collection', 'muzaki', 'planning'],
            'pelaksana_pengumpulan' => ['collection'],
            'pelaksana_pelaporan_perencanaan' => ['planning'],
            'waka_2' => ['distribution', 'utilization'],
            'pelaksana_pendistribusian' => ['distribution'],
            'pelaksana_pendayagunaan' => ['utilization'],
            'waka_3' => ['finance'],
            'pelaksana_keuangan' => ['finance'],
            'pelaksana_pelaporan_keuangan' => ['finance'],
            'pelaksana_administrasi' => ['administration'],
        ];

        foreach ($roles as $name => $visibleGroups) {
            $user = new User(['name' => 'Test', 'username' => $name, 'is_active' => true]);
            $user->setRelation('role', new Role(['name' => $name, 'display_name' => $name]));
            $this->actingAs($user);
            $html = view('layouts.sidebar')->render();

            foreach ($groups as $group => $routes) {
                foreach ($routes as $route) {
                    $link = 'href="'.route($route.'.index').'"';
                    $hiddenFinanceLink = $name === 'pelaksana_keuangan' && in_array($route, ['bidang3.laporan', 'bidang3.amil'], true);
                    if (in_array($group, $visibleGroups, true) && !$hiddenFinanceLink) {
                        $this->assertStringContainsString($link, $html, "$name: $route");
                    } else {
                        $this->assertStringNotContainsString($link, $html, "$name: $route");
                    }
                }
            }
        }
    }
}
