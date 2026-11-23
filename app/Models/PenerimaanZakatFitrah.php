<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenerimaanZakatFitrah extends Model
{
    protected $table = 'penerimaan_zakat_fitrah';

    protected $fillable = [
        'tanggal',
        'tahun_masehi',
        'tahun_hijriah',
        'nama_upz_muzaki',
        'jenis_sumber',
        'lokasi',
        'jumlah_jiwa',
        'bentuk_zakat',
        'nominal_uang',
        'jumlah_beras_kg',
        'file_bukti',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tahun_masehi' => 'integer',
            'jumlah_jiwa' => 'integer',
            'nominal_uang' => 'decimal:2',
            'jumlah_beras_kg' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
