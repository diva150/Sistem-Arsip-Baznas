<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKeuanganArsip extends Model
{
    protected $table = 'laporan_keuangan_arsip';

    protected $fillable = [
        'periode_bulan',
        'periode_tahun',
        'jenis_laporan',
        'judul_laporan',
        'file_pdf',
        'file_excel',
        'catatan',
        'generated_by',
    ];

    protected function casts(): array
    {
        return [
            'periode_bulan' => 'integer',
            'periode_tahun' => 'integer',
        ];
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
