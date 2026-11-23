<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipPerencanaanBidang1 extends Model
{
    protected $table = 'arsip_perencanaan_bidang1';

    protected $fillable = [
        'tahun',
        'judul_dokumen',
        'target_pengumpulan',
        'file_dokumen',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'target_pengumpulan' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
