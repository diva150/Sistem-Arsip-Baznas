<?php

namespace Tests\Feature;

use App\Models\ArsipLampiranFile;
use App\Models\Muzaki;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WordAttachmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_word_upload_and_download_follow_bidang_permissions(): void
    {
        Storage::fake();
        $writerRole = Role::create(['name' => 'pelaksana_pengumpulan', 'display_name' => 'Pengumpulan']);
        $readerRole = Role::create(['name' => 'waka_1', 'display_name' => 'Waka I']);
        $writer = User::factory()->create(['role_id' => $writerRole->id, 'is_active' => true]);
        $reader = User::factory()->create(['role_id' => $readerRole->id, 'is_active' => true]);
        $record = Muzaki::create(['name' => 'Siti', 'type' => 'individu']);

        $this->actingAs($writer)->post(route('word.upload', ['muzaki', $record->id]), [
            'word' => UploadedFile::fake()->create('surat.docx', 10, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertSessionHasNoErrors();
        $file = ArsipLampiranFile::firstOrFail();
        Storage::assertExists($file->file_path);
        $this->actingAs($reader)->get(route('word.download', ['muzaki', $record->id, $file->id]))->assertOk();
        $this->post(route('word.upload', ['muzaki', $record->id]), [
            'word' => UploadedFile::fake()->create('kedua.docx', 10, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertForbidden();
    }

    public function test_report_word_is_scoped_to_bidang_three(): void
    {
        $role = Role::create(['name' => 'pelaksana_pelaporan_keuangan', 'display_name' => 'Pelaporan']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $period = (int) date('Y') * 100;
        $this->actingAs($user)->get(route('word.index', ['report-asnaf', $period]))->assertOk();
        $this->get(route('word.index', ['report-asnaf', $period + 99]))->assertNotFound();
    }
}
