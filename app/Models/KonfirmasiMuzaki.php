<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonfirmasiMuzaki extends Model
{
    protected $table = 'konfirmasi_muzaki';

    protected $fillable = [
        'penerimaan_id',
        'muzaki_id',
        'tanggal_konfirmasi',
        'nomor_bukti',
        'media_konfirmasi',
        'status',
        'catatan',
        'file_kuitansi',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_konfirmasi' => 'date',
        ];
    }

    public function muzaki(): BelongsTo
    {
        return $this->belongsTo(Muzaki::class);
    }

    public function penerimaan(): BelongsTo
    {
        return $this->belongsTo(PenerimaanPengumpulan::class, 'penerimaan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
