<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /** @return array{debit: float, kredit: float} */
    public static function sumDebitKredit(Builder $query): array
    {
        $totals = (clone $query)->toBase()
            ->selectRaw("COALESCE(SUM(CASE WHEN jenis_transaksi = 'debit' THEN nominal ELSE 0 END), 0) as debit, COALESCE(SUM(CASE WHEN jenis_transaksi = 'kredit' THEN nominal ELSE 0 END), 0) as kredit")
            ->first();

        return [
            'debit' => (float) ($totals->debit ?? 0),
            'kredit' => (float) ($totals->kredit ?? 0),
        ];
    }
}
