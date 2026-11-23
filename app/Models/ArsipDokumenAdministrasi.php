<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipDokumenAdministrasi extends Model
{
    protected $table = 'arsip_dokumen_administrasi';

    protected $fillable = [
        'kategori_dokumen',
        'judul_dokumen',
        'nomor_dokumen',
        'tanggal_dokumen',
        'tahun',
        'deskripsi',
        'file_dokumen',
        'link_google_drive',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dokumen' => 'date',
            'tahun' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
