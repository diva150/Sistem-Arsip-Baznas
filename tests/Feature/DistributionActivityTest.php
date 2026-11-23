<?php

namespace Tests\Feature;

use App\Models\MasterCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Tests\TestCase;

class DistributionActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_catalog_excludes_inactive_and_other_groups_but_preserves_current_name(): void
    {
        foreach ([['2', 'kegiatan_pendistribusian', 'Bantuan pangan', true], ['2', 'kegiatan_pendistribusian', 'Kegiatan lama', false], ['1', 'kegiatan_pendistribusian', 'Bidang lain', true], ['2', 'jenis_bencana', 'Banjir', true]] as [$bidang, $group, $name, $active]) {
            MasterCategory::create(['bidang' => $bidang, 'group' => $group, 'name' => $name, 'is_active' => $active]);
        }

        $this->assertSame(['Bantuan pangan'], MasterCategory::distributionActivities());
        $this->assertSame(['Bantuan pangan', 'Kegiatan lama'], MasterCategory::distributionActivities('Kegiatan lama'));
        $rules = ['nama_kegiatan' => ['required', Rule::in(MasterCategory::distributionActivities())]];
        $this->assertTrue(Validator::make(['nama_kegiatan' => 'Nama bebas'], $rules)->fails());
        $this->assertTrue(Validator::make(['nama_kegiatan' => 'Bantuan pangan'], $rules)->passes());
    }
}
