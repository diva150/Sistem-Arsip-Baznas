<?php

namespace App\Support\BerkasProgram;

class ProgramCatalog
{
    public const STANDARD_COLUMNS = [
        'Nama Lengkap Mustahik',
        'Rincian Dana yang Dianggarkan (Rp)',
        'Daftar Rincian Bahan & Harga',
        'Total Harga Bahan Otomatis (Rp)',
        'Status Rincian',
    ];

    public const DISTRIBUSI_GROUPS = ['kemanusiaan', 'dakwah', 'kesehatan_dist'];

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
                    'z_auto' => [
                        'key'         => 'z_auto',
                        'bidang'      => 'ekonomi',
                        'number'      => '9',
                        'name'        => 'Program Z-Auto',
                        'short_name'  => 'Program Z-Auto',
                        'icon'        => 'bi-car-front-fill',
                        'keywords'    => ['z-auto', 'zauto', 'z auto', 'bengkel', 'otomotif'],
                        'description' => 'Data penerima manfaat dari Arsip Data Mustahik beserta formulir Daftar Rincian Harga Bahan (Bahan 1, 2, dst.), Total Otomatis, dan Rincian Dana yang Dianggarkan untuk Program Z-Auto.',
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

    public static function findProgram(string $programKey): ?array
    {
        foreach (self::catalog() as $bidang) {
            if (isset($bidang['programs'][$programKey])) {
                return $bidang['programs'][$programKey];
            }
        }

        return null;
    }

    public static function scopeFor(string $programKey): string
    {
        return 'berkas_program_' . $programKey;
    }

    public static function isDistribusiProgram(?string $programKey): bool
    {
        if (!$programKey) {
            return false;
        }
        $prog = self::findProgram($programKey);

        return $prog !== null && in_array($prog['bidang'], self::DISTRIBUSI_GROUPS, true);
    }
}
