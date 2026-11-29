<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class ArsipLampiranFile extends Model
{
    public static function storeUploads(Request $request, Model $arsip, string $type): void
    {
        foreach ($request->file('lampiran_tambahan', []) as $file) {
            static::create([
                'parent_type' => $type,
                'parent_id' => $arsip->id,
                'file_path' => $file->store('arsip/bidang2/lampiran', \App\Http\Controllers\ArsipFileController::DISK),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => auth()->id(),
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Simpan foto/berkas dari input bernama $inputName dengan judul kategori (mis. "Foto Bukti Bencana").
     */
    public static function storeTitled(Request $request, Model $arsip, string $type, string $inputName, string $title): void
    {
        foreach ((array) $request->file($inputName, []) as $file) {
            if (!$file) {
                continue;
            }
            static::create([
                'parent_type' => $type,
                'parent_id' => $arsip->id,
                'file_path' => $file->store('arsip/bidang2/lampiran', \App\Http\Controllers\ArsipFileController::DISK),
                'file_name' => $file->getClientOriginalName(),
                'file_title' => $title,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => auth()->id(),
                'created_at' => now(),
            ]);
        }
    }
    public $timestamps = false;

    protected $table = 'arsip_lampiran_files';

    protected $fillable = [
        'parent_type',
        'parent_id',
        'file_path',
        'file_name',
        'file_title',
        'file_size',
        'mime_type',
        'uploaded_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
