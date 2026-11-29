<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roleMap = DB::table('roles')->pluck('id', 'name')->toArray();

        $users = [
            [
                'role_name' => 'admin',
                'name' => 'Administrator SIMBAZ',
                'username' => 'admin',
                'email' => 'admin@baznas-gorontalokota.go.id',
                'nip' => '198501012010011001',
                'phone' => '08114300001',
            ],
            [
                'role_name' => 'ketua',
                'name' => 'Drs. H. Husain R. Baderan',
                'username' => 'ketua',
                'email' => 'ketua@baznas-gorontalokota.go.id',
                'nip' => '196503121992031002',
                'phone' => '08114300002',
            ],
            [
                'role_name' => 'waka_1',
                'name' => 'Wakil Ketua I Bidang Pengumpulan',
                'username' => 'waka1',
                'email' => 'waka1@baznas-gorontalokota.go.id',
                'nip' => '197204152000031003',
                'phone' => '08114300003',
            ],
            [
                'role_name' => 'pelaksana_pengumpulan',
                'name' => 'Pelaksana Pengumpulan ZIS',
                'username' => 'pengumpulan',
                'email' => 'pengumpulan@baznas-gorontalokota.go.id',
                'nip' => '199008202015021004',
                'phone' => '08114300004',
            ],
            [
                'role_name' => 'pelaksana_pelaporan_perencanaan',
                'name' => 'Pelaksana Pelaporan & Perencanaan',
                'username' => 'perencanaan',
                'email' => 'perencanaan@baznas-gorontalokota.go.id',
                'nip' => '199209102018012005',
                'phone' => '08114300005',
            ],
            [
                'role_name' => 'waka_2',
                'name' => 'Wakil Ketua II (Distribusi & Pendayagunaan)',
                'username' => 'waka2',
                'email' => 'waka2@baznas-gorontalokota.go.id',
                'nip' => '197005111998031006',
                'phone' => '08114300006',
            ],
            [
                'role_name' => 'pelaksana_pendistribusian',
                'name' => 'Pelaksana Pendistribusian',
                'username' => 'distribusi',
                'email' => 'distribusi@baznas-gorontalokota.go.id',
                'nip' => '199103042017011007',
                'phone' => '08114300007',
            ],
            [
                'role_name' => 'pelaksana_pendayagunaan',
                'name' => 'Pelaksana Pendayagunaan',
                'username' => 'dayaguna',
                'email' => 'dayaguna@baznas-gorontalokota.go.id',
                'nip' => '199312152019022008',
                'phone' => '08114300008',
            ],
            [
                'role_name' => 'waka_3',
                'name' => 'Wakil Ketua III (Keuangan & Pelaporan)',
                'username' => 'waka3',
                'email' => 'waka3@baznas-gorontalokota.go.id',
                'nip' => '196811231995021009',
                'phone' => '08114300009',
            ],
            [
                'role_name' => 'pelaksana_keuangan',
                'name' => 'Pelaksana Keuangan & RKAT',
                'username' => 'keuangan',
                'email' => 'keuangan@baznas-gorontalokota.go.id',
                'nip' => '199407182020012010',
                'phone' => '08114300010',
            ],
            [
                'role_name' => 'pelaksana_pelaporan_keuangan',
                'name' => 'Pelaksana Pelaporan Keuangan',
                'username' => 'laporankeuangan',
                'email' => 'pelaporankeu@baznas-gorontalokota.go.id',
                'nip' => '199506222021012011',
                'phone' => '08114300011',
            ],
            [
                'role_name' => 'pelaksana_administrasi',
                'name' => 'Pelaksana Administrasi Bidang 4',
                'username' => 'administrasi',
                'email' => 'administrasi@baznas-gorontalokota.go.id',
                'nip' => '199602142022011012',
                'phone' => '08114300012',
            ],
        ];

        foreach ($users as $u) {
            $roleId = $roleMap[$u['role_name']] ?? null;
            $existing = DB::table('users')->where('username', $u['username'])->first();

            if ($existing) {
                DB::table('users')->where('id', $existing->id)->update([
                    'role_id' => $roleId,
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'nip' => $u['nip'],
                    'phone' => $u['phone'],
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('users')->insert([
                    'role_id' => $roleId,
                    'name' => $u['name'],
                    'username' => $u['username'],
                    'email' => $u['email'],
                    'password' => Hash::make(env('SEED_DEFAULT_PASSWORD', 'password123')),
                    'nip' => $u['nip'],
                    'phone' => $u['phone'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
