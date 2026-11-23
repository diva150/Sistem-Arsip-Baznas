<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipDataMasterBaris extends Model
{
    protected $table = 'arsip_data_master_baris';

    protected $fillable = [
        'arsip_id',
        'data',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(ArsipDataMaster::class, 'arsip_id');
    }
}
