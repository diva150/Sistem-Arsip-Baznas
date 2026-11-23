<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipDisposisi extends Model
{
    protected $table = 'arsip_disposisi';

    protected $fillable = [
        'surat_masuk_id',
        'nomor_surat_rujukan',
        'tanggal_disposisi',
        'pemberi_disposisi',
        'tujuan_disposisi',
        'perihal',
        'catatan_instruksi',
        'file_lembar_disposisi',
        'link_google_drive',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_disposisi' => 'date',
        ];
    }

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(ArsipSuratMasuk::class, 'surat_masuk_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
