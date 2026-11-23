<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ArsipPendistribusian extends Model
{
    protected $table = 'arsip_pendistribusian';

    protected $fillable = [
        'sub_kategori',
        'program_rkat',
        'nomor_arsip',
        'status_proposal',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'tanggal_penyaluran',
        'tanggal_laporan_kejadian',
        'jenis_bencana_id',
        'nama_bencana',
        'program_manual',
        'asal_proposal',
        'deskripsi_kejadian',
        'asnaf',
        'desil',
        'nama_penerima_kelompok',
        'jumlah_kk_jiwa',
        'lokasi_kegiatan',
        'alamat',
        'anggaran_satuan',
        'jumlah_paket_kk',
        'total_anggaran',
        'sumber_dana',
        'file_bast',
        'file_lpj',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'tanggal_penyaluran' => 'date',
            'tanggal_laporan_kejadian' => 'date',
            'anggaran_satuan' => 'decimal:2',
            'total_anggaran' => 'decimal:2',
            'jumlah_kk_jiwa' => 'integer',
            'jumlah_paket_kk' => 'integer',
        ];
    }

    public function jenisBencana(): BelongsTo
    {
        return $this->belongsTo(MasterCategory::class, 'jenis_bencana_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lampiranFiles()
    {
        return $this->hasMany(ArsipLampiranFile::class, 'parent_id')->where('parent_type', 'pendistribusian');
    }

    /**
     * Scope data pendistribusian yang masuk ke laporan Bidang 3:
     * - Semua arsip berstatus 'selesai' pada periode tersebut, ATAU
     * - Semua data RLHB (Rumah Layak Huni BAZNAS) pada periode tersebut.
     */
    public function scopeForBidang3($query, int $tahun, $bulan = null)
    {
        return $query->where(function ($q) {
            $q->where('status_proposal', 'selesai')
              ->orWhere('sub_kategori', 'rlhb')
              ->orWhereRaw('LOWER(nama_kegiatan) LIKE ?', ['%rlhb%'])
              ->orWhereRaw("LOWER(COALESCE(nama_bencana, '')) LIKE ?", ['%rlhb%'])
              ->orWhereRaw('LOWER(nama_kegiatan) LIKE ?', ['%rumah layak huni%']);
        })->where(function ($q) use ($tahun, $bulan) {
            $q->where(function ($sq) use ($tahun, $bulan) {
                $sq->whereNotNull('tanggal_penyaluran')->whereYear('tanggal_penyaluran', $tahun);
                if ($bulan) {
                    $sq->whereMonth('tanggal_penyaluran', $bulan);
                }
            })->orWhere(function ($sq) use ($tahun, $bulan) {
                $sq->whereNull('tanggal_penyaluran')->whereYear('tanggal_kegiatan', $tahun);
                if ($bulan) {
                    $sq->whereMonth('tanggal_kegiatan', $bulan);
                }
            });
        });
    }

    public function isRlhb(): bool
    {
        $keg = mb_strtolower((string) $this->nama_kegiatan);
        $bnc = mb_strtolower((string) $this->nama_bencana);
        return $this->sub_kategori === 'rlhb'
            || str_contains($keg, 'rlhb')
            || str_contains($bnc, 'rlhb')
            || str_contains($keg, 'rumah layak huni');
    }
}
