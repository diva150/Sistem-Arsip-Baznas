<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiAmil extends Model
{
    protected $table = 'transaksi_amil';

    protected $fillable = [
        'master_akun_amil_id',
        'tanggal',
        'jenis_transaksi',
        'nominal',
        'deskripsi',
        'kode_rkat',
        'file_bukti',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function akunAmil(): BelongsTo
    {
        return $this->belongsTo(MasterAkunAmil::class, 'master_akun_amil_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
