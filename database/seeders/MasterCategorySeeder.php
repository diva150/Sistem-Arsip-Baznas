<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Jenis Bencana (Bidang 2)
            ['bidang' => '2', 'group' => 'jenis_bencana', 'code' => 'BNC-KBK', 'name' => 'Kebakaran', 'description' => 'Bantuan korban bencana kebakaran rumah/pemukiman'],
            ['bidang' => '2', 'group' => 'jenis_bencana', 'code' => 'BNC-BJR', 'name' => 'Banjir', 'description' => 'Bantuan korban genangan air dan luapan banjir sungai'],
            ['bidang' => '2', 'group' => 'jenis_bencana', 'code' => 'BNC-PTB', 'name' => 'Angin Puting Beliung', 'description' => 'Bantuan kerusakan atap/bangunan akibat angin kencang'],
            ['bidang' => '2', 'group' => 'jenis_bencana', 'code' => 'BNC-PTM', 'name' => 'Pohon Tumbang', 'description' => 'Bantuan darurat tertimpa pohon tumbang'],
            ['bidang' => '2', 'group' => 'jenis_bencana', 'code' => 'BNC-TLL', 'name' => 'Tanah Longsor', 'description' => 'Bantuan tebing/lereng longsor'],

            // Program Ekonomi Pendayagunaan (Bidang 2)
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-ZMT', 'name' => 'Z-Mart', 'description' => 'Pemberdayaan warung kelontong mustahik'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-ZCK', 'name' => 'Z-Chicken / Olahan Pangan', 'description' => 'Usaha ayam krispi dan olahan kuliner'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-TRN', 'name' => 'Peternakan', 'description' => 'Bantuan bibit, pakan, dan kandang ternak'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-STP', 'name' => 'Santripreneur', 'description' => 'Kewirausahaan santri dan pondok pesantren'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-ZCD', 'name' => 'Zakat Community Development (ZCD)', 'description' => 'Pemberdayaan berbasis komunitas terpadu'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-ZCF', 'name' => 'Z-Coffee', 'description' => 'Pemberdayaan kedai kopi mustahik'],
            ['bidang' => '2', 'group' => 'program_ekonomi', 'code' => 'EKO-ZAU', 'name' => 'Z-Auto', 'description' => 'Pemberdayaan usaha layanan otomotif mustahik'],

            // Jenis Bantuan Ekonomi
            ['bidang' => '2', 'group' => 'jenis_bantuan_ekonomi', 'code' => 'BTE-MDL', 'name' => 'Modal Usaha', 'description' => 'Bantuan uang tunai untuk tambahan modal kerja'],
            ['bidang' => '2', 'group' => 'jenis_bantuan_ekonomi', 'code' => 'BTE-PGB', 'name' => 'Pengembangan Usaha', 'description' => 'Dukungan ekspansi dan operasional usaha'],
            ['bidang' => '2', 'group' => 'jenis_bantuan_ekonomi', 'code' => 'BTE-KMP', 'name' => 'Peningkatan Kompetensi Wirausaha', 'description' => 'Pelatihan keterampilan dan sertifikasi'],
            ['bidang' => '2', 'group' => 'jenis_bantuan_ekonomi', 'code' => 'BTE-ALT', 'name' => 'Bantuan Sarana/Alat Usaha', 'description' => 'Gerobak, etalase, kompor, mesin jahit, dll.'],

            // Program Kesehatan Pendayagunaan (Bidang 2)
            ['bidang' => '2', 'group' => 'program_kesehatan', 'code' => 'KES-STN', 'name' => 'Pencegahan / Intervensi Stunting', 'description' => 'Pemberian makanan tambahan (PMT) & edukasi gizi'],
            ['bidang' => '2', 'group' => 'program_kesehatan', 'code' => 'KES-FSK', 'name' => 'Bantuan Operasional Faskes / Posyandu', 'description' => 'Dukungan fasilitas kesehatan masyarakat mustahik'],

            // Program Pendidikan Pendayagunaan (Bidang 2)
            ['bidang' => '2', 'group' => 'program_pendidikan', 'code' => 'PND-BSW', 'name' => 'Beasiswa Pendidikan Tinggi Dalam Negeri', 'description' => 'Bantuan SPP/UKT mahasiswa berprestasi dan dhuafa'],
            ['bidang' => '2', 'group' => 'program_pendidikan', 'code' => 'PND-KMP', 'name' => 'Pembinaan Karakter / Kompetensi', 'description' => 'Bimbingan belajar dan pelatihan kepemimpinan'],
            ['bidang' => '2', 'group' => 'program_pendidikan', 'code' => 'PND-INF', 'name' => 'Bantuan Sarana & Infrastruktur Pendidikan', 'description' => 'Perbaikan ruang belajar, buku, dan alat peraga'],

            // Kategori Dokumen Administrasi (Bidang 4)
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-SK', 'name' => 'Surat Keputusan (SK) Pimpinan', 'description' => 'SK penetapan amil, panitia, muzaki, atau mustahik'],
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-SOP', 'name' => 'Standar Operasional Prosedur (SOP)', 'description' => 'Panduan baku pelaksanaan kegiatan BAZNAS'],
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-PRT', 'name' => 'Peraturan & Regulasi', 'description' => 'Peraturan BAZNAS RI, Perda, atau Perwali'],
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-TMP', 'name' => 'Template Surat Resmi', 'description' => 'Format baku surat dinas, kuitansi, dan formulir'],
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-PRP', 'name' => 'Proposal & LPJ Selesai', 'description' => 'Dokumen proposal kegiatan yang telah selesai dipertanggungjawabkan'],
            ['bidang' => '4', 'group' => 'kategori_dokumen', 'code' => 'ADM-MOU', 'name' => 'Dokumen Kerjasama (MoU)', 'description' => 'Nota kesepahaman dengan instansi/mitra'],
        ];

        foreach ($categories as $cat) {
            DB::table('master_categories')->updateOrInsert(
                ['bidang' => $cat['bidang'], 'group' => $cat['group'], 'name' => $cat['name']],
                array_merge($cat, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        // Master Akun Amil (Bidang 3)
        $akunAmil = [
            ['kode_akun' => '111-01', 'nama_akun' => 'Kas Tunai Amil', 'nomor_rekening' => null, 'saldo_awal' => 0],
            ['kode_akun' => '112-01', 'nama_akun' => 'Bank Muamalat - Amil', 'nomor_rekening' => '80100223344', 'saldo_awal' => 0],
            ['kode_akun' => '112-02', 'nama_akun' => 'Bank BTN - Amil', 'nomor_rekening' => '00123004455', 'saldo_awal' => 0],
            ['kode_akun' => '112-03', 'nama_akun' => 'Bank SulutGo - Amil', 'nomor_rekening' => '01001005566', 'saldo_awal' => 0],
        ];

        foreach ($akunAmil as $acc) {
            DB::table('master_akun_amil')->updateOrInsert(
                ['kode_akun' => $acc['kode_akun']],
                array_merge($acc, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        // Contoh Master OPD Pemkot Gorontalo
        $opds = [
            ['code' => 'OPD-SETDA', 'name' => 'Sekretariat Daerah Kota Gorontalo', 'contact_person' => 'Bagian Kepegawaian', 'phone' => '0435-821101'],
            ['code' => 'OPD-DIKPORA', 'name' => 'Dinas Pendidikan dan Kebudayaan Kota Gorontalo', 'contact_person' => 'Subbag Umum & Kepegawaian', 'phone' => '0435-821202'],
            ['code' => 'OPD-DINKES', 'name' => 'Dinas Kesehatan Kota Gorontalo', 'contact_person' => 'Bendahara Gaji', 'phone' => '0435-821303'],
            ['code' => 'OPD-DINSOS', 'name' => 'Dinas Sosial Kota Gorontalo', 'contact_person' => 'Kasubag Keuangan', 'phone' => '0435-821404'],
            ['code' => 'OPD-KEMENAG', 'name' => 'Kantor Kementerian Agama Kota Gorontalo', 'contact_person' => 'Penyelenggara Zawa', 'phone' => '0435-821505'],
        ];

        foreach ($opds as $opd) {
            DB::table('opd')->updateOrInsert(
                ['code' => $opd['code']],
                array_merge($opd, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
