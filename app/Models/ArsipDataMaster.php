<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArsipDataMaster extends Model
{
    protected $table = 'arsip_data_master';

    protected $fillable = [
        'nama_tabel',
        'deskripsi',
        'kolom',
        'bidang',
        'scope',
        'is_mustahik_source',
        'kolom_mapping',
        'jumlah_baris',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'kolom'              => 'array',
            'kolom_mapping'      => 'array',
            'is_mustahik_source' => 'boolean',
            'jumlah_baris'       => 'integer',
        ];
    }

    public function baris(): HasMany
    {
        return $this->hasMany(ArsipDataMasterBaris::class, 'arsip_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
