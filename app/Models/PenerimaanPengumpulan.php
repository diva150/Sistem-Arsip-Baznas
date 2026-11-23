<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenerimaanPengumpulan extends Model
{
    protected $table = 'penerimaan_pengumpulan';

    protected $fillable = [
        'tanggal_penerimaan',
        'nomor_bukti',
        'keterangan',
        'jumlah_zakat',
        'jumlah_infak',
        'jumlah_infak_terikat',
        'total_penerimaan',
        'jumlah_muzaki',
        'file_bukti',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penerimaan' => 'date',
            'jumlah_zakat' => 'decimal:2',
            'jumlah_infak' => 'decimal:2',
            'jumlah_infak_terikat' => 'decimal:2',
            'total_penerimaan' => 'decimal:2',
            'jumlah_muzaki' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function konfirmasi(): HasMany
    {
        return $this->hasMany(KonfirmasiMuzaki::class, 'penerimaan_id');
    }
}
