<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mustahik extends Model
{
    protected $table = 'mustahik';

    protected $fillable = [
        'nomor_kartu',
        'nik',
        'no_kk',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'rt_rw',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'telepon',
        'asnaf',
        'desil',
        'status_aktif',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'desil' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
