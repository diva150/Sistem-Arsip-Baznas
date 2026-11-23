<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonfirmasiPengumpulan extends Model
{
    protected $table = 'konfirmasi_pengumpulan';

    protected $fillable = ['source_type', 'source_id', 'tanggal_konfirmasi', 'narahubung', 'media_konfirmasi', 'status', 'hasil_konfirmasi', 'catatan_petugas', 'created_by'];

    protected function casts(): array
    {
        return ['tanggal_konfirmasi' => 'date'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
