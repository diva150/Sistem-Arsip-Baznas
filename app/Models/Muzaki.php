<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Muzaki extends Model
{
    protected $table = 'muzaki';

    protected $fillable = [
        'name',
        'npwz',
        'nik',
        'phone',
        'email',
        'address',
        'opd_id',
        'type',
        'kegiatan_rkat',
        'via',
        'nominal_terakhir',
        'sumber_data',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_terakhir' => 'decimal:2',
        ];
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function konfirmasi(): HasMany
    {
        return $this->hasMany(KonfirmasiMuzaki::class);
    }

    public function fitrah(): HasMany
    {
        return $this->hasMany(PenerimaanZakatFitrah::class, 'nama_upz_muzaki', 'name');
    }
}
