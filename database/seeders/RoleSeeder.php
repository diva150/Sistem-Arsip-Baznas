<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Admin Sistem',
                'bidang' => 'all',
                'description' => 'Mengelola akun pengguna, jabatan, hak akses, kategori arsip master, dan pengaturan sistem.',
            ],
            [
                'name' => 'ketua',
                'display_name' => 'Ketua BAZNAS',
                'bidang' => 'all',
                'description' => 'Melihat arsip, dashboard, dan laporan lintas Bidang 1 sampai Bidang 4 (hak monitoring, unduh, dan cetak).',
            ],
            [
                'name' => 'waka_1',
                'display_name' => 'Wakil Ketua I (Pengumpulan)',
                'bidang' => '1',
                'description' => 'Melihat seluruh arsip dan laporan Bidang 1 (hak monitoring, unduh, dan cetak).',
            ],
            [
                'name' => 'pelaksana_pengumpulan',
                'display_name' => 'Pelaksana Pengumpulan',
                'bidang' => '1',
                'description' => 'Mengelola arsip penerimaan zakat, infak, sedekah, zakat fitrah, potongan OPD, dan data muzaki.',
            ],
            [
                'name' => 'pelaksana_pelaporan_perencanaan',
                'display_name' => 'Pelaksana Pelaporan & Perencanaan',
                'bidang' => '1',
                'description' => 'Melihat data Bidang 1, mengelola arsip perencanaan, laporan pengumpulan, dan konfirmasi bukti kuitansi muzaki.',
            ],
            [
                'name' => 'waka_2',
                'display_name' => 'Wakil Ketua II (Pendistribusian & Pendayagunaan)',
                'bidang' => '2',
                'description' => 'Melihat seluruh arsip kegiatan dan penyaluran Bidang 2 (hak monitoring, unduh, dan cetak).',
            ],
            [
                'name' => 'pelaksana_pendistribusian',
                'display_name' => 'Pelaksana Pendistribusian',
                'bidang' => '2',
                'description' => 'Mengelola arsip bantuan kemanusiaan bencana, paket logistik, dakwah, advokasi, dan kesehatan darurat.',
            ],
            [
                'name' => 'pelaksana_pendayagunaan',
                'display_name' => 'Pelaksana Pendayagunaan',
                'bidang' => '2',
                'description' => 'Mengelola arsip program ekonomi (Z-Mart, Z-Chicken, peternakan, dll), kesehatan stunting, dan pendidikan.',
            ],
            [
                'name' => 'waka_3',
                'display_name' => 'Wakil Ketua III (Keuangan & Pelaporan)',
                'bidang' => '3',
                'description' => 'Melihat seluruh arsip, realisasi RKAT, dan laporan keuangan Bidang 3 (hak monitoring, unduh, dan cetak).',
            ],
            [
                'name' => 'pelaksana_keuangan',
                'display_name' => 'Pelaksana Keuangan',
                'bidang' => '3',
                'description' => 'Mengelola arsip keuangan, realisasi RKAT, buku kas/bank amil (debit/kredit), dan master akun bank.',
            ],
            [
                'name' => 'pelaksana_pelaporan_keuangan',
                'display_name' => 'Pelaksana Pelaporan Keuangan',
                'bidang' => '3',
                'description' => 'Mengelola rekapitulasi, export Excel, dan pencetakan laporan keuangan resmi.',
            ],
            [
                'name' => 'waka_4',
                'display_name' => 'Wakil Ketua IV (Administrasi & Persuratan)',
                'bidang' => '4',
                'description' => 'Melihat seluruh fitur dan laporan arsip Bidang 4 (hak monitoring, unduh, dan cetak).',
            ],
            [
                'name' => 'pelaksana_administrasi',
                'display_name' => 'Pelaksana Administrasi Bidang 4',
                'bidang' => '4',
                'description' => 'Mengelola arsip surat masuk, surat keluar, arsip lembar disposisi, dan dokumen administrasi/SK/SOP.',
            ],
        ];

        foreach ($roles as $r) {
            \DB::table('roles')->updateOrInsert(['name' => $r['name']], array_merge($r, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
