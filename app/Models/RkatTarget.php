<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RkatTarget extends Model
{
    protected $table = 'rkat_targets';

    protected $fillable = [
        'tahun',
        'target_zakat_maal',
        'target_infak_sedekah',
        'target_infak_terikat',
        'target_zakat_fitrah',
        'target_kemanusiaan',
        'target_pendidikan',
        'target_kesehatan',
        'target_ekonomi',
        'target_dakwah',
        'target_amil',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'target_zakat_maal' => 'decimal:2',
            'target_infak_sedekah' => 'decimal:2',
            'target_infak_terikat' => 'decimal:2',
            'target_zakat_fitrah' => 'decimal:2',
            'target_kemanusiaan' => 'decimal:2',
            'target_pendidikan' => 'decimal:2',
            'target_kesehatan' => 'decimal:2',
            'target_ekonomi' => 'decimal:2',
            'target_dakwah' => 'decimal:2',
            'target_amil' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
