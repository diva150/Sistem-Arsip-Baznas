<?php

namespace Tests\Feature;

use App\Http\Controllers\ArsipFileController;
use App\Models\ArsipDisposisi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentImportSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_spj_generate_word_blocks_readonly_roles_and_non_image_uploads(): void
    {
        Storage::fake('public');

        $waka2Role = Role::create(['name' => 'waka_2', 'display_name' => 'Waka II']);
        $waka2 = User::factory()->create(['role_id' => $waka2Role->id, 'is_active' => true]);

        $this->actingAs($waka2)->post(route('bidang2.spj.generate-word'), [
            'judul_dokumen' => 'SPJ Uji',
            'sections' => [['title' => 'Foto', 'images' => []]],
        ])->assertForbidden();

        $b2Role = Role::create(['name' => 'pelaksana_pendistribusian', 'display_name' => 'Pendistribusian']);
        $b2User = User::factory()->create(['role_id' => $b2Role->id, 'is_active' => true]);

        $this->actingAs($b2User)->post(route('bidang2.spj.generate-word'), [
            'judul_dokumen' => 'SPJ Uji',
            'sections' => [[
                'title' => 'Foto',
                'images' => [UploadedFile::fake()->create('shell.php', 1, 'application/x-php')],
            ]],
        ])->assertSessionHasErrors('sections.0.images.0');

        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_disposisi_word_import_does_not_expand_xxe_entities(): void
    {
        Storage::fake(ArsipFileController::DISK);

        $b4Role = Role::create(['name' => 'pelaksana_administrasi', 'display_name' => 'Administrasi']);
        $b4User = User::factory()->create(['role_id' => $b4Role->id, 'is_active' => true]);

        $tmpDocx = tempnam(sys_get_temp_dir(), 'xxe_');
        $zip = new \ZipArchive();
        $zip->open($tmpDocx, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $xxeXml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<!DOCTYPE foo [<!ENTITY xxe SYSTEM "file:///etc/hostname">]>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body><w:p><w:r><w:t>Perihal : &xxe;</w:t></w:r></w:p></w:body></w:document>';
        $zip->addFromString('word/document.xml', $xxeXml);
        $zip->close();

        $upload = new UploadedFile(
            $tmpDocx,
            'disposisi_xxe.docx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            null,
            true
        );

        $this->actingAs($b4User)->post(route('bidang4.disposisi.import-word'), [
            'file_word' => $upload,
        ])->assertRedirect();

        @unlink($tmpDocx);

        $hostname = trim((string) @file_get_contents('/etc/hostname'));
        $disposisi = ArsipDisposisi::first();
        if ($disposisi && $hostname !== '') {
            $this->assertStringNotContainsString($hostname, (string) $disposisi->perihal);
            $this->assertStringNotContainsString($hostname, (string) $disposisi->instruksi_disposisi);
        }
    }

    public function test_bidang4_surat_masuk_excel_export_uses_xlsx_download(): void
    {
        $b4Role = Role::create(['name' => 'pelaksana_administrasi', 'display_name' => 'Administrasi']);
        $b4User = User::factory()->create(['role_id' => $b4Role->id, 'is_active' => true]);

        $this->actingAs($b4User)
            ->get(route('bidang4.surat-masuk.export-excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
