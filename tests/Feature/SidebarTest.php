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
            'collection' => ['bidang1.penerimaan', 'bidang1.opd', 'bidang1.fitrah', 'bidang1.infak'],
            'muzaki' => [],
            'planning' => ['bidang1.perencanaan'],
            'distribution' => ['bidang2.pendistribusian'],
            'utilization' => ['bidang2.pendayagunaan'],
            'finance' => ['bidang3.laporan', 'bidang3.rkat', 'bidang3.asnaf', 'bidang3.program', 'bidang3.infak-terikat', 'bidang3.amil'],
            'administration' => ['bidang4.surat-masuk', 'bidang4.surat-keluar', 'bidang4.disposisi', 'bidang4.dokumen'],
        ];
        $roles = [
            'admin' => array_keys($groups),
            'ketua' => ['collection', 'muzaki', 'planning', 'distribution', 'utilization', 'finance', 'administration'],
            'waka_1' => ['collection', 'muzaki', 'planning'],
            'pelaksana_pengumpulan' => ['collection'],
            'pelaksana_pelaporan_perencanaan' => ['planning'],
            'waka_2' => ['distribution', 'utilization'],
            'pelaksana_pendistribusian' => ['distribution'],
            'pelaksana_pendayagunaan' => ['utilization'],
            'waka_3' => ['finance', 'collection', 'muzaki', 'planning'],
            'pelaksana_keuangan' => ['finance', 'distribution', 'utilization', 'collection', 'muzaki', 'planning'],
            'pelaksana_pelaporan_keuangan' => ['finance', 'distribution', 'utilization', 'collection', 'muzaki', 'planning'],
            'waka_4' => ['administration'],
            'pelaksana_administrasi' => ['administration'],
        ];

        foreach ($roles as $name => $visibleGroups) {
            $user = new User(['name' => 'Test', 'username' => $name, 'is_active' => true]);
            $user->setRelation('role', new Role(['name' => $name, 'display_name' => $name]));
            $this->actingAs($user);
            $html = view('layouts.sidebar')->render();

            foreach ($groups as $group => $routes) {
                foreach ($routes as $route) {
                    $link = 'href="'.match ($route) {
                        'bidang2.pendistribusian' => route('bidang2.data-master.index', ['modul' => 'pendistribusian']),
                        'bidang2.pendayagunaan' => route('bidang2.data-master.index', ['modul' => 'pendayagunaan']),
                        default => route($route.'.index'),
                    }.'"';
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
