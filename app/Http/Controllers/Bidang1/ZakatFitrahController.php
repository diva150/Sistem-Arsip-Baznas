<?php

namespace App\Http\Controllers\Bidang1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PenerimaanZakatFitrah;
use App\Models\Muzaki;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ZakatFitrahController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $jenisSumber = $request->get('jenis_sumber');

        $query = PenerimaanZakatFitrah::with('creator')->where('tahun_masehi', $tahun);

        if ($jenisSumber && in_array($jenisSumber, ['perorangan', 'kelurahan', 'opd'])) {
            $query->where('jenis_sumber', $jenisSumber);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nama_upz_muzaki', 'like', "%{$s}%")
                  ->orWhere('lokasi', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $fitrahs = $query->latest('tanggal')->paginate(15)->withQueryString();

        $totalJiwa = (int) (clone $query)->sum('jumlah_jiwa');
        $totalUang = (float) (clone $query)->sum('nominal_uang');
        $totalBeras = (float) (clone $query)->sum('jumlah_beras_kg');

        // Rekap per jenis sumber (untuk tab counter)
        $baseQuery = PenerimaanZakatFitrah::where('tahun_masehi', $tahun);
        $countPerorangan = (clone $baseQuery)->where('jenis_sumber', 'perorangan')->count();
        $countKelurahan  = (clone $baseQuery)->where('jenis_sumber', 'kelurahan')->count();
        $countOpd        = (clone $baseQuery)->where('jenis_sumber', 'opd')->count();

        return view('bidang1.fitrah.index', compact(
            'fitrahs', 'tahun', 'jenisSumber',
            'totalJiwa', 'totalUang', 'totalBeras',
            'countPerorangan', 'countKelurahan', 'countOpd'
        ));
    }

    public function create()
    {
        return view('bidang1.fitrah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'tahun_masehi' => 'required|integer|min:2020|max:2035',
            'tahun_hijriah' => 'nullable|string|max:20',
            'nama_upz_muzaki' => 'required|string|max:255',
            'jenis_sumber' => 'required|in:perorangan,kelurahan,opd',
            'lokasi' => 'nullable|string|max:255',
            'jumlah_jiwa' => 'required|integer|min:1',
            'bentuk_zakat' => 'required|in:uang,beras,keduanya',
            'nominal_uang' => 'required|numeric|min:0',
            'jumlah_beras_kg' => 'required|numeric|min:0',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'keterangan' => 'nullable|string',
        ]);

        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'FITRAH_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang1/fitrah', $filename, 'public');
        }

        $fitrah = PenerimaanZakatFitrah::create($data);
        $this->syncToMuzaki($fitrah);

        ActivityLog::record(
            'create',
            'bidang_1',
            (string) $fitrah->id,
            "Mencatat arsip zakat fitrah {$fitrah->nama_upz_muzaki} ({$fitrah->jumlah_jiwa} jiwa, Rp " . number_format($fitrah->nominal_uang, 0, ',', '.') . ", {$fitrah->jumlah_beras_kg} kg)"
        );

        return redirect()->route('bidang1.fitrah.index')->with('success', 'Arsip penerimaan zakat fitrah berhasil disimpan.');
    }

    public function edit(PenerimaanZakatFitrah $fitrah)
    {
        return view('bidang1.fitrah.edit', compact('fitrah'));
    }

    public function update(Request $request, PenerimaanZakatFitrah $fitrah)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'tahun_masehi' => 'required|integer|min:2020|max:2035',
            'tahun_hijriah' => 'nullable|string|max:20',
            'nama_upz_muzaki' => 'required|string|max:255',
            'jenis_sumber' => 'required|in:perorangan,kelurahan,opd',
            'lokasi' => 'nullable|string|max:255',
            'jumlah_jiwa' => 'required|integer|min:1',
            'bentuk_zakat' => 'required|in:uang,beras,keduanya',
            'nominal_uang' => 'required|numeric|min:0',
            'jumlah_beras_kg' => 'required|numeric|min:0',
            'file_bukti' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('file_bukti')) {
            if ($fitrah->file_bukti && Storage::disk('public')->exists($fitrah->file_bukti)) {
                Storage::disk('public')->delete($fitrah->file_bukti);
            }
            $file = $request->file('file_bukti');
            $filename = 'FITRAH_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $data['file_bukti'] = $file->storeAs('arsip/bidang1/fitrah', $filename, 'public');
        }

        $fitrah->update($data);
        $this->syncToMuzaki($fitrah);

        ActivityLog::record(
            'update',
            'bidang_1',
            (string) $fitrah->id,
            "Memperbarui arsip zakat fitrah {$fitrah->nama_upz_muzaki}"
        );

        return redirect()->route('bidang1.fitrah.index')->with('success', 'Arsip zakat fitrah berhasil diperbarui.');
    }

    public function destroy(PenerimaanZakatFitrah $fitrah)
    {
        $nama = $fitrah->nama_upz_muzaki;

        if ($fitrah->file_bukti && Storage::disk('public')->exists($fitrah->file_bukti)) {
            Storage::disk('public')->delete($fitrah->file_bukti);
        }

        $fitrah->delete();

        ActivityLog::record('delete', 'bidang_1', (string) $fitrah->id, "Menghapus arsip zakat fitrah {$nama}");

        return redirect()->route('bidang1.fitrah.index')->with('success', 'Arsip zakat fitrah berhasil dihapus.');
    }

    /**
     * Impor fleksibel file Excel/CSV Zakat Fitrah
     * Mendukung format resmi BAZNAS (multi-row header, KOP, OPD/Kelurahan/Perorangan, beras & uang)
     * dan format data master pembayar zakat fitrah.
     */
    public function importFlexible(Request $request)
    {
        abort_unless(auth()->user()->is_active && auth()->user()->canEditBidang('1'), 403);

        $request->validate(['excel' => 'required|file|max:10240']);
        $ext = strtolower($request->file('excel')->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'], true)) {
            throw ValidationException::withMessages(['excel' => 'Format berkas harus berupa .xlsx, .xls, atau .csv.']);
        }

        try {
            $rows = Xlsx::read($request->file('excel')->getRealPath());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['excel' => $exception->getMessage()]);
        }

        if (empty($rows)) {
            throw ValidationException::withMessages(['excel' => 'Berkas Excel kosong atau tidak terbaca.']);
        }

        $records = $this->parseFitrahRows($rows, (int) auth()->id());

        if (empty($records)) {
            throw ValidationException::withMessages([
                'excel' => 'Tidak ditemukan baris transaksi zakat fitrah yang valid di dalam berkas. Pastikan berkas memiliki kolom Nama / Muzaki dan nominal atau jumlah jiwa.'
            ]);
        }

        DB::transaction(function () use ($records) {
            foreach ($records as $item) {
                $fitrah = PenerimaanZakatFitrah::create($item);
                $this->syncToMuzaki($fitrah);
            }
        });

        $count = count($records);
        ActivityLog::record(
            'import',
            'bidang_1',
            'EXCEL_FITRAH',
            "Mengimpor {$count} data arsip zakat fitrah secara fleksibel."
        );

        return redirect()->route('bidang1.fitrah.index')->with('success', "Berhasil mengimpor {$count} data arsip zakat fitrah.");
    }

    /**
     * Parsing baris-baris spreadsheet zakat fitrah secara cerdas
     */
    public function parseFitrahRows(array $rows, int $userId): array
    {
        $cleanNumber = function ($val): float {
            if ($val === null || $val === '' || $val === '-' || $val === '#VALUE!') {
                return 0.0;
            }
            $s = trim((string) $val);
            $s = str_ireplace(['rp', ' ', 'kg', 'lter', 'liter'], '', $s);
            if (str_contains($s, ',') && str_contains($s, '.')) {
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            } elseif (str_contains($s, ',')) {
                $s = str_replace(',', '.', $s);
            }
            return (float) (preg_replace('/[^0-9.-]/', '', $s) ?: 0.0);
        };

        $parseDate = function ($val, int $defaultYear): string {
            if ($val === null || $val === '') {
                return sprintf('%04d-01-01', $defaultYear);
            }
            $val = trim((string) $val);
            if (is_numeric($val) && (float)$val > 30000 && (float)$val < 60000) {
                return date('Y-m-d', (int) round(((float)$val - 25569) * 86400));
            }
            if (preg_match('/^(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})$/', $val, $m)) {
                return sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
            }
            if (preg_match('/^(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{4})$/', $val, $m)) {
                return sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]);
            }
            $bulanIndo = [
                'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
                'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
                'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
                'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'jun' => 6,
                'jul' => 7, 'agu' => 8, 'sep' => 9, 'okt' => 10, 'nov' => 11, 'des' => 12,
            ];
            $low = strtolower($val);
            foreach ($bulanIndo as $bName => $bNum) {
                if (str_contains($low, $bName)) {
                    preg_match_all('/\d+/', $val, $digits);
                    $nums = $digits[0] ?? [];
                    $d = isset($nums[0]) ? (int)$nums[0] : 1;
                    $y = isset($nums[1]) ? (int)$nums[1] : $defaultYear;
                    if ($d > 31 && $y <= 31) { [$d, $y] = [$y, $d]; }
                    if ($y < 100) $y += 2000;
                    return sprintf('%04d-%02d-%02d', $y, $bNum, min(31, max(1, $d)));
                }
            }
            $time = strtotime($val);
            return $time ? date('Y-m-d', $time) : sprintf('%04d-01-01', $defaultYear);
        };

        // 1. Deteksi Tahun Hijriah dan Masehi dari teks kop/header
        $tahunHijriah = '1447';
        $tahunMasehi = (int) date('Y');
        foreach (array_slice($rows, 0, 10) as $r) {
            $str = implode(' ', array_map('strval', $r));
            if (preg_match('/RAMADHAN\s*(\d{4})\s*H/i', $str, $m)) {
                $tahunHijriah = $m[1];
            } elseif (preg_match('/(\d{4})\s*H/i', $str, $m)) {
                $tahunHijriah = $m[1];
            }
            if (preg_match('/TAHUN\s*(\d{4})/i', $str, $m)) {
                $tahunMasehi = (int) $m[1];
            }
        }

        // 2. Temukan baris header kolom
        $headerRowIndex = null;
        for ($i = 0; $i < min(25, count($rows)); $i++) {
            $rowClean = array_map(fn($v) => strtolower(trim((string)$v)), $rows[$i]);
            foreach ($rowClean as $val) {
                if (preg_match('/(nama muzakki|nama muzaki|atas nama|nama upz)/', $val)) {
                    $headerRowIndex = $i;
                    break 2;
                }
            }
        }

        if ($headerRowIndex === null) {
            for ($i = 0; $i < min(25, count($rows)); $i++) {
                $rowStr = implode(' ', array_map('strtolower', array_map('trim', $rows[$i])));
                if (str_contains($rowStr, 'nama') && (str_contains($rowStr, 'jiwa') || str_contains($rowStr, 'zakat') || str_contains($rowStr, 'uang') || str_contains($rowStr, 'beras'))) {
                    $headerRowIndex = $i;
                    break;
                }
            }
        }

        if ($headerRowIndex === null) {
            return [];
        }

        // Gabungkan sub-header bertingkat (hingga 3 baris) menjadi composite headers
        $maxCols = max(array_map('count', array_slice($rows, $headerRowIndex, 3)));
        $compositeHeaders = [];
        for ($c = 0; $c < $maxCols; $c++) {
            $p1 = $rows[$headerRowIndex][$c] ?? '';
            $p2 = $rows[$headerRowIndex + 1][$c] ?? '';
            $p3 = $rows[$headerRowIndex + 2][$c] ?? '';
            $compositeHeaders[$c] = strtolower(trim(preg_replace('/\s+/', ' ', "$p1 $p2 $p3")));
        }

        // Tentukan baris data pertama (lewati baris subheader seperti 'tunai', 'transfer', dsb)
        $dataStartIndex = $headerRowIndex + 1;
        for ($offset = 1; $offset <= 3; $offset++) {
            $checkIdx = $headerRowIndex + $offset;
            if (!isset($rows[$checkIdx])) break;
            $rowStr = strtolower(implode(' ', array_map('strval', $rows[$checkIdx])));
            if (preg_match('/(tunai|transfer|kelurahan|perorangan|hak amil|beras \(kg\)|jumlah \(rp\))/i', $rowStr)) {
                $dataStartIndex = $checkIdx + 1;
            }
        }

        // Petakan indeks kolom
        $colMap = [
            'nama' => null,
            'tanggal' => null,
            'jiwa' => null,
            'opd_tunai' => null,
            'kelurahan_tunai' => null,
            'perorangan_tunai' => null,
            'transfer' => null,
            'jumlah_rp' => null,
            'beras_kg' => null,
            'alamat' => null,
            'ket' => null,
        ];

        foreach ($compositeHeaders as $c => $hdr) {
            if ($colMap['nama'] === null && preg_match('/(nama muzakki|nama muzaki|atas nama)/', $hdr)) {
                $colMap['nama'] = $c;
            } elseif ($colMap['nama'] === null && preg_match('/(^nama$|^nama upz$|^uraian$)/', $hdr)) {
                $colMap['nama'] = $c;
            }

            if ($colMap['tanggal'] === null && preg_match('/(tanggal|tgl)/', $hdr)) {
                $colMap['tanggal'] = $c;
            }

            if ($colMap['jiwa'] === null && preg_match('/(jumlah jiwa|jiwa)/', $hdr)) {
                $colMap['jiwa'] = $c;
            }

            if (preg_match('/opd.*tunai/', $hdr) || preg_match('/tunai.*opd/', $hdr)) {
                $colMap['opd_tunai'] = $c;
            }

            if (preg_match('/kelurahan.*tunai/', $hdr) || preg_match('/tunai.*kelurahan/', $hdr)) {
                $colMap['kelurahan_tunai'] = $c;
            }

            if (preg_match('/perorang.*tunai/', $hdr) || preg_match('/tunai.*perorang/', $hdr) || preg_match('/individu.*tunai/', $hdr)) {
                $colMap['perorangan_tunai'] = $c;
            }

            if (preg_match('/transfer/', $hdr)) {
                $colMap['transfer'] = $c;
            }

            if (preg_match('/jumlah \(rp\)/', $hdr) || preg_match('/total \(rp\)/', $hdr) || preg_match('/jumlah zakat/', $hdr)) {
                $colMap['jumlah_rp'] = $c;
            }

            if (preg_match('/(alamat|lokasi)/', $hdr)) {
                $colMap['alamat'] = $c;
            }

            if (preg_match('/(keterangan|ket)/', $hdr)) {
                $colMap['ket'] = $c;
            }
        }

        // Penanganan kolom beras (kg)
        if ($colMap['jumlah_rp'] !== null && isset($compositeHeaders[$colMap['jumlah_rp'] + 1]) && str_contains($compositeHeaders[$colMap['jumlah_rp'] + 1], 'beras')) {
            $colMap['beras_kg'] = $colMap['jumlah_rp'] + 1;
        } else {
            foreach ($compositeHeaders as $c => $hdr) {
                if (preg_match('/beras \(kg\)/', $hdr) || preg_match('/beras/', $hdr)) {
                    $colMap['beras_kg'] = $c;
                    break;
                }
            }
        }

        $parsed = [];
        for ($i = $dataStartIndex; $i < count($rows); $i++) {
            $r = $rows[$i];
            if (empty(array_filter($r, fn($v) => trim((string)$v) !== ''))) {
                continue;
            }

            $c0 = trim((string)($r[0] ?? ''));
            $cNama = trim((string)($r[$colMap['nama'] ?? 4] ?? ''));
            $lineText = implode(' ', array_map('strval', $r));

            // Abaikan baris ringkasan, kop tanda tangan, atau catatan footer
            if (preg_match('/^(JUMLAH|TOTAL|GRAND TOTAL|Mengetahui|Menyetujui|Yang Membuat|HAK AMIL)/i', $c0)) {
                continue;
            }
            if (preg_match('/(TOTAL PENGUMPULAN|HAK AMIL UPZ|JUMLAH SETELAH)/i', $lineText)) {
                continue;
            }
            if ($cNama === '' && $c0 === '') {
                continue;
            }
            if ($cNama === '' && preg_match('/^\d+$/', $c0) && isset($r[4]) && trim((string)$r[4]) !== '') {
                $cNama = trim((string)$r[4]);
            }
            if ($cNama === '') {
                continue;
            }

            // Tanggal
            $rawTgl = trim((string)($r[$colMap['tanggal'] ?? 1] ?? ''));
            $tgl = $parseDate($rawTgl, $tahunMasehi);
            $itemYear = (int) substr($tgl, 0, 4) ?: $tahunMasehi;

            // Jumlah Jiwa
            $rawJiwa = trim((string)($r[$colMap['jiwa'] ?? 5] ?? ''));
            $jiwa = (int) preg_replace('/[^\d]/', '', $rawJiwa) ?: 1;

            // Nominal
            $opdTunai = $cleanNumber($r[$colMap['opd_tunai'] ?? -1] ?? 0);
            $kelTunai = $cleanNumber($r[$colMap['kelurahan_tunai'] ?? -1] ?? 0);
            $perTunai = $cleanNumber($r[$colMap['perorangan_tunai'] ?? -1] ?? 0);
            $transfer = $cleanNumber($r[$colMap['transfer'] ?? -1] ?? 0);
            $totalRp = $cleanNumber($r[$colMap['jumlah_rp'] ?? -1] ?? 0);
            $berasKg = $cleanNumber($r[$colMap['beras_kg'] ?? -1] ?? 0);

            // Ekstrak info beras jika ada di kolom KET (misal "5 KG BERAS", "10 kg beras", "17,5 LTER")
            $ketText = trim((string)($r[$colMap['ket'] ?? -1] ?? ''));
            if ($berasKg == 0 && preg_match('/([\d,.]+)\s*(?:kg|liter|lter)\s*beras/i', $ketText, $km)) {
                $berasKg = $cleanNumber($km[1]);
            } elseif ($berasKg == 0 && preg_match('/([\d,.]+)\s*(?:kg|liter|lter)/i', $ketText, $km)) {
                $berasKg = $cleanNumber($km[1]);
            }

            if ($totalRp == 0 && ($opdTunai > 0 || $kelTunai > 0 || $perTunai > 0 || $transfer > 0)) {
                $totalRp = $opdTunai + $kelTunai + $perTunai + $transfer;
            }

            // Deteksi jenis sumber secara cerdas
            if ($opdTunai > 0 || preg_match('/(smp|sd|sma|smk|kemenag|kantor|dinas|lapas|badan|instansi|negeri)/i', $cNama)) {
                $jenisSumber = 'opd';
            } elseif ($kelTunai > 0 || preg_match('/(kelurahan|kel\.|desa)/i', $cNama)) {
                $jenisSumber = 'kelurahan';
            } else {
                $jenisSumber = 'perorangan';
            }

            // Bentuk zakat
            if ($totalRp > 0 && $berasKg > 0) {
                $bentuk = 'keduanya';
            } elseif ($totalRp > 0) {
                $bentuk = 'uang';
            } elseif ($berasKg > 0) {
                $bentuk = 'beras';
            } else {
                $bentuk = 'uang';
            }

            $lokasi = trim((string)($r[$colMap['alamat'] ?? -1] ?? ''));
            if ($lokasi === '') {
                if ($jenisSumber === 'kelurahan' || $jenisSumber === 'opd') {
                    $lokasi = $cNama;
                }
            }

            $noBukti = trim((string)($r[2] ?? ''));
            $keterangan = "Diimpor dari Laporan Excel Zakat Fitrah Ramadhan {$tahunHijriah} H" . ($noBukti ? " (No: {$noBukti})" : "");
            if ($ketText) {
                $keterangan .= " - " . $ketText;
            }

            $parsed[] = [
                'tanggal' => $tgl,
                'tahun_masehi' => $itemYear,
                'tahun_hijriah' => $tahunHijriah,
                'nama_upz_muzaki' => $cNama,
                'jenis_sumber' => $jenisSumber,
                'lokasi' => $lokasi ?: null,
                'jumlah_jiwa' => $jiwa,
                'bentuk_zakat' => $bentuk,
                'nominal_uang' => $totalRp,
                'jumlah_beras_kg' => $berasKg,
                'keterangan' => $keterangan,
                'created_by' => $userId,
            ];
        }

        return $parsed;
    }

    /**
     * Sinkronisasi data zakat fitrah ke Master Muzaki
     */
    public function syncToMuzaki(PenerimaanZakatFitrah $fitrah): void
    {
        $name = trim((string)$fitrah->nama_upz_muzaki);
        if ($name === '' || is_numeric($name)) return;

        $muzaki = Muzaki::firstOrNew(['name' => $name]);
        $muzaki->type = $fitrah->jenis_sumber === 'opd' ? 'opd' : 'individu';
        $muzaki->kegiatan_rkat = 'zakat_fitrah';
        $muzaki->via = (float)$fitrah->nominal_uang > 0 ? 'tunai' : 'tunai';
        if ((float)$fitrah->nominal_uang > 0) {
            $muzaki->nominal_terakhir = (float) $fitrah->nominal_uang;
        }
        $muzaki->sumber_data = 'zakat_fitrah';
        $muzaki->keterangan = $fitrah->keterangan ?: "Zakat Fitrah " . ($fitrah->tahun_hijriah ?: 'Ramadhan');
        $muzaki->address = $muzaki->address ?: ($fitrah->lokasi ?: 'Kota Gorontalo');
        $muzaki->save();
    }
}
