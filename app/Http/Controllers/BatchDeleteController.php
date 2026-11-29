<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipDisposisi;
use App\Models\ArsipDokumenAdministrasi;
use App\Models\ArsipLampiranFile;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPerencanaanBidang1;
use App\Models\ArsipSuratKeluar;
use App\Models\ArsipSuratMasuk;
use App\Models\KonfirmasiMuzaki;
use App\Models\MasterAkunAmil;
use App\Models\MasterCategory;
use App\Models\Mustahik;
use App\Models\Muzaki;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanZakatFitrah;
use App\Models\RkatTarget;
use App\Models\TransaksiAmil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchDeleteController extends Controller
{
    private const RESOURCE_MAP = [
        'fitrah' => [
            'model' => PenerimaanZakatFitrah::class,
            'bidang' => '1',
            'label' => 'Arsip Zakat Fitrah',
            'file_columns' => ['file_bukti'],
        ],
        'penerimaan' => [
            'model' => PenerimaanPengumpulan::class,
            'bidang' => '1',
            'label' => 'Arsip Penerimaan ZIS',
            'file_columns' => ['file_bukti'],
        ],
        'opd' => [
            'model' => PenerimaanOpd::class,
            'bidang' => '1',
            'label' => 'Arsip Setoran OPD',
            'file_columns' => ['file_bukti'],
        ],
        'muzaki' => [
            'model' => Muzaki::class,
            'bidang' => '1',
            'label' => 'Data Muzaki',
            'file_columns' => [],
        ],
        'konfirmasi' => [
            'model' => KonfirmasiMuzaki::class,
            'bidang' => '1',
            'label' => 'Konfirmasi Kuitansi Muzaki',
            'file_columns' => ['file_kuitansi'],
        ],
        'perencanaan' => [
            'model' => ArsipPerencanaanBidang1::class,
            'bidang' => '1',
            'label' => 'Rencana Strategis Pengumpulan',
            'file_columns' => ['file_dokumen'],
        ],
        'pendistribusian' => [
            'model' => ArsipPendistribusian::class,
            'bidang' => '2',
            'label' => 'Arsip Pendistribusian',
            'file_columns' => ['file_bast', 'file_lpj'],
        ],
        'pendayagunaan' => [
            'model' => ArsipPendayagunaan::class,
            'bidang' => '2',
            'label' => 'Arsip Pendayagunaan',
            'file_columns' => ['file_dokumen', 'file_foto_usaha'],
        ],
        'mustahik' => [
            'model' => Mustahik::class,
            'bidang' => '2',
            'label' => 'Data Mustahik',
            'file_columns' => ['foto_ktp', 'foto_kk', 'foto_rumah'],
        ],
        'data-master' => [
            'model' => ArsipDataMaster::class,
            'bidang' => '2',
            'label' => 'Arsip Data Master',
            'file_columns' => [],
        ],
        'amil' => [
            'model' => TransaksiAmil::class,
            'bidang' => '3',
            'label' => 'Transaksi Kas Amil',
            'file_columns' => ['file_bukti'],
        ],
        'akun' => [
            'model' => MasterAkunAmil::class,
            'bidang' => '3',
            'label' => 'Master Akun Amil',
            'file_columns' => [],
        ],
        'rkat' => [
            'model' => RkatTarget::class,
            'bidang' => '3',
            'label' => 'Target RKAT',
            'file_columns' => [],
        ],
        'surat-masuk' => [
            'model' => ArsipSuratMasuk::class,
            'bidang' => '4',
            'label' => 'Arsip Surat Masuk',
            'file_columns' => ['file_surat'],
        ],
        'surat-keluar' => [
            'model' => ArsipSuratKeluar::class,
            'bidang' => '4',
            'label' => 'Arsip Surat Keluar',
            'file_columns' => ['file_surat'],
        ],
        'disposisi' => [
            'model' => ArsipDisposisi::class,
            'bidang' => '4',
            'label' => 'Arsip Disposisi',
            'file_columns' => ['file_lembar_disposisi'],
        ],
        'dokumen' => [
            'model' => ArsipDokumenAdministrasi::class,
            'bidang' => '4',
            'label' => 'Dokumen Administrasi Umum',
            'file_columns' => ['file_dokumen'],
        ],
        'users' => [
            'model' => User::class,
            'bidang' => 'admin',
            'label' => 'Data Pengguna',
            'file_columns' => [],
        ],
        'categories' => [
            'model' => MasterCategory::class,
            'bidang' => 'admin',
            'label' => 'Kategori Dokumen',
            'file_columns' => [],
        ],
    ];

    private function applyResourceScope($query, string $resource): void
    {
        if ($resource === 'data-master') {
            $query->where('bidang', '2')
                ->where(function ($q) {
                    $q->whereNull('scope')
                        ->orWhere('scope', 'not like', 'berkas_program_%');
                });
        }
    }

    public function destroy(Request $request, string $resource)
    {
        $user = $request->user();
        abort_unless($user && $user->is_active, 403, 'Akses tidak diizinkan atau akun tidak aktif.');

        abort_unless(isset(self::RESOURCE_MAP[$resource]), 404, 'Sumber daya tabel tidak ditemukan.');

        $config = self::RESOURCE_MAP[$resource];
        $model = $config['model'];
        $bidang = $config['bidang'];
        $label = $config['label'];
        $fileColumns = $config['file_columns'] ?? [];

        // Otorisasi berdasarkan bidang atau admin
        if ($bidang === 'admin') {
            abort_unless($user->role?->name === 'admin', 403, 'Hanya Administrator yang berwenang.');
        } else {
            $canDelete = $user->canEditBidang($bidang) || ($resource === 'disposisi' && $user->hasRole('waka_2'));
            abort_unless($canDelete, 403, "Anda tidak memiliki hak akses ubah/hapus pada Bidang {$bidang}.");
        }

        $action = $request->input('action', 'selected');

        if ($action === 'selected') {
            $ids = $request->input('ids', []);
            if (!is_array($ids) || empty($ids)) {
                return back()->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
            }
            $ids = array_values(array_filter(array_map('intval', $ids), fn ($id) => $id > 0));
            if (empty($ids)) {
                return back()->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
            }

            // Jika resource users, cegah menghapus akun sendiri
            if ($resource === 'users') {
                $ids = array_values(array_filter($ids, fn($id) => (int)$id !== (int)$user->id));
                if (empty($ids)) {
                    return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
                }
            }

            $query = $model::whereIn('id', $ids);
            $this->applyResourceScope($query, $resource);
            $records = $query->get();
            $count = $records->count();

            if ($count === 0) {
                return back()->with('error', 'Data yang dipilih tidak ditemukan.');
            }

            $recordIds = $records->pluck('id')->all();
            $filesToDelete = [];
            foreach ($records as $record) {
                foreach ($fileColumns as $col) {
                    $filePath = $record->{$col} ?? null;
                    if ($filePath) {
                        $filesToDelete[] = $filePath;
                    }
                }
            }

            DB::transaction(function () use ($model, $recordIds, $resource, &$filesToDelete) {
                // Perlakuan khusus untuk data master
                if ($resource === 'data-master') {
                    ArsipDataMasterBaris::whereIn('arsip_id', $recordIds)->delete();
                }

                // Perlakuan khusus untuk penerimaan (cascade kuitansi konfirmasi jika ada)
                if ($resource === 'penerimaan') {
                    $konfQuery = KonfirmasiMuzaki::whereIn('penerimaan_id', $recordIds);
                    foreach ((clone $konfQuery)->pluck('file_kuitansi')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $konfQuery->delete();
                }

                if ($resource === 'pendistribusian') {
                    $lampiran = ArsipLampiranFile::whereIn('parent_type', ['pendistribusian', 'spj_word_distribusi', 'word_pendistribusian'])
                        ->whereIn('parent_id', $recordIds);
                    foreach ((clone $lampiran)->pluck('file_path')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $lampiran->delete();
                }

                if ($resource === 'pendayagunaan') {
                    $lampiran = ArsipLampiranFile::whereIn('parent_type', ['pendayagunaan', 'spj_word_dayaguna', 'word_pendayagunaan'])
                        ->whereIn('parent_id', $recordIds);
                    foreach ((clone $lampiran)->pluck('file_path')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $lampiran->delete();
                }

                $model::whereIn('id', $recordIds)->delete();

                $pathsToPurge = $filesToDelete;
                DB::afterCommit(static function () use ($pathsToPurge): void {
                    foreach ($pathsToPurge as $filePath) {
                        ArsipFileController::delete($filePath);
                    }
                });
            });

            ActivityLog::record(
                'delete',
                $bidang === 'admin' ? 'admin' : "bidang_{$bidang}",
                implode(',', array_slice($recordIds, 0, 10)),
                "Menghapus {$count} data terpilih pada {$label}."
            );

            return back()->with('success', "Berhasil menghapus {$count} data {$label} yang dipilih.");
        } elseif ($action === 'all') {
            // Hapus Semua Data
            $query = $model::query();
            $this->applyResourceScope($query, $resource);

            // Dukungan filter tahun/bulan jika dikirim dari request
            if ($request->filled('filter_tahun')) {
                $tahun = (int) $request->input('filter_tahun');
                if (in_array($resource, ['penerimaan'], true)) {
                    $query->whereYear('tanggal_penerimaan', $tahun);
                } elseif (in_array($resource, ['fitrah'], true)) {
                    $query->where('tahun_masehi', $tahun);
                } elseif (in_array($resource, ['opd', 'perencanaan', 'rkat', 'dokumen'], true)) {
                    $query->where('tahun', $tahun);
                } elseif ($resource === 'pendistribusian') {
                    $query->where(function ($q) use ($tahun) {
                        $q->whereYear('tanggal_penyaluran', $tahun)
                          ->orWhere(fn ($sq) => $sq->whereNull('tanggal_penyaluran')->whereYear('tanggal_kegiatan', $tahun));
                    });
                } elseif ($resource === 'pendayagunaan') {
                    $query->where(function ($q) use ($tahun) {
                        $q->whereYear('tanggal_penyerahan', $tahun)
                          ->orWhere(fn ($sq) => $sq->whereNull('tanggal_penyerahan')->whereYear('tanggal_kegiatan', $tahun));
                    });
                } elseif ($resource === 'amil') {
                    $query->whereYear('tanggal', $tahun);
                } elseif ($resource === 'disposisi') {
                    $query->whereYear('tanggal_disposisi', $tahun);
                } elseif (in_array($resource, ['surat-masuk'], true)) {
                    $query->whereYear('tanggal_diterima', $tahun);
                } elseif (in_array($resource, ['surat-keluar'], true)) {
                    $query->whereYear('tanggal_surat', $tahun);
                }
            }

            if ($request->filled('filter_jenis_sumber') && $resource === 'fitrah') {
                $query->where('jenis_sumber', $request->input('filter_jenis_sumber'));
            }

            if ($resource === 'users') {
                $query->where('id', '!=', $user->id);
            }

            $count = (clone $query)->count();

            if ($count === 0) {
                return back()->with('info', "Tidak ada data {$label} yang dapat dihapus.");
            }

            $filesToDelete = [];
            if (!empty($fileColumns)) {
                (clone $query)->chunkById(100, function ($chunk) use ($fileColumns, &$filesToDelete) {
                    foreach ($chunk as $rec) {
                        foreach ($fileColumns as $col) {
                            $filePath = $rec->{$col} ?? null;
                            if ($filePath) {
                                $filesToDelete[] = $filePath;
                            }
                        }
                    }
                });
            }

            DB::transaction(function () use ($query, $resource, &$filesToDelete) {
                if ($resource === 'data-master') {
                    $masterIds = (clone $query)->pluck('id')->all();
                    ArsipDataMasterBaris::whereIn('arsip_id', $masterIds)->delete();
                }

                if ($resource === 'penerimaan') {
                    $penerimaanIds = (clone $query)->pluck('id')->all();
                    $konfQuery = KonfirmasiMuzaki::whereIn('penerimaan_id', $penerimaanIds);
                    foreach ((clone $konfQuery)->pluck('file_kuitansi')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $konfQuery->delete();
                }

                if ($resource === 'pendistribusian') {
                    $distIds = (clone $query)->pluck('id')->all();
                    $lampiran = ArsipLampiranFile::whereIn('parent_type', ['pendistribusian', 'spj_word_distribusi', 'word_pendistribusian'])
                        ->whereIn('parent_id', $distIds);
                    foreach ((clone $lampiran)->pluck('file_path')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $lampiran->delete();
                }

                if ($resource === 'pendayagunaan') {
                    $dayaIds = (clone $query)->pluck('id')->all();
                    $lampiran = ArsipLampiranFile::whereIn('parent_type', ['pendayagunaan', 'spj_word_dayaguna', 'word_pendayagunaan'])
                        ->whereIn('parent_id', $dayaIds);
                    foreach ((clone $lampiran)->pluck('file_path')->filter() as $p) {
                        $filesToDelete[] = $p;
                    }
                    $lampiran->delete();
                }

                $query->delete();

                $pathsToPurge = $filesToDelete;
                DB::afterCommit(static function () use ($pathsToPurge): void {
                    foreach ($pathsToPurge as $filePath) {
                        ArsipFileController::delete($filePath);
                    }
                });
            });

            ActivityLog::record(
                'delete',
                $bidang === 'admin' ? 'admin' : "bidang_{$bidang}",
                'ALL',
                "Menghapus seluruh ({$count}) data pada {$label}."
            );

            return back()->with('success', "Seluruh data {$label} ({$count} data) berhasil dihapus.");
        }

        return back()->with('error', 'Aksi penghapusan tidak valid.');
    }
}
