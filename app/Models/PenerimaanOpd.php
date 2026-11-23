<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenerimaanOpd extends Model
{
    protected $table = 'penerimaan_opd';

    protected $fillable = [
        'opd_id',
        'tanggal_setor',
        'bulan',
        'tahun',
        'nama_pegawai',
        'penghasilan_kotor',
        'potongan_zakat',
        'potongan_infak',
        'total_potongan',
        'file_bukti',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_setor' => 'date',
            'bulan' => 'integer',
            'tahun' => 'integer',
            'penghasilan_kotor' => 'decimal:2',
            'potongan_zakat' => 'decimal:2',
            'potongan_infak' => 'decimal:2',
            'total_potongan' => 'decimal:2',
        ];
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
