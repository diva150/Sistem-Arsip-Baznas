<?php

namespace App\Http\Controllers\Bidang2;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipLampiranFile;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipPendistribusian;
use App\Models\Mustahik;
use App\Support\Docx\DocxGenerator;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BerkasProgramDayagunaController extends Controller
{
    /**
     * Kolom standar untuk tabel Mustahik & Rincian Harga Bahan pada setiap program.
     */
    public const STANDARD_COLUMNS = [
        'Nama Lengkap Mustahik',
        'Rincian Dana yang Dianggarkan (Rp)',
        'Daftar Rincian Bahan & Harga',
        'Total Harga Bahan Otomatis (Rp)',
        'Status Rincian',
    ];

    /**
     * Katalog lengkap 3 Bidang & 11 Program Pendayagunaan BAZNAS Kota Gorontalo.
     */
    public static function catalog(): array
    {
        return [
            'ekonomi' => [
                'key'         => 'ekonomi',
                'label'       => 'Bidang Ekonomi',
                'full_label'  => 'Bidang Ekonomi Produktif',
                'icon'        => 'bi-shop-window',
                'badge_class' => 'bg-success-subtle text-success border-success-subtle',
                'color'       => '#164D3A',
                'programs'    => [
                    'z_mart' => [
                        'key'         => 'z_mart',
                        'bidang'      => 'ekonomi',
                        'number'      => '1',
                        'name'        => 'Pemberdayaan Z-Mart',
                        'short_name'  => 'Pemberdayaan Z-Mart',
                        'icon'        => 'bi-cart4',
                        'keywords'    => ['z-mart', 'zmart', 'z mart', 'warung', 'ritel mikro'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Pemberdayaan Z-Mart.',
                    ],
                    'z_chicken' => [
                        'key'         => 'z_chicken',
                        'bidang'      => 'ekonomi',
                        'number'      => '2',
                        'name'        => 'Pemberdayaan Retail Pangan (Z-Chicken)',
                        'short_name'  => 'Retail Pangan (Z-Chicken)',
                        'icon'        => 'bi-cup-straw',
                        'keywords'    => ['z-chicken', 'zchicken', 'z chicken', 'chickn', 'retail pangan', 'ayam'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Retail Pangan (Z-Chicken).',
                    ],
                    'peternakan' => [
                        'key'         => 'peternakan',
                        'bidang'      => 'ekonomi',
                        'number'      => '3',
                        'name'        => 'Pemberdayaan Peternakan',
                        'short_name'  => 'Pemberdayaan Peternakan',
                        'icon'        => 'bi-egg-fried',
                        'keywords'    => ['peternakan', 'ternak', 'kambing', 'sapi', 'ayam petelur'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Pemberdayaan Peternakan.',
                    ],
                    'santripreneur' => [
                        'key'         => 'santripreneur',
                        'bidang'      => 'ekonomi',
                        'number'      => '4',
                        'name'        => 'Program Santripreneur',
                        'short_name'  => 'Program Santripreneur',
                        'icon'        => 'bi-briefcase-fill',
                        'keywords'    => ['santripreneur', 'santripeneur', 'santri'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program Santripreneur.',
                    ],
                    'zcd' => [
                        'key'         => 'zcd',
                        'bidang'      => 'ekonomi',
                        'number'      => '5',
                        'name'        => 'Program Zakat Community Development (ZCD)',
                        'short_name'  => 'Zakat Community Dev (ZCD)',
                        'icon'        => 'bi-people-fill',
                        'keywords'    => ['zcd', 'community', 'komunitas'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program ZCD.',
                    ],
                    'z_coffee' => [
                        'key'         => 'z_coffee',
                        'bidang'      => 'ekonomi',
                        'number'      => '8',
                        'name'        => 'Program Z-Coffee',
                        'short_name'  => 'Program Z-Coffee',
                        'icon'        => 'bi-cup-hot-fill',
                        'keywords'    => ['z-coffee', 'z-coffe', 'zcoffee', 'zcoffe', 'kopi'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program Z-Coffee.',
                    ],
                ],
            ],

            'kesehatan' => [
                'key'         => 'kesehatan',
                'label'       => 'Bidang Kesehatan',
                'full_label'  => 'Bidang Kesehatan Masyarakat',
                'icon'        => 'bi-heart-pulse-fill',
                'badge_class' => 'bg-danger-subtle text-danger border-danger-subtle',
                'color'       => '#9B1C1C',
                'programs'    => [
                    'stunting' => [
                        'key'         => 'stunting',
                        'bidang'      => 'kesehatan',
                        'number'      => '1',
                        'name'        => 'Program dan Pencegahan Penanggulangan Stunting',
                        'short_name'  => 'Pencegahan & Penanggulangan Stunting',
                        'icon'        => 'bi-shield-plus',
                        'keywords'    => ['stunting', 'gizi', 'pmt', 'balita'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Penanggulangan Stunting.',
                    ],
                    'fasilitas_kesehatan' => [
                        'key'         => 'fasilitas_kesehatan',
                        'bidang'      => 'kesehatan',
                        'number'      => '2',
                        'name'        => 'Bantuan Operasional Fasilitas Kesehatan',
                        'short_name'  => 'Operasional Fasilitas Kesehatan',
                        'icon'        => 'bi-hospital-fill',
                        'keywords'    => ['fasilitas kesehatan', 'faskes', 'operasional', 'kesehatan', 'medis'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Operasional Fasilitas Kesehatan.',
                    ],
                ],
            ],

            'pendidikan' => [
                'key'         => 'pendidikan',
                'label'       => 'Bidang Pendidikan',
                'full_label'  => 'Bidang Pendidikan & SDM',
                'icon'        => 'bi-mortarboard-fill',
                'badge_class' => 'bg-primary-subtle text-primary border-primary-subtle',
                'color'       => '#1E429F',
                'programs'    => [
                    'beasiswa_pt' => [
                        'key'         => 'beasiswa_pt',
                        'bidang'      => 'pendidikan',
                        'number'      => '1',
                        'name'        => 'Bantuan Beasiswa Pendidikan Tinggi Dalam Negeri',
                        'short_name'  => 'Beasiswa Pendidikan Tinggi DN',
                        'icon'        => 'bi-award-fill',
                        'keywords'    => ['beasiswa', 'pendidikan tinggi', 'mahasiswa', 'ukt', 'kampus'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan / Komponen Beasiswa (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan.',
                    ],
                    'pembinaan_karakter' => [
                        'key'         => 'pembinaan_karakter',
                        'bidang'      => 'pendidikan',
                        'number'      => '2',
                        'name'        => 'Program Pembinaan dan Pengembangan Karakter dan Kompetensi',
                        'short_name'  => 'Pembinaan Karakter & Kompetensi',
                        'icon'        => 'bi-person-check-fill',
                        'keywords'    => ['pembinaan', 'karakter', 'kompetensi', 'pelatihan'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Pembinaan Karakter & Kompetensi.',
                    ],
                    'infrastruktur_pendidikan' => [
                        'key'         => 'infrastruktur_pendidikan',
                        'bidang'      => 'pendidikan',
                        'number'      => '3',
                        'name'        => 'Bantuan Infrastruktur Pendidikan',
                        'short_name'  => 'Infrastruktur Pendidikan',
                        'icon'        => 'bi-building-fill-gear',
                        'keywords'    => ['infrastruktur', 'sekolah', 'madrasah', 'tpq', 'pesantren', 'renovasi'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan Material (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan.',
                    ],
                ],
            ],

            // ───────── Program Pendistribusian (role Pelaksana Pendistribusian) ─────────
            'kemanusiaan' => [
                'key'         => 'kemanusiaan',
                'label'       => 'Kemanusiaan',
                'full_label'  => 'Program Kemanusiaan',
                'icon'        => 'bi-heart-fill',
                'badge_class' => 'bg-danger-subtle text-danger border-danger-subtle',
                'color'       => '#164D3A',
                'programs'    => [
                    'bantuan_bencana' => [
                        'key'         => 'bantuan_bencana',
                        'bidang'      => 'kemanusiaan',
                        'number'      => '1',
                        'name'        => 'Bantuan Bencana',
                        'short_name'  => 'Bantuan Bencana',
                        'icon'        => 'bi-exclamation-triangle-fill',
                        'keywords'    => ['bencana', 'banjir', 'kebakaran', 'puting beliung', 'pohon tumbang', 'longsor', 'terdampak'],
                        'description' => 'Data penerima/terdampak bencana beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Bantuan Bencana.',
                    ],
                    'bantuan_paket_logistik' => [
                        'key'         => 'bantuan_paket_logistik',
                        'bidang'      => 'kemanusiaan',
                        'number'      => '2',
                        'name'        => 'Bantuan Paket Logistik',
                        'short_name'  => 'Bantuan Paket Logistik',
                        'icon'        => 'bi-box-seam-fill',
                        'keywords'    => ['logistik', 'paket', 'sembako'],
                        'description' => 'Data penerima paket beserta formulir Daftar Rincian Harga Bahan (isi paket), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Bantuan Paket Logistik.',
                    ],
                    'rlhb' => [
                        'key'         => 'rlhb',
                        'bidang'      => 'kemanusiaan',
                        'number'      => '3',
                        'name'        => 'RLHB (Rumah Layak Huni BAZNAS)',
                        'short_name'  => 'RLHB (Rumah Layak Huni)',
                        'icon'        => 'bi-house-heart-fill',
                        'keywords'    => ['rlhb', 'rumah layak huni', 'bedah rumah', 'renovasi rumah'],
                        'description' => 'Data penerima manfaat Rumah Layak Huni BAZNAS (RLHB) beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan.',
                    ],
                ],
            ],

            'dakwah' => [
                'key'         => 'dakwah',
                'label'       => 'Dakwah dan Advokasi',
                'full_label'  => 'Program Dakwah dan Advokasi',
                'icon'        => 'bi-megaphone-fill',
                'badge_class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                'color'       => '#7A5C12',
                'programs'    => [
                    'dakwah_advokasi' => [
                        'key'         => 'dakwah_advokasi',
                        'bidang'      => 'dakwah',
                        'number'      => '1',
                        'name'        => 'Program Dakwah dan Advokasi',
                        'short_name'  => 'Dakwah dan Advokasi',
                        'icon'        => 'bi-megaphone-fill',
                        'keywords'    => ['dakwah', 'advokasi', 'muallaf', 'da\'i'],
                        'description' => 'Data penerima manfaat beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program Dakwah dan Advokasi.',
                    ],
                ],
            ],

            'kesehatan_dist' => [
                'key'         => 'kesehatan_dist',
                'label'       => 'Kesehatan',
                'full_label'  => 'Program Kesehatan (Pendistribusian)',
                'icon'        => 'bi-heart-pulse-fill',
                'badge_class' => 'bg-danger-subtle text-danger border-danger-subtle',
                'color'       => '#9B1C1C',
                'programs'    => [
                    'kesehatan_distribusi' => [
                        'key'         => 'kesehatan_distribusi',
                        'bidang'      => 'kesehatan_dist',
                        'number'      => '1',
                        'name'        => 'Program Kesehatan',
                        'short_name'  => 'Program Kesehatan',
                        'icon'        => 'bi-heart-pulse-fill',
                        'keywords'    => ['kesehatan', 'berobat', 'medis', 'rumah sakit', 'obat'],
                        'description' => 'Data penerima manfaat beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program Kesehatan.',
                    ],
                ],
            ],
        ];
    }

    public const DISTRIBUSI_GROUPS = ['kemanusiaan', 'dakwah', 'kesehatan_dist'];

    /**
     * Katalog yang tampil sesuai role: Pelaksana Pendistribusian hanya melihat program distribusi,
     * Pelaksana Pendayagunaan hanya program dayaguna, role lain melihat semuanya.
     */
    public static function visibleCatalog($user = null): array
    {
        $catalog = self::catalog();
        $role = $user?->role?->name;
        if ($role === 'pelaksana_pendistribusian') {
            return array_intersect_key($catalog, array_flip(self::DISTRIBUSI_GROUPS));
        }
        if ($role === 'pelaksana_pendayagunaan') {
            return array_diff_key($catalog, array_flip(self::DISTRIBUSI_GROUPS));
        }
        return $catalog;
    }

    /**
     * Cari definisi program berdasarkan key.
     */
    public static function findProgram(string $programKey): ?array
    {
        foreach (self::catalog() as $bidang) {
            if (isset($bidang['programs'][$programKey])) {
                return $bidang['programs'][$programKey];
            }
        }
        return null;
    }

    /**
     * Scope database pada tabel arsip_data_master untuk sebuah program.
     */
    public static function scopeFor(string $programKey): string
    {
        return 'berkas_program_' . $programKey;
    }

    /**
     * Deteksi nama kolom yang merepresentasikan "Nama Lengkap Mustahik" dari struktur kolom tabel fleksibel Arsip Data Mustahik.
     */
    public static function detectNameColumn(array $kolom): ?string
    {
        if (empty($kolom)) {
            return null;
        }

        // Prioritas 1: Mengandung kata spesifik nama mustahik / nama lengkap / nama penerima
        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (preg_match('/(nama\s*lengkap|nama\s*mustahik|nama\s*penerima|nama\s*pemohon|penerima\s*manfaat|mustahik)/i', $lower)) {
                return (string) $col;
            }
        }

        // Prioritas 2: Mengandung kata "nama" tetapi bukan nama program/kegiatan/barang/bahan/bank/usaha
        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (str_contains($lower, 'nama') && !preg_match('/(program|kegiatan|barang|bahan|bank|usaha|lembaga\s*pengusul|tabel|instansi|opd)/i', $lower)) {
                return (string) $col;
            }
        }

        // Prioritas 3: Kolom teks pertama yang bukan No / ID / NIK / Tanggal / Alamat / Nominal / Telepon
        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (!preg_match('/^(no|no\.|nomor|id|nik|kode|tanggal|tgl|alamat|lokasi|kelurahan|kecamatan|rt|rw|hp|telepon|telp|wa|nominal|jumlah|total|anggaran|rp|status|ket|keterangan|asnaf)$/i', $lower)) {
                return (string) $col;
            }
        }

        return (string) ($kolom[0] ?? null);
    }

    /**
     * Cek apakah sebuah program adalah program distribusi.
     */
    public static function isDistribusiProgram(?string $programKey): bool
    {
        if (!$programKey) {
            return false;
        }
        $prog = self::findProgram($programKey);
        if (!$prog) {
            return false;
        }
        return in_array($prog['bidang'], self::DISTRIBUSI_GROUPS, true);
    }

    /**
     * Ambil daftar tabel sumber dari Arsip Data Mustahik sesuai modul (Pendistribusian vs Pendayagunaan).
     */
    public static function getMustahikSourceTables(?string $programKey = null)
    {
        $isDistribusi = self::isDistribusiProgram($programKey);
        $targetScope = $isDistribusi ? 'pendistribusian' : 'pendayagunaan';

        return ArsipDataMaster::where('scope', $targetScope)
            ->where(function ($q) {
                $q->whereNull('scope')
                  ->orWhere('scope', 'not like', 'berkas_program_%');
            })
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Ekstrak daftar Nama Lengkap Mustahik beserta metadata dari Arsip Data Mustahik:
     * - Program Pendistribusian HANYA mengambil mustahik dari Pendistribusian (ArsipDataMaster scope=pendistribusian & ArsipPendistribusian).
     *   Secara ketat memisahkan Bantuan Bencana vs Paket Logistik vs Dakwah vs Kesehatan.
     * - Program Pendayagunaan HANYA mengambil mustahik dari Pendayagunaan (ArsipDataMaster scope=pendayagunaan & ArsipPendayagunaan).
     */
    public static function extractMustahikWithMeta(?string $programKey = null, ?int $specificSourceTableId = null): array
    {
        $program = $programKey ? self::findProgram($programKey) : null;
        $keywords = $program['keywords'] ?? [];
        $isDistribusi = self::isDistribusiProgram($programKey);

        $matchedItems = [];
        $fallbackItems = [];

        // 1. Jika user memilih satu tabel sumber spesifik dari Arsip Data Mustahik
        if ($specificSourceTableId) {
            $srcTable = ArsipDataMaster::find($specificSourceTableId);
            if ($srcTable) {
                $nameCol = self::detectNameColumn($srcTable->kolom ?? []);
                if ($nameCol) {
                    foreach ($srcTable->baris()->orderBy('urutan')->get() as $b) {
                        $rawName = trim((string) ($b->data[$nameCol] ?? ''));
                        if (self::isValidMustahikName($rawName)) {
                            $matchedItems[] = [
                                'name' => $rawName,
                                'meta' => ['sumber_tabel' => $srcTable->nama_tabel],
                            ];
                        }
                    }
                }
            }
            return self::uniqueMustahikItems($matchedItems);
        }

        if ($isDistribusi) {
            // =========================================================================
            // KHUSUS PENDISTRIBUSIAN: HANYA DIAMBIL DARI DATA MUSTAHIK DISTRIBUSI
            // =========================================================================

            // A. Tabel Fleksibel Arsip Data Mustahik Distribusi (scope = 'pendistribusian')
            $sourceTables = ArsipDataMaster::where('scope', 'pendistribusian')
                ->where(function ($q) {
                    $q->whereNull('scope')->orWhere('scope', 'not like', 'berkas_program_%');
                })
                ->orderByDesc('id')
                ->get();

            foreach ($sourceTables as $srcTable) {
                $kolom = $srcTable->kolom ?? [];
                $nameCol = self::detectNameColumn($kolom);
                if (!$nameCol) {
                    continue;
                }

                $tableNameLower = mb_strtolower($srcTable->nama_tabel);
                $tableMatchesProgram = false;
                foreach ($keywords as $kw) {
                    if (str_contains($tableNameLower, mb_strtolower($kw))) {
                        $tableMatchesProgram = true;
                        break;
                    }
                }

                foreach ($srcTable->baris()->orderBy('urutan')->get() as $b) {
                    $rawName = trim((string) ($b->data[$nameCol] ?? ''));
                    if (!self::isValidMustahikName($rawName)) {
                        continue;
                    }

                    $item = [
                        'name' => $rawName,
                        'meta' => ['sumber_tabel' => $srcTable->nama_tabel],
                    ];

                    $fallbackItems[] = $item;

                    if ($tableMatchesProgram) {
                        $matchedItems[] = $item;
                    } else {
                        $rowJsonLower = mb_strtolower(json_encode($b->data));
                        foreach ($keywords as $kw) {
                            if (str_contains($rowJsonLower, mb_strtolower($kw))) {
                                $matchedItems[] = $item;
                                break;
                            }
                        }
                    }
                }
            }

            // B. Form Input Pendistribusian (ArsipPendistribusian)
            foreach (ArsipPendistribusian::orderBy('id', 'asc')->get() as $pds) {
                $rawName = trim((string) $pds->nama_penerima_kelompok);
                if (!self::isValidMustahikName($rawName)) {
                    continue;
                }

                $meta = [
                    'sub_kategori'     => $pds->sub_kategori,
                    'nama_bencana'     => $pds->nama_bencana,
                    'program_manual'   => $pds->program_manual,
                    'asal_proposal'    => $pds->asal_proposal,
                    'tanggal_kegiatan' => $pds->tanggal_kegiatan?->format('d/m/Y'),
                    'nomor_arsip'      => $pds->nomor_arsip,
                ];

                $item = [
                    'name' => $rawName,
                    'meta' => $meta,
                ];

                $fallbackItems[] = $item;

                // Cek kesesuaian dengan program distribusi secara KETAT
                $match = false;
                $isRlhbRecord = $pds->sub_kategori === 'rlhb'
                    || str_contains(mb_strtolower((string) $pds->nama_kegiatan), 'rlhb')
                    || str_contains(mb_strtolower((string) $pds->nama_bencana), 'rlhb')
                    || str_contains(mb_strtolower((string) $pds->nama_kegiatan), 'rumah layak huni');

                if ($programKey === 'rlhb') {
                    if ($isRlhbRecord) {
                        $match = true;
                    }
                } elseif ($programKey === 'bantuan_bencana') {
                    if (!$isRlhbRecord && ($pds->sub_kategori === 'kemanusiaan_bencana' || !empty($pds->nama_bencana))) {
                        $match = true;
                    }
                } elseif ($programKey === 'bantuan_paket_logistik') {
                    if ($pds->sub_kategori === 'paket_logistik' || !empty($pds->program_manual)) {
                        $match = true;
                    }
                } elseif ($programKey === 'dakwah_advokasi') {
                    if ($pds->sub_kategori === 'dakwah_advokasi' || $pds->program_rkat === 'dakwah_advokasi') {
                        $match = true;
                    }
                } elseif ($programKey === 'kesehatan_distribusi') {
                    if ($pds->sub_kategori === 'kesehatan_darurat' || $pds->program_rkat === 'kesehatan') {
                        $match = true;
                    }
                } else {
                    $searchContext = mb_strtolower($pds->nama_kegiatan . ' ' . $pds->sub_kategori . ' ' . ($pds->nama_bencana ?? '') . ' ' . ($pds->program_manual ?? '') . ' ' . ($pds->keterangan ?? ''));
                    foreach ($keywords as $kw) {
                        if (str_contains($searchContext, mb_strtolower($kw))) {
                            $match = true;
                            break;
                        }
                    }
                }

                if ($match) {
                    $matchedItems[] = $item;
                }
            }

            // Untuk sub-program spesifik distribusi, HANYA kembalikan data yang cocok (jangan campur bencana vs logistik vs rlhb)
            if (in_array($programKey, ['bantuan_bencana', 'bantuan_paket_logistik', 'rlhb', 'dakwah_advokasi', 'kesehatan_distribusi'], true)) {
                return self::uniqueMustahikItems($matchedItems);
            }

            if (!empty($matchedItems)) {
                return self::uniqueMustahikItems($matchedItems);
            }
            if (!empty($fallbackItems)) {
                return self::uniqueMustahikItems($fallbackItems);
            }

            return [];
        } else {
            // =========================================================================
            // KHUSUS PENDAYAGUNAAN: HANYA DIAMBIL DARI DATA MUSTAHIK DAYAGUNA
            // =========================================================================

            // A. Tabel Fleksibel Arsip Data Mustahik Dayaguna (scope = 'pendayagunaan')
            $sourceTables = ArsipDataMaster::where('scope', 'pendayagunaan')
                ->where(function ($q) {
                    $q->whereNull('scope')->orWhere('scope', 'not like', 'berkas_program_%');
                })
                ->orderByDesc('id')
                ->get();

            foreach ($sourceTables as $srcTable) {
                $kolom = $srcTable->kolom ?? [];
                $nameCol = self::detectNameColumn($kolom);
                if (!$nameCol) {
                    continue;
                }

                $tableNameLower = mb_strtolower($srcTable->nama_tabel);
                $tableMatchesProgram = false;
                foreach ($keywords as $kw) {
                    if (str_contains($tableNameLower, mb_strtolower($kw))) {
                        $tableMatchesProgram = true;
                        break;
                    }
                }

                foreach ($srcTable->baris()->orderBy('urutan')->get() as $b) {
                    $rawName = trim((string) ($b->data[$nameCol] ?? ''));
                    if (!self::isValidMustahikName($rawName)) {
                        continue;
                    }

                    $item = [
                        'name' => $rawName,
                        'meta' => ['sumber_tabel' => $srcTable->nama_tabel],
                    ];

                    $fallbackItems[] = $item;

                    if ($tableMatchesProgram) {
                        $matchedItems[] = $item;
                    } else {
                        $rowJsonLower = mb_strtolower(json_encode($b->data));
                        foreach ($keywords as $kw) {
                            if (str_contains($rowJsonLower, mb_strtolower($kw))) {
                                $matchedItems[] = $item;
                                break;
                            }
                        }
                    }
                }
            }

            // B. Form Input Pendayagunaan (ArsipPendayagunaan)
            foreach (ArsipPendayagunaan::orderBy('id', 'asc')->get() as $pdy) {
                $rawName = trim((string) $pdy->nama_mustahik_lembaga);
                if (!self::isValidMustahikName($rawName)) {
                    continue;
                }

                $item = [
                    'name' => $rawName,
                    'meta' => [
                        'nama_program'  => $pdy->nama_program,
                        'jenis_bantuan' => $pdy->jenis_bantuan,
                        'sub_kategori'  => $pdy->sub_kategori,
                    ],
                ];

                $fallbackItems[] = $item;

                $progTextLower = mb_strtolower($pdy->nama_program . ' ' . $pdy->jenis_bantuan . ' ' . $pdy->sub_kategori . ' ' . ($pdy->keterangan ?? ''));
                foreach ($keywords as $kw) {
                    if (str_contains($progTextLower, mb_strtolower($kw))) {
                        $matchedItems[] = $item;
                        break;
                    }
                }
            }

            if (!empty($matchedItems)) {
                return self::uniqueMustahikItems($matchedItems);
            }
            if (!empty($fallbackItems)) {
                return self::uniqueMustahikItems($fallbackItems);
            }

            return [];
        }
    }

    /**
     * Helper untuk menghapus duplikasi nama mustahik secara case-insensitive.
     */
    private static function uniqueMustahikItems(array $items): array
    {
        $seen = [];
        $result = [];
        foreach ($items as $it) {
            $key = mb_strtolower(trim($it['name']));
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $result[] = $it;
            }
        }
        return $result;
    }

    /**
     * Ekstrak daftar Nama Lengkap Mustahik dari Arsip Data Mustahik (wrapper kembalian array nama murni).
     */
    public static function extractMustahikNames(?string $programKey = null, ?int $specificSourceTableId = null): array
    {
        $items = self::extractMustahikWithMeta($programKey, $specificSourceTableId);
        return array_values(array_unique(array_column($items, 'name')));
    }

    /**
     * Validasi apakah string adalah nama mustahik yang valid (bukan angka murni, bukan pengulangan judul kolom).
     */
    private static function isValidMustahikName(string $name): bool
    {
        if ($name === '' || $name === '-' || strlen($name) < 2) {
            return false;
        }
        if (is_numeric(str_replace(['.', ',', '-', ' '], '', $name))) {
            return false;
        }
        $lower = mb_strtolower($name);
        if (in_array($lower, ['nama', 'nama lengkap', 'nama mustahik', 'nama penerima', 'penerima manfaat', 'mustahik', 'jumlah', 'total', 'sub total', 'grand total', 'no', 'nik', 'alamat'], true)) {
            return false;
        }
        return true;
    }

    /**
     * Format baris data Mustahik beserta rincian harga bahan dan dana yang dianggarkan.
     */
    public static function buildRowData(
        string $namaMustahik,
        float $danaDianggarkan = 0,
        array $itemsBahan = [],
        string $catatanAnggaran = '',
        array $extraMeta = []
    ): array {
        $totalHarga = 0;
        $cleanItems = [];
        $summaryParts = [];

        foreach ($itemsBahan as $idx => $item) {
            $namaBahan = trim((string) ($item['nama_bahan'] ?? ''));
            $harga     = (float) preg_replace('/[^0-9]/', '', (string) ($item['harga'] ?? 0));

            if ($namaBahan !== '' || $harga > 0) {
                $labelBahan = $namaBahan !== '' ? $namaBahan : ('Bahan ' . (count($cleanItems) + 1));
                $cleanItems[] = [
                    'nama_bahan' => $labelBahan,
                    'harga'      => $harga,
                ];
                $totalHarga += $harga;
                $no = count($cleanItems);
                $summaryParts[] = "Bahan {$no}: {$labelBahan} (Rp " . number_format($harga, 0, ',', '.') . ")";
            }
        }

        $hasRincian = !empty($cleanItems) || $danaDianggarkan > 0;

        return [
            'Nama Lengkap Mustahik'              => $namaMustahik,
            'Rincian Dana yang Dianggarkan (Rp)' => $danaDianggarkan > 0 ? ('Rp ' . number_format($danaDianggarkan, 0, ',', '.')) : '-',
            'Daftar Rincian Bahan & Harga'       => !empty($summaryParts) ? implode(' | ', $summaryParts) : 'Belum ada rincian harga bahan',
            'Total Harga Bahan Otomatis (Rp)'    => $totalHarga > 0 ? ('Rp ' . number_format($totalHarga, 0, ',', '.')) : 'Rp 0',
            'Status Rincian'                     => !empty($cleanItems) ? 'Sudah Diisi (' . count($cleanItems) . ' Bahan)' : 'Belum Diisi',
            '_dana_dianggarkan'                  => $danaDianggarkan,
            '_total_harga'                       => $totalHarga,
            '_catatan_anggaran'                  => $catatanAnggaran,
            '_items_bahan'                       => $cleanItems,
            '_has_rincian'                       => $hasRincian,
            '_extra_meta'                        => $extraMeta,
        ];
    }

    /**
     * Pastikan tabel program tersedia dan tersinkronisasi dengan daftar Nama Lengkap Mustahik dari Arsip Data Mustahik.
     */
    private function ensureAndSyncMustahikTables(array $program): void
    {
        $scope = self::scopeFor($program['key']);
        $programUpper = mb_strtoupper($program['short_name']);
        $userId = auth()->id();

        $existingTables = ArsipDataMaster::where('scope', $scope)->orderBy('id', 'asc')->get();

        // Bersihkan/upgrade tabel lama yang belum menggunakan kolom 'Nama Lengkap Mustahik' (misal tabel dummy versi sebelumnya)
        foreach ($existingTables as $oldTbl) {
            $cols = $oldTbl->kolom ?? [];
            if (in_array('Kode Item', $cols, true) || in_array('Kode Syarat', $cols, true)) {
                $oldTbl->baris()->delete();
                $oldTbl->delete();
            }
        }

        $existingTables = ArsipDataMaster::where('scope', $scope)->orderBy('id', 'asc')->get();

        if ($existingTables->isEmpty()) {
            // Buat Tabel Utama: Daftar Mustahik & Rincian Harga Bahan Program
            $mainTable = ArsipDataMaster::create([
                'nama_tabel'         => 'DAFTAR MUSTAHIK & RINCIAN HARGA BAHAN - ' . $programUpper,
                'deskripsi'          => 'Daftar nama lengkap mustahik (diambil dari Arsip Data Mustahik) beserta Daftar Rincian Harga Bahan, Total Otomatis, dan Rincian Dana yang Dianggarkan pada ' . $program['name'],
                'kolom'              => self::STANDARD_COLUMNS,
                'bidang'             => '2',
                'scope'              => $scope,
                'is_mustahik_source' => false,
                'jumlah_baris'       => 0,
                'created_by'         => $userId,
            ]);

            // Buat Tabel Kedua: Formulir Persyaratan Penerima Manfaat (Berbasis Nama Mustahik)
            $syaratTable = ArsipDataMaster::create([
                'nama_tabel'         => 'FORMULIR PERSYARATAN PENERIMA MANFAAT - ' . $programUpper,
                'deskripsi'          => 'Daftar nama lengkap mustahik beserta rincian bahan dan kelengkapan formulir persyaratan penerima manfaat ' . $program['name'],
                'kolom'              => self::STANDARD_COLUMNS,
                'bidang'             => '2',
                'scope'              => $scope,
                'is_mustahik_source' => false,
                'jumlah_baris'       => 0,
                'created_by'         => $userId,
            ]);

            $existingTables = collect([$mainTable, $syaratTable]);
        }

        // Ambil daftar Nama Lengkap Mustahik beserta metadata dari Arsip Data Mustahik
        $mustahikData = self::extractMustahikWithMeta($program['key']);
        $mustahikNames = array_values(array_unique(array_column($mustahikData, 'name')));
        $mustahikMetaMap = [];
        foreach ($mustahikData as $mItem) {
            $mustahikMetaMap[mb_strtolower(trim($mItem['name']))] = $mItem['meta'] ?? [];
        }

        foreach ($existingTables as $tbl) {
            // Jika tabel menggunakan struktur kolom standar Mustahik, sinkronkan nama-nama dari Arsip Data Mustahik yang belum masuk
            $cols = $tbl->kolom ?? [];
            if (in_array('Nama Lengkap Mustahik', $cols, true)) {
                $existingRows = $tbl->baris()->get();

                // Bersihkan baris salah modul jika tabel belum pernah diisi rincian harga bahan oleh pengguna
                $hasAnyCustomDetail = $existingRows->contains(function ($b) {
                    return !empty($b->data['_items_bahan']) || ((float) ($b->data['_dana_dianggarkan'] ?? 0)) > 0;
                });

                if (!$hasAnyCustomDetail && $existingRows->isNotEmpty() && !empty($mustahikNames)) {
                    $allowedNamesLower = array_map(fn($n) => mb_strtolower(trim($n)), $mustahikNames);
                    $hasWrongModuleRows = false;
                    foreach ($existingRows as $r) {
                        $rName = mb_strtolower(trim((string) ($r->data['Nama Lengkap Mustahik'] ?? '')));
                        if (!in_array($rName, $allowedNamesLower, true)) {
                            $hasWrongModuleRows = true;
                            break;
                        }
                    }

                    if ($hasWrongModuleRows) {
                        $tbl->baris()->delete();
                        $existingRows = collect();
                    }
                }

                $existingNamesLower = $existingRows->map(function ($b) {
                    return mb_strtolower(trim((string) ($b->data['Nama Lengkap Mustahik'] ?? '')));
                })->filter()->all();

                $nextUrutan = ((int) $tbl->baris()->max('urutan')) + 1;
                $added = 0;

                foreach ($mustahikNames as $mName) {
                    $mLower = mb_strtolower(trim($mName));
                    $mMeta = $mustahikMetaMap[$mLower] ?? [];
                    if (!in_array($mLower, $existingNamesLower, true)) {
                        ArsipDataMasterBaris::create([
                            'arsip_id' => $tbl->id,
                            'data'     => self::buildRowData($mName, 0, [], '', $mMeta),
                            'urutan'   => $nextUrutan++,
                        ]);
                        $existingNamesLower[] = $mLower;
                        $added++;
                    } else {
                        // Jika baris sudah ada tapi belum memiliki _extra_meta atau _extra_meta kosong, perbarui _extra_meta
                        $existingBaris = $existingRows->first(fn($b) => mb_strtolower(trim((string)($b->data['Nama Lengkap Mustahik'] ?? ''))) === $mLower);
                        if ($existingBaris && empty($existingBaris->data['_extra_meta']) && !empty($mMeta)) {
                            $bData = $existingBaris->data;
                            $bData['_extra_meta'] = $mMeta;
                            $existingBaris->update(['data' => $bData]);
                        }
                    }
                }

                if ($added > 0 || $existingRows->isEmpty()) {
                    $tbl->update(['jumlah_baris' => $tbl->baris()->count()]);
                }
            }
        }
    }

    /**
     * Halaman utama File Pendukung Program Dayaguna.
     */
    public function index(Request $request)
    {
        $catalog = self::visibleCatalog($request->user());

        $activeBidangKey = $request->get('bidang');
        if (!$activeBidangKey || !isset($catalog[$activeBidangKey])) {
            $activeBidangKey = array_key_first($catalog);
        }

        $activeProgramKey = $request->get('program');
        $requestedProgram = $activeProgramKey ? self::findProgram($activeProgramKey) : null;
        if (!$requestedProgram || !isset($catalog[$requestedProgram['bidang']])) {
            $firstProgram = reset($catalog[$activeBidangKey]['programs']);
            $activeProgramKey = $firstProgram['key'];
        } else {
            $activeBidangKey = $requestedProgram['bidang'];
        }

        $activeBidang  = $catalog[$activeBidangKey];
        $activeProgram = $activeBidang['programs'][$activeProgramKey];

        // Pastikan tabel tersedia & tersinkronisasi otomatis dengan Nama Lengkap Mustahik dari Arsip Data Mustahik
        $this->ensureAndSyncMustahikTables($activeProgram);

        $scope = self::scopeFor($activeProgramKey);
        $programTables = ArsipDataMaster::where('scope', $scope)
            ->orderBy('id', 'asc')
            ->get();

        $activeTableId = $request->get('table_id');
        $activeTable   = null;
        if ($activeTableId && is_numeric($activeTableId)) {
            $activeTable = $programTables->firstWhere('id', (int) $activeTableId);
        }
        if (!$activeTable) {
            $activeTable = $programTables->first();
        }
        $activeTableId = $activeTable?->id;

        $columns = $activeTable?->kolom ?? self::STANDARD_COLUMNS;
        $search  = trim((string) $request->get('search', ''));

        $columnFilterOptions = [];
        $activeColumnFilters = [];
        $summaryStats = [
            'total_mustahik'        => 0,
            'sudah_diisi'           => 0,
            'total_dana_anggaran'   => 0,
            'total_harga_bahan_all' => 0,
        ];

        if ($activeTable) {
            $allBaris = $activeTable->baris()->orderBy('urutan')->get();
            foreach ($allBaris as $b) {
                $summaryStats['total_mustahik']++;
                $items = $b->data['_items_bahan'] ?? [];
                $dana  = (float) ($b->data['_dana_dianggarkan'] ?? 0);
                $tot   = (float) ($b->data['_total_harga'] ?? 0);
                if (!empty($items)) {
                    $summaryStats['sudah_diisi']++;
                }
                $summaryStats['total_dana_anggaran']   += $dana;
                $summaryStats['total_harga_bahan_all'] += $tot;
            }

            $query = $activeTable->baris()->orderBy('urutan');

            if ($search !== '') {
                $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
            }

            foreach ($columns as $idx => $colName) {
                $uniqueVals = $allBaris->map(fn($b) => trim((string) ($b->data[$colName] ?? '')))
                    ->filter(fn($v) => $v !== '' && $v !== '-')
                    ->unique()
                    ->sort()
                    ->values();

                if ($uniqueVals->count() >= 1 && $uniqueVals->count() <= 50) {
                    $columnFilterOptions[$colName] = $uniqueVals->all();
                }

                $paramKey  = 'f_col_' . $idx;
                $filterVal = trim((string) $request->get($paramKey, ''));
                if ($filterVal !== '') {
                    $activeColumnFilters[$paramKey] = $filterVal;
                    $query->whereRaw(
                        "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                        ['$."' . $colName . '"', '%' . mb_strtolower($filterVal) . '%']
                    );
                }
            }

            $rows = $query->paginate(20)->withQueryString();

            $tableWordFiles = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->where('parent_id', $activeTable->id)
                ->orderByDesc('id')
                ->get();

            $rowIds = $rows->getCollection()->pluck('id')->all();
            $rowWordFilesMap = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')
                ->whereIn('parent_id', $rowIds)
                ->orderByDesc('id')
                ->get()
                ->groupBy('parent_id');
        } else {
            $rows = collect();
            $tableWordFiles = collect();
            $rowWordFilesMap = collect();
        }

        // Ambil daftar tabel sumber Arsip Data Mustahik sesuai modul aktif (Distribusi / Dayaguna)
        $mustahikSourceTables = self::getMustahikSourceTables($activeProgramKey);

        $programStats = [];
        foreach ($catalog as $bKey => $bData) {
            foreach ($bData['programs'] as $pKey => $pData) {
                $pScope = self::scopeFor($pKey);
                $tIds   = ArsipDataMaster::where('scope', $pScope)->pluck('id');
                $wCount = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                    ->whereIn('parent_id', $tIds)
                    ->count();
                $programStats[$pKey] = [
                    'tables_count' => max(2, $tIds->count()),
                    'words_count'  => $wCount,
                ];
            }
        }

        return view('bidang2.berkas-program.index', compact(
            'catalog',
            'activeBidangKey',
            'activeBidang',
            'activeProgramKey',
            'activeProgram',
            'programTables',
            'activeTable',
            'activeTableId',
            'columns',
            'rows',
            'search',
            'columnFilterOptions',
            'activeColumnFilters',
            'tableWordFiles',
            'rowWordFilesMap',
            'programStats',
            'summaryStats',
            'mustahikSourceTables'
        ));
    }

    /**
     * Sinkronkan / tarik Nama Lengkap Mustahik dari Tabel Arsip Data Mustahik ke Tabel Program aktif.
     */
    public function syncFromMustahik(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'         => 'required|string',
            'table_id'        => 'required|integer',
            'source_table_id' => 'nullable|integer',
            'replace_existing'=> 'nullable|boolean',
        ]);

        $programKey = $request->input('program');
        $program    = self::findProgram($programKey);
        abort_unless($program !== null, 404);

        $table = ArsipDataMaster::where('id', $request->input('table_id'))
            ->where('scope', self::scopeFor($programKey))
            ->firstOrFail();

        $sourceTableId = $request->filled('source_table_id') ? (int) $request->input('source_table_id') : null;
        $names = self::extractMustahikNames($programKey, $sourceTableId);

        if (empty($names)) {
            return back()->with('error', 'Belum ditemukan data Nama Lengkap Mustahik pada tabel sumber Arsip Data Mustahik yang dipilih.');
        }

        // Pastikan kolom standar tersedia
        $cols = $table->kolom ?? [];
        if (!in_array('Nama Lengkap Mustahik', $cols, true)) {
            $table->kolom = self::STANDARD_COLUMNS;
            $table->save();
        }

        if ($request->boolean('replace_existing')) {
            $table->baris()->delete();
        }

        $existingNamesLower = $table->baris()->get()->map(function ($b) {
            return mb_strtolower(trim((string) ($b->data['Nama Lengkap Mustahik'] ?? '')));
        })->filter()->all();

        $nextUrutan = ((int) $table->baris()->max('urutan')) + 1;
        $added = 0;

        foreach ($names as $mName) {
            if (!in_array(mb_strtolower(trim($mName)), $existingNamesLower, true)) {
                ArsipDataMasterBaris::create([
                    'arsip_id' => $table->id,
                    'data'     => self::buildRowData($mName, 0, [], ''),
                    'urutan'   => $nextUrutan++,
                ]);
                $existingNamesLower[] = mb_strtolower(trim($mName));
                $added++;
            }
        }

        $table->update(['jumlah_baris' => $table->baris()->count()]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $table->id,
        ])->with('success', "Berhasil menarik & menyinkronkan {$added} Nama Lengkap Mustahik dari Arsip Data Mustahik ke tabel [{$table->nama_tabel}].");
    }

    /**
     * Halaman Form "DAFTAR RINCIAN HARGA BAHAN" untuk 1 Baris Nama Mustahik.
     * Terdiri dari:
     * - Nama Lengkap Mustahik
     * - Rincian Dana yang Dianggarkan (Rp)
     * - Kolom Bahan 1, Bahan 2, dan seterusnya (bisa ditambah) + Harga di samping kanan tiap bahan
     * - Total Otomatis
     * - Opsi Simpan, Export Excel, dan Export Word Lengkap Sekalian dengan Nama-Nama Lain.
     */
    public function showRincianBahan(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = self::findProgram($programKey);
        $catalog    = self::catalog();
        $bidang     = $program ? $catalog[$program['bidang']] : $catalog['ekonomi'];

        $namaMustahik = $baris->data['Nama Lengkap Mustahik'] ?? $this->extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        // Jika belum ada bahan sama sekali, siapkan 3 baris kosong awal (Bahan 1, Bahan 2, Bahan 3)
        if (empty($itemsBahan)) {
            $itemsBahan = [
                ['nama_bahan' => '', 'harga' => ''],
                ['nama_bahan' => '', 'harga' => ''],
            ];
        }

        // Ambil daftar mustahik lain di tabel ini untuk navigasi cepat antar nama mustahik
        $siblingRows = $table->baris()->orderBy('urutan')->get();

        return view('bidang2.berkas-program.rincian-bahan', compact(
            'table',
            'baris',
            'program',
            'bidang',
            'namaMustahik',
            'danaDianggarkan',
            'catatanAnggaran',
            'itemsBahan',
            'siblingRows'
        ));
    }

    /**
     * Simpan Form "DAFTAR RINCIAN HARGA BAHAN" dan jalankan aksi sesuai tombol:
     * - save: Simpan ke database & kembali ke tabel
     * - export_excel: Simpan & langsung unduh Excel (.xlsx) rincian harga bahan mustahik ini
     * - export_word_all: Simpan & langsung unduh Word (.docx) lengkap sekalian dengan nama-nama mustahik yang lain
     * - export_word_single: Simpan & langsung unduh Word (.docx) mustahik ini
     */
    public function saveRincianBahan(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $request->validate([
            'nama_mustahik'    => 'required|string|max:255',
            'dana_dianggarkan' => 'nullable|string',
            'catatan_anggaran' => 'nullable|string|max:500',
            'bahan_nama'       => 'nullable|array',
            'bahan_harga'      => 'nullable|array',
            'submit_action'    => 'nullable|string',
        ]);

        $namaMustahik    = trim((string) $request->input('nama_mustahik'));
        $rawDana         = (string) $request->input('dana_dianggarkan', '0');
        $danaDianggarkan = (float) preg_replace('/[^0-9]/', '', $rawDana);
        $catatanAnggaran = trim((string) $request->input('catatan_anggaran', ''));

        $bahanNamaList  = $request->input('bahan_nama', []);
        $bahanHargaList = $request->input('bahan_harga', []);

        $itemsBahan = [];
        foreach ($bahanNamaList as $idx => $bNama) {
            $bNamaClean  = trim((string) $bNama);
            $bHargaRaw   = (string) ($bahanHargaList[$idx] ?? '0');
            $bHargaClean = (float) preg_replace('/[^0-9]/', '', $bHargaRaw);

            if ($bNamaClean !== '' || $bHargaClean > 0) {
                $itemsBahan[] = [
                    'nama_bahan' => $bNamaClean !== '' ? $bNamaClean : ('Bahan ' . (count($itemsBahan) + 1)),
                    'harga'      => $bHargaClean,
                ];
            }
        }

        // Pastikan kolom standar ada pada tabel
        $currentCols = $table->kolom ?? [];
        foreach (self::STANDARD_COLUMNS as $stdCol) {
            if (!in_array($stdCol, $currentCols, true)) {
                $currentCols[] = $stdCol;
            }
        }
        if ($currentCols !== ($table->kolom ?? [])) {
            $table->kolom = $currentCols;
            $table->save();
        }

        // Gabungkan dengan data eksisting bila ada kolom tambahan
        $newRowData = array_merge(
            is_array($baris->data) ? $baris->data : [],
            self::buildRowData($namaMustahik, $danaDianggarkan, $itemsBahan, $catatanAnggaran)
        );

        $baris->update(['data' => $newRowData]);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = self::findProgram($programKey);

        ActivityLog::record('update', 'bidang_2', (string) $baris->id,
            "Simpan Daftar Rincian Harga Bahan Mustahik [{$namaMustahik}] pada program [" . ($program['name'] ?? '-') . "]");

        $submitAction = $request->input('submit_action', 'save');

        if ($submitAction === 'export_excel') {
            return $this->exportRowExcel($table, $baris->fresh());
        }

        if ($submitAction === 'export_word_all') {
            $req = new Request(['format' => 'word']);
            return $this->exportTable($req, $table->fresh());
        }

        if ($submitAction === 'export_word_single') {
            return $this->exportRowWord($table, $baris->fresh());
        }

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'] ?? 'ekonomi',
            'program'  => $programKey ?: 'z_mart',
            'table_id' => $table->id,
        ])->with('success', "Daftar Rincian Harga Bahan untuk Mustahik [{$namaMustahik}] berhasil disimpan! (Total Harga Bahan: " . $newRowData['Total Harga Bahan Otomatis (Rp)'] . " | Dana Dianggarkan: " . $newRowData['Rincian Dana yang Dianggarkan (Rp)'] . ").");
    }

    /**
     * Export Excel (.xlsx) untuk 1 Mustahik dari Form Daftar Rincian Harga Bahan.
     */
    public function exportRowExcel(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $programKey      = str_replace('berkas_program_', '', (string) $table->scope);
        $program         = self::findProgram($programKey);
        $namaMustahik    = $baris->data['Nama Lengkap Mustahik'] ?? $this->extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $totalHarga      = (float) ($baris->data['_total_harga'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '-');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        $headers = [
            'No',
            'Nama Lengkap Mustahik',
            'Program Pendayagunaan',
            'Kolom Bahan',
            'Nama / Rincian Bahan',
            'Harga Bahan (Rp)',
            'Rincian Dana yang Dianggarkan (Rp)',
            'Keterangan Anggaran',
        ];

        $dataRows = [];
        if (empty($itemsBahan)) {
            $dataRows[] = [
                1,
                $namaMustahik,
                $program['name'] ?? '-',
                'Bahan 1',
                '(Belum ada rincian bahan)',
                0,
                $danaDianggarkan,
                $catatanAnggaran ?: '-',
            ];
        } else {
            foreach ($itemsBahan as $idx => $item) {
                $no = $idx + 1;
                $dataRows[] = [
                    $no,
                    $idx === 0 ? $namaMustahik : '',
                    $idx === 0 ? ($program['name'] ?? '-') : '',
                    'Bahan ' . $no,
                    $item['nama_bahan'] ?? '-',
                    (float) ($item['harga'] ?? 0),
                    $idx === 0 ? $danaDianggarkan : '',
                    $idx === 0 ? ($catatanAnggaran ?: '-') : '',
                ];
            }
        }

        // Tambahkan baris Total Otomatis & Rincian Dana yang Dianggarkan di bawah
        $dataRows[] = [
            '',
            $namaMustahik,
            '',
            'TOTAL OTOMATIS',
            'TOTAL HARGA BAHAN KESELURUHAN',
            $totalHarga,
            $danaDianggarkan,
            'Selisih / Sisa Anggaran: Rp ' . number_format($danaDianggarkan - $totalHarga, 0, ',', '.'),
        ];

        $tempPath = tempnam(sys_get_temp_dir(), 'rincian_bahan_') . '.xlsx';
        Xlsx::write($headers, $dataRows, $tempPath);

        $safeMustahik = preg_replace('/[^a-zA-Z0-9_-]/', '_', $namaMustahik);
        $filename     = 'Rincian_Harga_Bahan_' . $safeMustahik . '_' . date('Ymd_His') . '.xlsx';

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Ekspor data dari tabel aktif:
     * - Jika format=word: Ekspor Word (.docx) LENGKAP SEKALIAN DENGAN NAMA-NAMA MUSTAHIK YANG LAIN (Rekapitulasi Semua Mustahik + Tabel Rincian Bahan 1..N, Harga, Total Otomatis, dan Rincian Dana yang Dianggarkan untuk SETIAP Mustahik!).
     * - Jika format=excel: Ekspor Excel (.xlsx) LENGKAP seluruh Mustahik beserta rincian bahan, harga, total otomatis, dan dana yang dianggarkan.
     */
    public function exportTable(Request $request, ArsipDataMaster $table)
    {
        $format     = strtolower($request->get('format', 'excel'));
        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = self::findProgram($programKey);

        $columns = $table->kolom ?? self::STANDARD_COLUMNS;
        $search  = trim((string) $request->get('search', ''));

        $query = $table->baris()->orderBy('urutan');

        if ($search !== '') {
            $query->whereRaw("LOWER(CAST(data AS CHAR)) LIKE ?", ['%' . mb_strtolower($search) . '%']);
        }

        foreach ($columns as $idx => $colName) {
            $paramKey  = 'f_col_' . $idx;
            $filterVal = trim((string) $request->get($paramKey, ''));
            if ($filterVal !== '') {
                $query->whereRaw(
                    "LOWER(CAST(JSON_UNQUOTE(JSON_EXTRACT(data, ?)) AS CHAR)) LIKE ?",
                    ['$."' . $colName . '"', '%' . mb_strtolower($filterVal) . '%']
                );
            }
        }

        $barisList = $query->get();
        $cleanTableName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $table->nama_tabel);

        // Hitung maksimum jumlah bahan di antara seluruh mustahik & total keseluruhan
        $maxBahanCount = 0;
        $grandTotalAnggaran = 0;
        $grandTotalHargaBahan = 0;

        foreach ($barisList as $b) {
            $items = $b->data['_items_bahan'] ?? [];
            if (count($items) > $maxBahanCount) {
                $maxBahanCount = count($items);
            }
            $grandTotalAnggaran   += (float) ($b->data['_dana_dianggarkan'] ?? 0);
            $grandTotalHargaBahan += (float) ($b->data['_total_harga'] ?? 0);
        }

        if ($format === 'word' || $format === 'docx') {
            // 1. Siapkan Tabel Rekapitulasi Seluruh Nama Mustahik
            $rekapHeaders = [
                'Nama Lengkap Mustahik',
                'Rincian Dana yang Dianggarkan (Rp)',
                'Daftar Rincian Bahan & Harga',
                'Total Harga Bahan Otomatis (Rp)',
                'Sisa / Selisih Anggaran (Rp)',
            ];

            $rekapRows = [];
            $multipleGrids = [];

            foreach ($barisList as $idx => $b) {
                $noUrut          = $idx + 1;
                $namaMustahik    = $b->data['Nama Lengkap Mustahik'] ?? $this->extractNameFromArbitraryRow($table, $b);
                $danaDianggarkan = (float) ($b->data['_dana_dianggarkan'] ?? 0);
                $totalHarga      = (float) ($b->data['_total_harga'] ?? 0);
                $selisih         = $danaDianggarkan - $totalHarga;
                $catatanAnggaran = (string) ($b->data['_catatan_anggaran'] ?? '');
                $itemsBahan      = $b->data['_items_bahan'] ?? [];

                $rincianTextParts = [];
                foreach ($itemsBahan as $bIdx => $it) {
                    $bNo = $bIdx + 1;
                    $rincianTextParts[] = "Bahan {$bNo}: " . ($it['nama_bahan'] ?? '-') . " (Rp " . number_format((float) ($it['harga'] ?? 0), 0, ',', '.') . ")";
                }
                $rincianSummary = !empty($rincianTextParts)
                    ? implode('; ', $rincianTextParts)
                    : ($b->data['Daftar Rincian Bahan & Harga'] ?? 'Belum ada rincian harga bahan');

                $rekapRows[] = [
                    $namaMustahik,
                    'Rp ' . number_format($danaDianggarkan, 0, ',', '.'),
                    $rincianSummary,
                    'Rp ' . number_format($totalHarga, 0, ',', '.'),
                    'Rp ' . number_format($selisih, 0, ',', '.'),
                ];

                // 2. Siapkan Tabel Rincian Lengkap Per Nama Mustahik (Bahan 1, Bahan 2, dst. + Harga + Total Otomatis + Dana Dianggarkan)
                $detailRows = [];
                if (empty($itemsBahan)) {
                    $detailRows[] = [
                        'Bahan 1',
                        '(Belum ada rincian bahan yang diinput)',
                        'Rp 0',
                    ];
                } else {
                    foreach ($itemsBahan as $bIdx => $it) {
                        $bNo = $bIdx + 1;
                        $detailRows[] = [
                            'Bahan ' . $bNo,
                            (string) ($it['nama_bahan'] ?? '-'),
                            'Rp ' . number_format((float) ($it['harga'] ?? 0), 0, ',', '.'),
                        ];
                    }
                }

                // Tambahkan baris Total Otomatis & Rincian Dana yang Dianggarkan pada tabel Mustahik tersebut
                $detailRows[] = [
                    'TOTAL OTOMATIS',
                    'TOTAL HARGA BAHAN KESELURUHAN',
                    'Rp ' . number_format($totalHarga, 0, ',', '.'),
                ];
                $detailRows[] = [
                    'DANA ANGGARAN',
                    'RINCIAN DANA YANG DIANGGARKAN' . ($catatanAnggaran !== '' ? " ({$catatanAnggaran})" : ''),
                    'Rp ' . number_format($danaDianggarkan, 0, ',', '.'),
                ];
                $detailRows[] = [
                    'SELISIH / SISA',
                    'SELISIH / SISA DANA YANG DIANGGARKAN',
                    'Rp ' . number_format($selisih, 0, ',', '.'),
                ];

                $multipleGrids[] = [
                    'heading'  => "RINCIAN MUSTAHIK #{$noUrut}: " . mb_strtoupper($namaMustahik),
                    'subtitle' => "Program: " . ($program['name'] ?? '-') . " | Rincian Dana yang Dianggarkan: Rp " . number_format($danaDianggarkan, 0, ',', '.') . " | Total Harga Bahan Otomatis: Rp " . number_format($totalHarga, 0, ',', '.'),
                    'headers'  => ['Kolom Bahan', 'Nama / Rincian Bahan', 'Harga Bahan (Rp)'],
                    'rows'     => $detailRows,
                ];
            }

            // Tambahkan baris GRAND TOTAL pada tabel rekapitulasi
            if (!empty($rekapRows)) {
                $rekapRows[] = [
                    'GRAND TOTAL KESELURUHAN (' . count($barisList) . ' MUSTAHIK)',
                    'Rp ' . number_format($grandTotalAnggaran, 0, ',', '.'),
                    'Rekapitulasi Seluruh Rincian Harga Bahan Mustahik',
                    'Rp ' . number_format($grandTotalHargaBahan, 0, ',', '.'),
                    'Rp ' . number_format($grandTotalAnggaran - $grandTotalHargaBahan, 0, ',', '.'),
                ];
            }

            $wordFiles = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->where('parent_id', $table->id)
                ->get()
                ->map(fn($wf) => [
                    'file_name' => ($wf->file_title ? $wf->file_title . ' (' . $wf->file_name . ')' : $wf->file_name),
                ])->toArray();

            $generator = new DocxGenerator();
            $docxPath  = $generator->create([
                'title'              => 'DAFTAR RINCIAN HARGA BAHAN & ANGGARAN MUSTAHIK - ' . mb_strtoupper($program['name'] ?? $table->nama_tabel),
                'fields'             => [
                    ['label' => 'Bidang Pendayagunaan', 'value' => $program ? ucfirst($program['bidang']) : 'Pendayagunaan BAZNAS'],
                    ['label' => 'Nama Program', 'value' => $program['name'] ?? '-'],
                    ['label' => 'Nama Tabel / Berkas', 'value' => $table->nama_tabel],
                    ['label' => 'Jumlah Mustahik Terdata', 'value' => count($barisList) . ' Orang Mustahik'],
                    ['label' => 'Total Keseluruhan Dana Dianggarkan', 'value' => 'Rp ' . number_format($grandTotalAnggaran, 0, ',', '.')],
                    ['label' => 'Total Keseluruhan Harga Bahan', 'value' => 'Rp ' . number_format($grandTotalHargaBahan, 0, ',', '.')],
                    ['label' => 'Tanggal Cetak / Ekspor', 'value' => now()->isoFormat('dddd, D MMMM Y HH:mm') . ' WITA'],
                ],
                'data_grid'          => [
                    'heading'  => 'I. REKAPITULASI DAFTAR MUSTAHIK & RINCIAN HARGA BAHAN (' . count($barisList) . ' MUSTAHIK)',
                    'subtitle' => 'Data lengkap seluruh nama mustahik beserta rincian dana yang dianggarkan dan total harga bahan otomatis.',
                    'headers'  => $rekapHeaders,
                    'rows'     => $rekapRows,
                ],
                'multiple_grids'     => $multipleGrids,
                'word_files'         => $wordFiles,
                'include_signatures' => true,
                'creator'            => auth()->user()->name ?? 'Pelaksana Dayaguna',
                'created_at'         => $table->created_at ? $table->created_at->format('d/m/Y H:i') : date('d/m/Y H:i'),
            ]);

            $filename = 'Word_Lengkap_' . $cleanTableName . '_' . date('Ymd_His') . '.docx';
            return response()->download($docxPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);
        }

        // Ekspor Excel (.xlsx) Lengkap Semua Mustahik beserta kolom Bahan 1, Harga Bahan 1, Bahan 2, Harga Bahan 2, dst.
        $numBahanCols = max(3, $maxBahanCount);
        $excelHeaders = [
            'No',
            'Nama Lengkap Mustahik',
            'Program Pendayagunaan',
            'Rincian Dana yang Dianggarkan (Rp)',
            'Keterangan Anggaran',
        ];
        for ($i = 1; $i <= $numBahanCols; $i++) {
            $excelHeaders[] = "Bahan {$i}";
            $excelHeaders[] = "Harga Bahan {$i} (Rp)";
        }
        $excelHeaders[] = 'Total Harga Bahan Otomatis (Rp)';
        $excelHeaders[] = 'Selisih / Sisa Anggaran (Rp)';

        $excelRows = [];
        foreach ($barisList as $idx => $b) {
            $namaMustahik    = $b->data['Nama Lengkap Mustahik'] ?? $this->extractNameFromArbitraryRow($table, $b);
            $danaDianggarkan = (float) ($b->data['_dana_dianggarkan'] ?? 0);
            $totalHarga      = (float) ($b->data['_total_harga'] ?? 0);
            $catatanAnggaran = (string) ($b->data['_catatan_anggaran'] ?? '-');
            $itemsBahan      = $b->data['_items_bahan'] ?? [];

            $row = [
                $idx + 1,
                $namaMustahik,
                $program['name'] ?? '-',
                $danaDianggarkan,
                $catatanAnggaran ?: '-',
            ];

            for ($i = 0; $i < $numBahanCols; $i++) {
                $row[] = $itemsBahan[$i]['nama_bahan'] ?? '';
                $row[] = isset($itemsBahan[$i]['harga']) ? (float) $itemsBahan[$i]['harga'] : '';
            }

            $row[] = $totalHarga;
            $row[] = $danaDianggarkan - $totalHarga;

            $excelRows[] = $row;
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'berkas_prog_') . '.xlsx';
        Xlsx::write($excelHeaders, $excelRows, $tempPath);
        $filename = 'Excel_Lengkap_' . $cleanTableName . '_' . date('Ymd_His') . '.xlsx';

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Unduh Word (.docx) untuk 1 baris Mustahik spesifik (lengkap dengan tabel Bahan 1..N, Harga, Total Otomatis, dan Rincian Dana yang Dianggarkan).
     */
    public function exportRowWord(ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $attachedWord = ArsipLampiranFile::where('parent_type', 'berkas_baris_word')
            ->where('parent_id', $baris->id)
            ->latest('id')
            ->first();

        if ($attachedWord && Storage::disk('public')->exists($attachedWord->file_path)) {
            return Storage::disk('public')->download($attachedWord->file_path, $attachedWord->file_name);
        }

        $programKey      = str_replace('berkas_program_', '', (string) $table->scope);
        $program         = self::findProgram($programKey);
        $namaMustahik    = $baris->data['Nama Lengkap Mustahik'] ?? $this->extractNameFromArbitraryRow($table, $baris);
        $danaDianggarkan = (float) ($baris->data['_dana_dianggarkan'] ?? 0);
        $totalHarga      = (float) ($baris->data['_total_harga'] ?? 0);
        $catatanAnggaran = (string) ($baris->data['_catatan_anggaran'] ?? '-');
        $itemsBahan      = $baris->data['_items_bahan'] ?? [];

        $fields = [
            ['label' => 'Nama Lengkap Mustahik', 'value' => $namaMustahik],
            ['label' => 'Program Pendayagunaan', 'value' => $program['name'] ?? 'Program Pendayagunaan'],
            ['label' => 'Dokumen / Tabel Sumber', 'value' => $table->nama_tabel],
            ['label' => 'Rincian Dana yang Dianggarkan', 'value' => 'Rp ' . number_format($danaDianggarkan, 0, ',', '.')],
            ['label' => 'Keterangan Dana Anggaran', 'value' => $catatanAnggaran ?: '-'],
            ['label' => 'Total Harga Bahan (Otomatis)', 'value' => 'Rp ' . number_format($totalHarga, 0, ',', '.')],
            ['label' => 'Sisa / Selisih Dana Anggaran', 'value' => 'Rp ' . number_format($danaDianggarkan - $totalHarga, 0, ',', '.')],
        ];

        $gridRows = [];
        if (empty($itemsBahan)) {
            $gridRows[] = ['Bahan 1', '(Belum ada rincian bahan)', 'Rp 0'];
        } else {
            foreach ($itemsBahan as $idx => $it) {
                $no = $idx + 1;
                $gridRows[] = [
                    'Bahan ' . $no,
                    (string) ($it['nama_bahan'] ?? '-'),
                    'Rp ' . number_format((float) ($it['harga'] ?? 0), 0, ',', '.'),
                ];
            }
        }
        $gridRows[] = ['TOTAL OTOMATIS', 'TOTAL HARGA BAHAN KESELURUHAN', 'Rp ' . number_format($totalHarga, 0, ',', '.')];
        $gridRows[] = ['DANA ANGGARAN', 'RINCIAN DANA YANG DIANGGARKAN', 'Rp ' . number_format($danaDianggarkan, 0, ',', '.')];

        $generator = new DocxGenerator();
        $docxPath  = $generator->create([
            'title'              => 'DAFTAR RINCIAN HARGA BAHAN MUSTAHIK - ' . mb_strtoupper($namaMustahik),
            'fields'             => $fields,
            'data_grid'          => [
                'heading' => 'DAFTAR RINCIAN HARGA BAHAN (' . mb_strtoupper($namaMustahik) . ')',
                'headers' => ['Kolom Bahan', 'Nama / Rincian Bahan', 'Harga Bahan (Rp)'],
                'rows'    => $gridRows,
            ],
            'include_signatures' => true,
            'creator'            => auth()->user()->name ?? 'Pelaksana Dayaguna',
            'created_at'         => now()->format('d/m/Y H:i'),
        ]);

        $safeMustahik = preg_replace('/[^a-zA-Z0-9_-]/', '_', $namaMustahik);
        $filename     = 'Word_Rincian_Bahan_' . $safeMustahik . '.docx';

        return response()->download($docxPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Helper untuk mengekstrak nama mustahik dari baris tabel kustom jika kolom bukan bernama 'Nama Lengkap Mustahik'.
     */
    private function extractNameFromArbitraryRow(ArsipDataMaster $table, ArsipDataMasterBaris $baris): string
    {
        $nameCol = self::detectNameColumn($table->kolom ?? []);
        if ($nameCol && !empty($baris->data[$nameCol])) {
            return (string) $baris->data[$nameCol];
        }
        foreach ($baris->data ?? [] as $k => $v) {
            if (!str_starts_with((string) $k, '_') && is_string($v) && trim($v) !== '') {
                return trim($v);
            }
        }
        return 'Mustahik #' . $baris->urutan;
    }

    /**
     * Impor Excel / CSV Fleksibel ke Program (otomatis mengekstrak Nama Lengkap Mustahik atau membuat tabel fleksibel).
     */
    public function importExcel(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'     => 'required|string',
            'file_excel'  => 'required|file|max:15360',
            'target_mode' => 'required|in:only_names_active,new_table,append_active',
            'nama_tabel'  => 'nullable|string|max:120',
            'table_id'    => 'nullable|integer',
        ]);

        $programKey = $request->input('program');
        $program    = self::findProgram($programKey);
        abort_unless($program !== null, 404, 'Program tidak ditemukan.');

        $file = $request->file('file_excel');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            return back()->with('error', 'Format file harus berupa Excel (.xlsx, .xls) atau CSV (.csv).');
        }

        try {
            $parsedRows = Xlsx::read($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca berkas Excel: ' . $e->getMessage());
        }

        if (empty($parsedRows) || count($parsedRows) < 2) {
            return back()->with('error', 'Berkas Excel harus memiliki minimal 1 baris judul kolom (header) dan 1 baris data.');
        }

        $headerRow = $parsedRows[0];
        $maxCol    = max(array_keys($headerRow));

        $kolom = [];
        $headerMap = [];
        for ($i = 0; $i <= $maxCol; $i++) {
            $colName = trim((string) ($headerRow[$i] ?? ''));
            if ($colName === '') {
                $colName = 'Kolom ' . ($i + 1);
            }
            $unique = $colName;
            $c = 2;
            while (in_array($unique, $kolom)) {
                $unique = $colName . ' ' . $c++;
            }
            $kolom[] = $unique;
            $headerMap[$i] = $unique;
        }

        $dataRows = array_slice($parsedRows, 1);
        $scope    = self::scopeFor($programKey);

        // Mode 1 (Default): Ambil Hanya Nama Lengkap Mustahik dari File Excel untuk Tabel Program Aktif
        if ($request->input('target_mode') === 'only_names_active' && $request->filled('table_id')) {
            $arsip = ArsipDataMaster::where('id', $request->input('table_id'))
                ->where('scope', $scope)
                ->firstOrFail();

            $nameCol = self::detectNameColumn($kolom);
            $nameColIdx = array_search($nameCol, $headerMap, true);
            if ($nameColIdx === false) {
                $nameColIdx = 0;
            }

            $urutan = ((int) $arsip->baris()->max('urutan')) + 1;
            $added = 0;
            foreach ($dataRows as $r) {
                $rawName = trim((string) ($r[$nameColIdx] ?? ''));
                if (self::isValidMustahikName($rawName)) {
                    ArsipDataMasterBaris::create([
                        'arsip_id' => $arsip->id,
                        'data'     => self::buildRowData($rawName, 0, [], ''),
                        'urutan'   => $urutan++,
                    ]);
                    $added++;
                }
            }

            $arsip->update(['jumlah_baris' => $arsip->baris()->count()]);

            return redirect()->route('bidang2.berkas-program.index', [
                'bidang'   => $program['bidang'],
                'program'  => $programKey,
                'table_id' => $arsip->id,
            ])->with('success', "Berhasil mengambil {$added} Nama Lengkap Mustahik dari berkas Excel ke tabel [{$arsip->nama_tabel}].");
        }

        if ($request->input('target_mode') === 'append_active' && $request->filled('table_id')) {
            $arsip = ArsipDataMaster::where('id', $request->input('table_id'))
                ->where('scope', $scope)
                ->firstOrFail();

            $existingCols = $arsip->kolom ?? [];
            foreach ($kolom as $k) {
                if (!in_array($k, $existingCols)) {
                    $existingCols[] = $k;
                }
            }
            $arsip->kolom = $existingCols;
            $arsip->save();

            $urutan = ((int) $arsip->baris()->max('urutan')) + 1;
            $added = 0;
            foreach ($dataRows as $r) {
                $baris = [];
                $hasData = false;
                foreach ($existingCols as $cName) {
                    $baris[$cName] = '';
                }
                foreach ($headerMap as $idx => $colName) {
                    $val = isset($r[$idx]) ? trim((string) $r[$idx]) : '';
                    $baris[$colName] = $val;
                    if ($val !== '') {
                        $hasData = true;
                    }
                }
                if ($hasData) {
                    ArsipDataMasterBaris::create([
                        'arsip_id' => $arsip->id,
                        'data'     => $baris,
                        'urutan'   => $urutan++,
                    ]);
                    $added++;
                }
            }

            $arsip->update(['jumlah_baris' => $arsip->baris()->count()]);

            return redirect()->route('bidang2.berkas-program.index', [
                'bidang'   => $program['bidang'],
                'program'  => $programKey,
                'table_id' => $arsip->id,
            ])->with('success', "Berhasil menambahkan {$added} baris data dari Excel ke tabel [{$arsip->nama_tabel}].");
        }

        // Buat tabel baru dengan mengambil hanya Nama Lengkap Mustahik + struktur Rincian Harga Bahan
        $namaTabel = trim((string) $request->input('nama_tabel'));
        if ($namaTabel === '') {
            $namaTabel = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . ' - ' . mb_strtoupper($program['short_name']);
        }
        $namaTabel = mb_strtoupper($namaTabel);

        $nameCol = self::detectNameColumn($kolom);
        $nameColIdx = array_search($nameCol, $headerMap, true);
        if ($nameColIdx === false) {
            $nameColIdx = 0;
        }

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => $namaTabel,
            'deskripsi'          => 'Tabel mustahik & rincian harga bahan program ' . $program['name'] . ' (Diimpor pada ' . now()->isoFormat('D MMM Y HH:mm') . ')',
            'kolom'              => self::STANDARD_COLUMNS,
            'bidang'             => '2',
            'scope'              => $scope,
            'is_mustahik_source' => false,
            'jumlah_baris'       => 0,
            'created_by'         => auth()->id(),
        ]);

        $urutan = 1;
        foreach ($dataRows as $r) {
            $rawName = trim((string) ($r[$nameColIdx] ?? ''));
            if (self::isValidMustahikName($rawName)) {
                ArsipDataMasterBaris::create([
                    'arsip_id' => $arsip->id,
                    'data'     => self::buildRowData($rawName, 0, [], ''),
                    'urutan'   => $urutan++,
                ]);
            }
        }

        $arsip->update(['jumlah_baris' => $urutan - 1]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $arsip->id,
        ])->with('success', "Tabel [{$arsip->nama_tabel}] berhasil dibuat dengan {$arsip->jumlah_baris} Nama Lengkap Mustahik.");
    }

    /**
     * Impor Dokumen Word (.doc / .docx) ke Tabel Program.
     */
    public function importWord(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'       => 'required|string',
            'table_id'      => 'required|integer',
            'word_file'     => 'required|file|max:20480',
            'judul_dokumen' => 'nullable|string|max:150',
            'extract_mode'  => 'nullable|in:attach_only,append_rows,new_table',
        ]);

        $programKey = $request->input('program');
        $program    = self::findProgram($programKey);
        abort_unless($program !== null, 404);

        $scope = self::scopeFor($programKey);
        $table = ArsipDataMaster::where('id', $request->input('table_id'))
            ->where('scope', $scope)
            ->firstOrFail();

        $file = $request->file('word_file');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['doc', 'docx'])) {
            return back()->with('error', 'Format berkas harus berupa dokumen Microsoft Word (.doc atau .docx).');
        }

        $originalName = $file->getClientOriginalName();
        $judul        = trim((string) $request->input('judul_dokumen')) ?: pathinfo($originalName, PATHINFO_FILENAME);

        $safeName   = 'WORD_PROG_' . strtoupper($programKey) . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $storedPath = $file->storeAs('arsip/bidang2/berkas_program_word', $safeName, 'public');

        $lampiran = ArsipLampiranFile::create([
            'parent_type' => 'berkas_tabel_word',
            'parent_id'   => $table->id,
            'file_path'   => $storedPath,
            'file_name'   => $originalName,
            'file_title'  => $judul,
            'file_size'   => $file->getSize(),
            'mime_type'   => $file->getMimeType() ?: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'uploaded_by' => auth()->id(),
            'created_at'  => now(),
        ]);

        $extractMode   = $request->input('extract_mode', 'attach_only');
        $extractedMsg  = '';
        $targetTableId = $table->id;

        if ($ext === 'docx' && in_array($extractMode, ['append_rows', 'new_table'], true)) {
            $fullPath  = storage_path('app/public/' . $storedPath);
            $extracted = DocxGenerator::extractTablesFromDocx($fullPath);

            if (!empty($extracted['headers']) && !empty($extracted['rows'])) {
                $nameCol = self::detectNameColumn($extracted['headers']);

                if ($extractMode === 'new_table') {
                    $newTable = ArsipDataMaster::create([
                        'nama_tabel'         => mb_strtoupper($judul . ' - ' . $program['short_name']),
                        'deskripsi'          => 'Tabel hasil impor dokumen Word (' . $originalName . ') pada program ' . $program['name'],
                        'kolom'              => self::STANDARD_COLUMNS,
                        'bidang'             => '2',
                        'scope'              => $scope,
                        'is_mustahik_source' => false,
                        'jumlah_baris'       => 0,
                        'created_by'         => auth()->id(),
                    ]);

                    $u = 1;
                    foreach ($extracted['rows'] as $rData) {
                        $mName = trim((string) ($rData[$nameCol] ?? reset($rData) ?? ''));
                        if (self::isValidMustahikName($mName)) {
                            ArsipDataMasterBaris::create([
                                'arsip_id' => $newTable->id,
                                'data'     => self::buildRowData($mName, 0, [], ''),
                                'urutan'   => $u++,
                            ]);
                        }
                    }
                    $newTable->update(['jumlah_baris' => $u - 1]);
                    $lampiran->update(['parent_id' => $newTable->id]);
                    $targetTableId = $newTable->id;
                    $extractedMsg  = ' Daftar nama dari dalam tabel Word berhasil dibuat menjadi tabel baru!';
                } elseif ($extractMode === 'append_rows') {
                    $urutan = ((int) $table->baris()->max('urutan')) + 1;
                    $added  = 0;
                    foreach ($extracted['rows'] as $rData) {
                        $mName = trim((string) ($rData[$nameCol] ?? reset($rData) ?? ''));
                        if (self::isValidMustahikName($mName)) {
                            ArsipDataMasterBaris::create([
                                'arsip_id' => $table->id,
                                'data'     => self::buildRowData($mName, 0, [], ''),
                                'urutan'   => $urutan++,
                            ]);
                            $added++;
                        }
                    }
                    $table->update(['jumlah_baris' => $table->baris()->count()]);
                    $extractedMsg = " Sebanyak {$added} nama dari dokumen Word berhasil ditambahkan ke tabel!";
                }
            }
        }

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $targetTableId,
        ])->with('success', "Dokumen Word [{$judul}] berhasil diimpor pada tabel [{$table->nama_tabel}].{$extractedMsg}");
    }

    /**
     * Impor / Lampirkan File Word pada satu baris Mustahik spesifik.
     */
    public function importRowWord(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $request->validate([
            'word_file' => 'required|file|max:15360',
        ]);

        $file = $request->file('word_file');
        $ext  = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['doc', 'docx'])) {
            return back()->with('error', 'Format file harus .doc atau .docx.');
        }

        $originalName = $file->getClientOriginalName();
        $safeName     = 'WORD_ROW_' . $baris->id . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $storedPath   = $file->storeAs('arsip/bidang2/berkas_program_word', $safeName, 'public');

        ArsipLampiranFile::create([
            'parent_type' => 'berkas_baris_word',
            'parent_id'   => $baris->id,
            'file_path'   => $storedPath,
            'file_name'   => $originalName,
            'file_title'  => $originalName,
            'file_size'   => $file->getSize(),
            'mime_type'   => $file->getMimeType() ?: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'uploaded_by' => auth()->id(),
            'created_at'  => now(),
        ]);

        return back()->with('success', "Dokumen Word [{$originalName}] berhasil dilampirkan pada baris #{$baris->urutan}.");
    }

    /**
     * Unduh file Word pendukung yang terlampir di tabel.
     */
    public function downloadWordFile(ArsipLampiranFile $file)
    {
        abort_unless(in_array($file->parent_type, ['berkas_tabel_word', 'berkas_baris_word'], true), 404);
        if (!Storage::disk('public')->exists($file->file_path)) {
            return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('public')->download($file->file_path, $file->file_name);
    }

    /**
     * Hapus file Word pendukung yang terlampir.
     */
    public function destroyWordFile(Request $request, ArsipLampiranFile $file)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless(in_array($file->parent_type, ['berkas_tabel_word', 'berkas_baris_word'], true), 404);

        if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }
        $name = $file->file_title ?: $file->file_name;
        $file->delete();

        return back()->with('success', "Berkas Word [{$name}] berhasil dihapus.");
    }

    /**
     * Buat Tabel Fleksibel Baru pada program (otomatis menarik Nama Lengkap Mustahik dari Arsip Data Mustahik).
     */
    public function storeTable(Request $request)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $request->validate([
            'program'         => 'required|string',
            'nama_tabel'      => 'required|string|max:120',
            'deskripsi'       => 'nullable|string|max:300',
            'source_table_id' => 'nullable|integer',
        ]);

        $programKey = $request->input('program');
        $program    = self::findProgram($programKey);
        abort_unless($program !== null, 404);

        $arsip = ArsipDataMaster::create([
            'nama_tabel'         => mb_strtoupper(trim($request->input('nama_tabel'))),
            'deskripsi'          => $request->input('deskripsi') ?: ('Tabel pendukung ' . $program['name']),
            'kolom'              => self::STANDARD_COLUMNS,
            'bidang'             => '2',
            'scope'              => self::scopeFor($programKey),
            'is_mustahik_source' => false,
            'jumlah_baris'       => 0,
            'created_by'         => auth()->id(),
        ]);

        $sourceTableId = $request->filled('source_table_id') ? (int) $request->input('source_table_id') : null;
        $names = self::extractMustahikNames($programKey, $sourceTableId);

        $urutan = 1;
        foreach ($names as $mName) {
            ArsipDataMasterBaris::create([
                'arsip_id' => $arsip->id,
                'data'     => self::buildRowData($mName, 0, [], ''),
                'urutan'   => $urutan++,
            ]);
        }

        $arsip->update(['jumlah_baris' => $urutan - 1]);

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'   => $program['bidang'],
            'program'  => $programKey,
            'table_id' => $arsip->id,
        ])->with('success', "Tabel [{$arsip->nama_tabel}] berhasil dibuat dengan {$arsip->jumlah_baris} Nama Lengkap Mustahik.");
    }

    /**
     * Tambah satu baris Nama Lengkap Mustahik baru ke tabel aktif.
     */
    public function storeBaris(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $namaMustahik = trim((string) $request->input('nama_mustahik', ''));
        if ($namaMustahik === '') {
            $cols = $request->input('cols', []);
            $namaMustahik = trim((string) ($cols[0] ?? ''));
        }

        if ($namaMustahik === '') {
            return back()->with('error', 'Nama Lengkap Mustahik wajib diisi.');
        }

        $danaRaw = (string) $request->input('dana_dianggarkan', '0');
        $dana    = (float) preg_replace('/[^0-9]/', '', $danaRaw);

        $nextUrutan = ((int) $table->baris()->max('urutan')) + 1;

        $baris = ArsipDataMasterBaris::create([
            'arsip_id' => $table->id,
            'data'     => self::buildRowData($namaMustahik, $dana, [], ''),
            'urutan'   => $nextUrutan,
        ]);

        $table->update(['jumlah_baris' => $table->baris()->count()]);

        if ($request->boolean('open_rincian')) {
            return redirect()->route('bidang2.berkas-program.baris.rincian', [$table->id, $baris->id]);
        }

        return back()->with('success', "Mustahik [{$namaMustahik}] berhasil ditambahkan ke tabel [{$table->nama_tabel}].");
    }

    /**
     * Perbarui satu baris data pada tabel aktif.
     */
    public function updateBaris(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $kolom  = $table->kolom ?? self::STANDARD_COLUMNS;
        $inputs = $request->input('cols', []);
        $data   = is_array($baris->data) ? $baris->data : [];

        foreach ($kolom as $idx => $colName) {
            if (isset($inputs[$idx])) {
                $data[$colName] = trim((string) $inputs[$idx]);
            }
        }

        $baris->update(['data' => $data]);

        return back()->with('success', "Data baris #{$baris->urutan} berhasil diperbarui.");
    }

    /**
     * Hapus satu baris data pada tabel aktif.
     */
    public function destroyBaris(Request $request, ArsipDataMaster $table, ArsipDataMasterBaris $baris)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);
        abort_unless((int) $baris->arsip_id === (int) $table->id, 404);

        $no = $baris->urutan;
        $baris->delete();
        $table->update(['jumlah_baris' => $table->baris()->count()]);

        return back()->with('success', "Baris data #{$no} berhasil dihapus.");
    }

    /**
     * Hapus massal baris (dipilih / semua) pada tabel aktif.
     */
    public function batchDeleteBaris(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $action = $request->input('action', 'selected');
        if ($action === 'all') {
            $count = $table->baris()->count();
            $table->baris()->delete();
            $table->update(['jumlah_baris' => 0]);
            return back()->with('success', "Seluruh baris data ({$count} baris) pada tabel [{$table->nama_tabel}] berhasil dihapus.");
        }

        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return back()->with('error', 'Pilih minimal 1 baris data untuk dihapus.');
        }

        $deleted = $table->baris()->whereIn('id', $ids)->delete();
        $table->update(['jumlah_baris' => $table->baris()->count()]);

        return back()->with('success', "Berhasil menghapus {$deleted} baris data terpilih dari tabel [{$table->nama_tabel}].");
    }

    /**
     * Hapus tabel fleksibel pada program.
     */
    public function destroyTable(Request $request, ArsipDataMaster $table)
    {
        abort_unless($request->user()->canEditBidang('2') || $request->user()->isAdmin(), 403);

        $programKey = str_replace('berkas_program_', '', (string) $table->scope);
        $program    = self::findProgram($programKey);
        $nama       = $table->nama_tabel;

        DB::transaction(function () use ($table) {
            $wordFiles = ArsipLampiranFile::where('parent_type', 'berkas_tabel_word')
                ->where('parent_id', $table->id)
                ->get();
            foreach ($wordFiles as $wf) {
                if ($wf->file_path && Storage::disk('public')->exists($wf->file_path)) {
                    Storage::disk('public')->delete($wf->file_path);
                }
                $wf->delete();
            }

            $table->baris()->delete();
            $table->delete();
        });

        return redirect()->route('bidang2.berkas-program.index', [
            'bidang'  => $program['bidang'] ?? 'ekonomi',
            'program' => $programKey ?: 'z_mart',
        ])->with('success', "Tabel [{$nama}] berhasil dihapus.");
    }
}
