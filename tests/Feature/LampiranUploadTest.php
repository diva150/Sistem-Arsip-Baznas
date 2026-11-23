<?php

namespace Tests\Feature;

use App\Models\ArsipLampiranFile;
use App\Models\ArsipPendistribusian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LampiranUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_multiple_documents_are_saved_without_overwriting(): void
    {
        Storage::fake('public');
        $arsip = new ArsipPendistribusian;
        $arsip->id = 7;
        $request = Request::create('/', 'POST', [], [], [
            'lampiran_tambahan' => [
                UploadedFile::fake()->create('berita-acara.pdf', 10, 'application/pdf'),
                UploadedFile::fake()->image('dokumentasi.jpg'),
            ],
        ]);

        ArsipLampiranFile::storeUploads($request, $arsip, 'pendistribusian');

        $this->assertSame(2, ArsipLampiranFile::count());
        $this->assertCount(2, ArsipLampiranFile::pluck('file_path')->unique());
        ArsipLampiranFile::pluck('file_path')->each(fn ($path) => Storage::disk('public')->assertExists($path));
    }
}
