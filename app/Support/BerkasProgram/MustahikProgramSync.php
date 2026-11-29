<?php

namespace App\Support\BerkasProgram;

use App\Models\ArsipDataMaster;
use App\Models\ArsipDataMasterBaris;
use App\Models\ArsipPendayagunaan;
use App\Models\ArsipPendistribusian;
use App\Support\IndonesianParser;
use Illuminate\Support\Facades\DB;

class MustahikProgramSync
{
    public static function detectNameColumn(array $kolom): ?string
    {
        if (empty($kolom)) {
            return null;
        }

        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (preg_match('/(nama\s*lengkap|nama\s*mustahik|nama\s*penerima|nama\s*pemohon|penerima\s*manfaat|mustahik)/i', $lower)) {
                return (string) $col;
            }
        }

        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (str_contains($lower, 'nama') && !preg_match('/(program|kegiatan|barang|bahan|bank|usaha|lembaga\s*pengusul|tabel|instansi|opd)/i', $lower)) {
                return (string) $col;
            }
        }

        foreach ($kolom as $col) {
            $lower = mb_strtolower(trim((string) $col));
            if (!preg_match('/^(no|no\.|nomor|id|nik|kode|tanggal|tgl|alamat|lokasi|kelurahan|kecamatan|rt|rw|hp|telepon|telp|wa|nominal|jumlah|total|anggaran|rp|status|ket|keterangan|asnaf)$/i', $lower)) {
                return (string) $col;
            }
        }

        return (string) ($kolom[0] ?? null);
    }

    public static function isValidMustahikName(string $name): bool
    {
        if ($name === '' || $name === '-' || strlen($name) < 2) {
            return false;
        }
        if (is_numeric(str_replace(['.', ',', '-', ' '], '', $name))) {
            return false;
        }
        $lower = mb_strtolower($name);

        return !in_array($lower, ['nama', 'nama lengkap', 'nama mustahik', 'nama penerima', 'penerima manfaat', 'mustahik', 'jumlah', 'total', 'sub total', 'grand total', 'no', 'nik', 'alamat'], true);
    }

    public static function getMustahikSourceTables(?string $programKey = null)
    {
        $targetScope = ProgramCatalog::isDistribusiProgram($programKey) ? 'pendistribusian' : 'pendayagunaan';

        return ArsipDataMaster::where('scope', $targetScope)
            ->orderByDesc('id')
            ->get();
    }

    public static function extractMustahikWithMeta(?string $programKey = null, ?int $specificSourceTableId = null): array
    {
        $program = $programKey ? ProgramCatalog::findProgram($programKey) : null;
        $keywords = $program['keywords'] ?? [];
        $isDistribusi = ProgramCatalog::isDistribusiProgram($programKey);

        $matchedItems = [];
        $fallbackItems = [];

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

        // A. Tabel fleksibel sumber sesuai modul (pendistribusian vs pendayagunaan)
        $targetScope = $isDistribusi ? 'pendistribusian' : 'pendayagunaan';
        $sourceTables = ArsipDataMaster::where('scope', $targetScope)
            ->orderByDesc('id')
            ->get();

        foreach ($sourceTables as $srcTable) {
            $nameCol = self::detectNameColumn($srcTable->kolom ?? []);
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
                    $rowJsonLower = mb_strtolower((string) json_encode($b->data));
                    foreach ($keywords as $kw) {
                        if (str_contains($rowJsonLower, mb_strtolower($kw))) {
                            $matchedItems[] = $item;
                            break;
                        }
                    }
                }
            }
        }

        // B. Form Input Pendistribusian atau Pendayagunaan
        if ($isDistribusi) {
            foreach (ArsipPendistribusian::orderBy('id', 'asc')->get() as $pds) {
                $rawName = trim((string) $pds->nama_penerima_kelompok);
                if (!self::isValidMustahikName($rawName)) {
                    continue;
                }

                $item = [
                    'name' => $rawName,
                    'meta' => [
                        'sub_kategori'     => $pds->sub_kategori,
                        'nama_bencana'     => $pds->nama_bencana,
                        'program_manual'   => $pds->program_manual,
                        'asal_proposal'    => $pds->asal_proposal,
                        'tanggal_kegiatan' => $pds->tanggal_kegiatan?->format('d/m/Y'),
                        'nomor_arsip'      => $pds->nomor_arsip,
                    ],
                ];
                $fallbackItems[] = $item;

                $match = false;
                $isRlhbRecord = $pds->isRlhb();

                if ($programKey === 'rlhb') {
                    $match = $isRlhbRecord;
                } elseif ($programKey === 'bantuan_bencana') {
                    $match = !$isRlhbRecord && ($pds->sub_kategori === 'kemanusiaan_bencana' || !empty($pds->nama_bencana));
                } elseif ($programKey === 'bantuan_paket_logistik') {
                    $match = $pds->sub_kategori === 'paket_logistik' || !empty($pds->program_manual);
                } elseif ($programKey === 'dakwah_advokasi') {
                    $match = $pds->sub_kategori === 'dakwah_advokasi' || $pds->program_rkat === 'dakwah_advokasi';
                } elseif ($programKey === 'kesehatan_distribusi') {
                    $match = $pds->sub_kategori === 'kesehatan_darurat' || $pds->program_rkat === 'kesehatan';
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

            if (in_array($programKey, ['bantuan_bencana', 'bantuan_paket_logistik', 'rlhb', 'dakwah_advokasi', 'kesehatan_distribusi'], true)) {
                return self::uniqueMustahikItems($matchedItems);
            }
        } else {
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

                $progTextLower = mb_strtolower($pdy->nama_program . ' ' . $pdy->jenis_bantuan . ' ' . $pdy->sub_kategori . ' ' . ($pdy->catatan ?? ''));
                foreach ($keywords as $kw) {
                    if (str_contains($progTextLower, mb_strtolower($kw))) {
                        $matchedItems[] = $item;
                        break;
                    }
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

    public static function extractMustahikNames(?string $programKey = null, ?int $specificSourceTableId = null): array
    {
        $items = self::extractMustahikWithMeta($programKey, $specificSourceTableId);

        return array_values(array_unique(array_column($items, 'name')));
    }

    public static function extractNameFromArbitraryRow(ArsipDataMaster $table, ArsipDataMasterBaris $baris): string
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

    public static function buildRowData(
        string $namaMustahik,
        float $danaDianggarkan = 0,
        array $itemsBahan = [],
        string $catatanAnggaran = '',
        array $extraMeta = []
    ): array {
        $totalHarga = 0.0;
        $cleanItems = [];
        $summaryParts = [];

        foreach ($itemsBahan as $item) {
            $namaBahan = trim((string) ($item['nama_bahan'] ?? ''));
            $harga = max(0.0, IndonesianParser::number($item['harga'] ?? 0));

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
            '_has_rincian'                       => !empty($cleanItems) || $danaDianggarkan > 0,
            '_extra_meta'                        => $extraMeta,
        ];
    }

    public static function ensureAndSyncMustahikTables(array $program): void
    {
        $scope = ProgramCatalog::scopeFor($program['key']);
        $programUpper = mb_strtoupper($program['short_name']);
        $userId = auth()->id();

        DB::transaction(function () use ($program, $scope, $programUpper, $userId) {
            $existingTables = ArsipDataMaster::where('scope', $scope)->lockForUpdate()->orderBy('id', 'asc')->get();

            foreach ($existingTables as $oldTbl) {
                $cols = $oldTbl->kolom ?? [];
                if (in_array('Kode Item', $cols, true) || in_array('Kode Syarat', $cols, true)) {
                    $oldTbl->baris()->delete();
                    $oldTbl->delete();
                }
            }

            $existingTables = ArsipDataMaster::where('scope', $scope)->orderBy('id', 'asc')->get();

            if ($existingTables->isEmpty()) {
                $mainTable = ArsipDataMaster::create([
                    'nama_tabel'         => 'DAFTAR MUSTAHIK & RINCIAN HARGA BAHAN - ' . $programUpper,
                    'deskripsi'          => 'Daftar nama lengkap mustahik (diambil dari Arsip Data Mustahik) beserta Daftar Rincian Harga Bahan, Total Otomatis, dan Rincian Dana yang Dianggarkan pada ' . $program['name'],
                    'kolom'              => ProgramCatalog::STANDARD_COLUMNS,
                    'bidang'             => '2',
                    'scope'              => $scope,
                    'is_mustahik_source' => false,
                    'jumlah_baris'       => 0,
                    'created_by'         => $userId,
                ]);

                $syaratTable = ArsipDataMaster::create([
                    'nama_tabel'         => 'FORMULIR PERSYARATAN PENERIMA MANFAAT - ' . $programUpper,
                    'deskripsi'          => 'Daftar nama lengkap mustahik beserta rincian bahan dan kelengkapan formulir persyaratan penerima manfaat ' . $program['name'],
                    'kolom'              => ProgramCatalog::STANDARD_COLUMNS,
                    'bidang'             => '2',
                    'scope'              => $scope,
                    'is_mustahik_source' => false,
                    'jumlah_baris'       => 0,
                    'created_by'         => $userId,
                ]);

                $existingTables = collect([$mainTable, $syaratTable]);
            }

            $mustahikData = self::extractMustahikWithMeta($program['key']);
            $mustahikNames = array_values(array_unique(array_column($mustahikData, 'name')));
            $mustahikMetaMap = [];
            foreach ($mustahikData as $mItem) {
                $mustahikMetaMap[mb_strtolower(trim($mItem['name']))] = $mItem['meta'] ?? [];
            }

            foreach ($existingTables as $tbl) {
                $cols = $tbl->kolom ?? [];
                if (!in_array('Nama Lengkap Mustahik', $cols, true)) {
                    continue;
                }

                $existingRows = $tbl->baris()->get();
                $hasAnyCustomDetail = $existingRows->contains(fn ($b) => !empty($b->data['_items_bahan']) || ((float) ($b->data['_dana_dianggarkan'] ?? 0)) > 0);

                if (!$hasAnyCustomDetail && $existingRows->isNotEmpty() && !empty($mustahikNames)) {
                    $allowedNamesLower = array_map(fn ($n) => mb_strtolower(trim($n)), $mustahikNames);
                    $hasWrongModuleRows = $existingRows->contains(function ($r) use ($allowedNamesLower) {
                        $rName = mb_strtolower(trim((string) ($r->data['Nama Lengkap Mustahik'] ?? '')));

                        return !in_array($rName, $allowedNamesLower, true);
                    });

                    if ($hasWrongModuleRows) {
                        $tbl->baris()->delete();
                        $existingRows = collect();
                    }
                }

                $existingNamesLower = $existingRows
                    ->map(fn ($b) => mb_strtolower(trim((string) ($b->data['Nama Lengkap Mustahik'] ?? ''))))
                    ->filter()
                    ->all();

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
                        $existingBaris = $existingRows->first(fn ($b) => mb_strtolower(trim((string) ($b->data['Nama Lengkap Mustahik'] ?? ''))) === $mLower);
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
        });
    }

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
}
