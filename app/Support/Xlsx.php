<?php

namespace App\Support;

use DOMDocument;
use DOMXPath;
use RuntimeException;
use ZipArchive;

class Xlsx
{
    public static function write(array $headers, iterable $rows, string $path): void
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat berkas Excel.');
        }
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');

        $xml = '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach (array_merge([$headers], is_array($rows) ? $rows : iterator_to_array($rows)) as $index => $row) {
            $xml .= '<row r="'.($index + 1).'">';
            foreach (array_values($row) as $value) {
                $xml .= is_int($value) || is_float($value)
                    ? '<c><v>'.$value.'</v></c>'
                    : '<c t="inlineStr"><is><t xml:space="preserve">'.htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8').'</t></is></c>';
            }
            $xml .= '</row>';
        }
        $zip->addFromString('xl/worksheets/sheet1.xml', $xml.'</sheetData></worksheet>');
        $zip->close();
    }

    public static function download(string $filename, array $headers, iterable $rows)
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx_');
        if ($path === false) {
            throw new RuntimeException('Gagal membuat berkas sementara Excel.');
        }
        self::write($headers, $rows, $path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Membaca berkas spreadsheet secara fleksibel & universal:
     * 1. Berkas .xlsx modern (OpenXML via ZipArchive)
     * 2. Berkas CSV / teks berpemisah (koma, titik koma, tab, pipa)
     * 3. Berkas tabel HTML (ekspor sistem pemerintah/web yang berekstensi .xls)
     * 4. Berkas XML Spreadsheet 2003
     */
    public static function read(string $path): array
    {
        if (!file_exists($path) || filesize($path) === 0) {
            throw new RuntimeException('Berkas kosong atau tidak ditemukan.');
        }

        // ========================================================
        // METODE 1: Coba baca sebagai OpenXML ZIP (.xlsx)
        // ========================================================
        $zip = new ZipArchive;
        $openResult = $zip->open($path);
        if ($openResult === true) {
            try {
                // Cari worksheet utama (sheet1 atau sheet pertama yang ditemukan)
                $sheetPath = 'xl/worksheets/sheet1.xml';
                if ($zip->statName($sheetPath) === false) {
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $entryName = $zip->getNameIndex($i);
                        if (preg_match('#xl/worksheets/sheet\d+\.xml#i', $entryName)) {
                            $sheetPath = $entryName;
                            break;
                        }
                    }
                }

                $sheetXml = $zip->getFromName($sheetPath);
                $stringsXml = $zip->getFromName('xl/sharedStrings.xml');
                $zip->close();

                if ($sheetXml !== false) {
                    $strings = [];
                    if ($stringsXml !== false) {
                        $docStrings = new DOMDocument;
                        if (@$docStrings->loadXML($stringsXml, LIBXML_NONET)) {
                            $xpathStrings = new DOMXPath($docStrings);
                            $xpathStrings->registerNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                            foreach ($xpathStrings->query('//m:si') as $item) {
                                $strings[] = implode('', array_map(fn ($node) => $node->textContent, iterator_to_array($xpathStrings->query('.//m:t', $item))));
                            }
                        }
                    }

                    $docSheet = new DOMDocument;
                    if (@$docSheet->loadXML($sheetXml, LIBXML_NONET)) {
                        $xpathSheet = new DOMXPath($docSheet);
                        $xpathSheet->registerNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                        $rows = [];
                        foreach ($xpathSheet->query('//m:sheetData/m:row') as $row) {
                            $values = [];
                            foreach ($xpathSheet->query('m:c', $row) as $cell) {
                                $reference = $cell->getAttribute('r');
                                $column = $reference ? self::columnIndex($reference) : count($values);
                                $value = $xpathSheet->evaluate('string(m:v)', $cell);
                                if ($cell->getAttribute('t') === 'inlineStr') {
                                    $value = $xpathSheet->evaluate('string(m:is/m:t)', $cell);
                                } elseif ($cell->getAttribute('t') === 's') {
                                    $value = $strings[(int) $value] ?? '';
                                }
                                $values[$column] = $value;
                            }
                            if (array_filter($values, fn ($v) => $v !== null && trim((string)$v) !== '')) {
                                $rows[] = $values;
                            }
                        }

                        if (!empty($rows)) {
                            return $rows;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan kesalahan ZIP dan lanjutkan ke metode pembacaan teks/CSV/HTML
            }
        }

        // ========================================================
        // METODE 2: Coba baca sebagai HTML Table (sering disimpan sebagai .xls)
        // ========================================================
        $content = @file_get_contents($path);
        if ($content !== false && trim($content) !== '') {
            // Bersihkan UTF-8 BOM jika ada
            if (str_starts_with($content, "\xEF\xBB\xBF")) {
                $content = substr($content, 3);
            }

            if (stripos($content, '<table') !== false && stripos($content, '<tr') !== false) {
                $htmlRows = self::readHtmlTable($content);
                if (!empty($htmlRows)) {
                    return $htmlRows;
                }
            }

            // ========================================================
            // METODE 3: Coba baca sebagai XML Spreadsheet 2003
            // ========================================================
            if (stripos($content, '<Workbook') !== false && stripos($content, '<Row') !== false) {
                $xmlRows = self::readXmlSpreadsheet2003($content);
                if (!empty($xmlRows)) {
                    return $xmlRows;
                }
            }
        }

        // ========================================================
        // METODE 4: Baca sebagai CSV / Teks Berpemisah (Koma, Titik Koma, Tab, Pipa)
        // ========================================================
        $csvRows = self::readCsvText($path);
        if (!empty($csvRows)) {
            return $csvRows;
        }

        throw new RuntimeException('Berkas Excel/CSV tidak valid atau kosong.');
    }

    /**
     * Membaca berkas teks/CSV dengan deteksi otomatis pemisah (delimiter).
     */
    public static function readCsvText(string $path): array
    {
        $handle = @fopen($path, 'r');
        if (!$handle) {
            return [];
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return [];
        }

        // Hapus BOM UTF-8 jika ada
        if (str_starts_with($firstLine, "\xEF\xBB\xBF")) {
            $firstLine = substr($firstLine, 3);
        }

        // Deteksi pemisah terbaik: koma, titik koma, tab, atau pipa
        $delimiters = [',', ';', "\t", '|'];
        $bestDelimiter = ',';
        $maxCount = 0;
        foreach ($delimiters as $delim) {
            $count = substr_count($firstLine, $delim);
            if ($count > $maxCount) {
                $maxCount = $count;
                $bestDelimiter = $delim;
            }
        }

        rewind($handle);

        $rows = [];
        $isFirst = true;
        while (($data = fgetcsv($handle, 0, $bestDelimiter)) !== false) {
            if ($isFirst && !empty($data)) {
                $isFirst = false;
                if (isset($data[0]) && str_starts_with($data[0], "\xEF\xBB\xBF")) {
                    $data[0] = substr($data[0], 3);
                }
            }
            if (array_filter($data, fn ($v) => $v !== null && trim((string)$v) !== '')) {
                $rows[] = array_map(fn ($v) => trim((string)$v), $data);
            }
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Membaca tabel HTML (format ekspor klasik sistem web berbasis .xls).
     */
    private static function readHtmlTable(string $html): array
    {
        $doc = new DOMDocument;
        @$doc->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $rows = [];
        foreach ($doc->getElementsByTagName('tr') as $tr) {
            $values = [];
            foreach ($tr->childNodes as $node) {
                if ($node->nodeName === 'td' || $node->nodeName === 'th') {
                    $values[] = trim($node->textContent);
                }
            }
            if (array_filter($values, fn ($v) => $v !== '')) {
                $rows[] = $values;
            }
        }
        return $rows;
    }

    /**
     * Membaca berkas XML Spreadsheet 2003.
     */
    private static function readXmlSpreadsheet2003(string $xml): array
    {
        $doc = new DOMDocument;
        if (!@$doc->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
            return [];
        }
        $xpath = new DOMXPath($doc);
        $rows = [];
        foreach ($xpath->query('//*[local-name()="Row"]') as $rowNode) {
            $values = [];
            foreach ($xpath->query('*[local-name()="Cell"]', $rowNode) as $cellNode) {
                $dataNode = $xpath->query('*[local-name()="Data"]', $cellNode)->item(0);
                $values[] = $dataNode ? trim($dataNode->textContent) : '';
            }
            if (array_filter($values, fn ($v) => $v !== '')) {
                $rows[] = $values;
            }
        }
        return $rows;
    }

    private static function columnIndex(string $reference): int
    {
        preg_match('/^[A-Z]+/', $reference, $match);
        $index = 0;
        foreach (str_split($match[0] ?? '') as $letter) {
            $index = $index * 26 + ord($letter) - 64;
        }
        return $index - 1;
    }
}
