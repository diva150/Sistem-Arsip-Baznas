<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterAkunAmil extends Model
{
    protected $table = 'master_akun_amil';

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'nomor_rekening',
        'saldo_awal',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'saldo_awal' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiAmil::class, 'master_akun_amil_id');
    }
}
