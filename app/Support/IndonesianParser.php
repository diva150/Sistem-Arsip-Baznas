<?php

namespace App\Support;

class IndonesianParser
{
    private const BULAN_INDO = [
        'januari'   => 1, 'jan' => 1,
        'februari'  => 2, 'feb' => 2,
        'maret'     => 3, 'mar' => 3,
        'april'     => 4, 'apr' => 4,
        'mei'       => 5, 'may' => 5,
        'juni'      => 6, 'jun' => 6,
        'juli'      => 7, 'jul' => 7,
        'agustus'   => 8, 'agu' => 8, 'agt' => 8, 'aug' => 8,
        'september' => 9, 'sep' => 9,
        'oktober'   => 10, 'okt' => 10, 'oct' => 10,
        'november'  => 11, 'nov' => 11,
        'desember'  => 12, 'des' => 12, 'dec' => 12,
    ];

    /**
     * Parse angka Rupiah / berat / liter format Indonesia maupun internasional ke float.
     */
    public static function number(mixed $value): float
    {
        if ($value === null) {
            return 0.0;
        }
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $s = trim((string) $value);
        if ($s === '' || $s === '-' || str_starts_with($s, '#')) {
            return 0.0;
        }

        $s = preg_replace('/,-$/', '', $s);
        $s = str_ireplace(['rp.', 'rp', 'kg', 'liter', 'lter', 'ltr', 'jiwa', ' '], '', $s);
        $s = preg_replace('/[^0-9,.\-]/', '', $s);
        if ($s === '' || $s === '-') {
            return 0.0;
        }

        if (preg_match('/^-?\d{1,3}(\.\d{3})+(,\d+)?$/', $s)) {
            return (float) str_replace(',', '.', str_replace('.', '', $s));
        }

        if (preg_match('/^-?\d{1,3}(,\d{3})+(\.\d+)?$/', $s)) {
            return (float) str_replace(',', '', $s);
        }

        if (str_contains($s, ',') && str_contains($s, '.')) {
            if (strrpos($s, ',') > strrpos($s, '.')) {
                return (float) str_replace(',', '.', str_replace('.', '', $s));
            }

            return (float) str_replace(',', '', $s);
        }

        if (str_contains($s, ',')) {
            return substr_count($s, ',') === 1
                ? (float) str_replace(',', '.', $s)
                : (float) str_replace(',', '', $s);
        }

        if (substr_count($s, '.') > 1) {
            return (float) str_replace('.', '', $s);
        }

        return (float) $s;
    }

    /**
     * Parse tanggal dari serial Excel, format Indonesia, ISO, maupun teks bulan Indonesia ke YYYY-MM-DD.
     */
    public static function date(mixed $value, ?int $defaultYear = null): ?string
    {
        if ($value === null) {
            return null;
        }

        $str = trim((string) $value);
        if ($str === '' || $str === '-') {
            return null;
        }

        // Serial tanggal Excel (basis 1900)
        if (is_numeric($str)) {
            $serial = (float) $str;
            if ($serial > 20000 && $serial < 80000) {
                return gmdate('Y-m-d', (int) round(($serial - 25569) * 86400));
            }

            return null;
        }

        // ISO: YYYY-MM-DD (dengan atau tanpa jam)
        if (preg_match('/^(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})(?:\s+\d{1,2}:\d{2}(?::\d{2})?)?$/', $str, $m)) {
            return self::formatValidDate((int) $m[1], (int) $m[2], (int) $m[3]);
        }

        // Indonesia: DD/MM/YYYY atau DD-MM-YY
        if (preg_match('/^(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{2,4})$/', $str, $m)) {
            $year = (int) $m[3];
            if ($year < 100) {
                $year += 2000;
            }

            return self::formatValidDate($year, (int) $m[2], (int) $m[1]);
        }

        // Nama bulan bahasa Indonesia / Inggris (mis. "19 November 2026" atau "19 Nov")
        $low = mb_strtolower($str);
        foreach (self::BULAN_INDO as $name => $month) {
            if (preg_match('/\b' . preg_quote($name, '/') . '\b/u', $low)) {
                preg_match_all('/\d+/', $str, $digits);
                $nums = $digits[0] ?? [];
                $day = isset($nums[0]) ? (int) $nums[0] : 1;
                $year = isset($nums[1]) ? (int) $nums[1] : ($defaultYear ?? (int) date('Y'));
                if ($day > 31 && $year <= 31) {
                    [$day, $year] = [$year, $day];
                }
                if ($year < 100) {
                    $year += 2000;
                }

                return self::formatValidDate($year, $month, min(31, max(1, $day)));
            }
        }

        $ts = strtotime($str);

        return $ts !== false ? date('Y-m-d', $ts) : null;
    }

    private static function formatValidDate(int $year, int $month, int $day): ?string
    {
        return checkdate($month, $day, $year)
            ? sprintf('%04d-%02d-%02d', $year, $month, $day)
            : null;
    }
}
