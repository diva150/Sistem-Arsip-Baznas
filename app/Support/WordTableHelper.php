<?php

namespace App\Support;

use App\Support\Docx\DocxGenerator;
use Carbon\Carbon;
use DOMDocument;
use DOMXPath;
use ZipArchive;

class WordTableHelper
{
    /**
     * Normalisasi URL Google Drive atau tautan web agar aman dan dapat diklik.
     */
    public static function normalizeUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        return $url;
    }

    /**
     * Parse tanggal fleksibel dari teks Word / Excel.
     */
    public static function parseFlexibleDate(?string $value, ?string $fallback = null): string
    {
        $fallback = $fallback ?: date('Y-m-d');
        $raw = trim((string) $value);
        if ($raw === '' || $raw === '-') {
            return $fallback;
        }

        // Ganti nama bulan Indonesia ke Inggris
        $bulanId = [
            'januari' => 'January', 'februari' => 'February', 'maret' => 'March',
            'april' => 'April', 'mei' => 'May', 'juni' => 'June',
            'juli' => 'July', 'agustus' => 'August', 'september' => 'September',
            'oktober' => 'October', 'november' => 'November', 'desember' => 'December',
            'jan' => 'Jan', 'feb' => 'Feb', 'mar' => 'Mar', 'apr' => 'Apr',
            'jun' => 'Jun', 'jul' => 'Jul', 'agu' => 'Aug', 'ags' => 'Aug',
            'sep' => 'Sep', 'okt' => 'Oct', 'nov' => 'Nov', 'des' => 'Dec',
        ];
        $lower = mb_strtolower($raw);
        foreach ($bulanId as $id => $en) {
            $lower = preg_replace('/\b' . preg_quote($id, '/') . '\b/u', $en, $lower);
        }

        // Format dd/mm/yyyy atau dd-mm-yyyy
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})$/', trim($raw), $m)) {
            $y = strlen($m[3]) === 2 ? ('20' . $m[3]) : $m[3];
            try {
                return Carbon::createFromDate((int) $y, (int) $m[2], (int) $m[1])->format('Y-m-d');
            } catch (\Throwable $e) {
            }
        }

        try {
            return Carbon::parse($lower)->format('Y-m-d');
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    /**
     * Buat file Word (.docx) rincian 1 baris/surat menggunakan DocxGenerator resmi.
     */
    public static function createDetailDocx(string $title, array $fields, string $creator = 'Pelaksana Administrasi Bidang 4'): string
    {
        $generator = new DocxGenerator();
        return $generator->create([
            'title'      => $title,
            'fields'     => $fields,
            'creator'    => $creator,
            'created_at' => now()->isoFormat('D MMMM Y, HH:mm'),
        ]);
    }

    /**
     * Buat file Word (.docx) berisi tabel penuh (landscape) dengan header BAZNAS.
     */
    public static function createTableDocx(string $title, string $subtitle, array $headers, array $rows, string $creator = 'Pelaksana Administrasi Bidang 4'): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'docx_tbl_');
        $zip = new ZipArchive();
        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat berkas Word (.docx).');
        }

        $esc = fn ($s) => htmlspecialchars((string) $s, ENT_XML1 | ENT_COMPAT, 'UTF-8');

        $colCount = max(1, count($headers));
        // Landscape A4 usable width ~ 14400 dxa
        $totalWidth = 14400;
        $colWidth = (int) floor($totalWidth / $colCount);

        $tblGrid = '';
        for ($i = 0; $i < $colCount; $i++) {
            $tblGrid .= '<w:gridCol w:w="' . $colWidth . '"/>';
        }

        // Header row
        $headerCells = '';
        foreach ($headers as $h) {
            $headerCells .= '<w:tc>'
                . '<w:tcPr><w:tcW w:w="' . $colWidth . '" w:type="dxa"/>'
                . '<w:shd w:val="clear" w:color="auto" w:fill="164D3A"/>'
                . '<w:tcMar><w:top w:w="80" w:type="dxa"/><w:bottom w:w="80" w:type="dxa"/><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tcMar>'
                . '</w:tcPr>'
                . '<w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="18"/></w:rPr><w:t>' . $esc($h) . '</w:t></w:r></w:p>'
                . '</w:tc>';
        }
        $tblRows = '<w:tr><w:trPr><w:tblHeader/></w:trPr>' . $headerCells . '</w:tr>';

        // Data rows
        foreach ($rows as $idx => $row) {
            $bg = ($idx % 2 === 1) ? 'F4F8F6' : 'FFFFFF';
            $cells = '';
            for ($c = 0; $c < $colCount; $c++) {
                $val = $row[$c] ?? '-';
                $cells .= '<w:tc>'
                    . '<w:tcPr><w:tcW w:w="' . $colWidth . '" w:type="dxa"/>'
                    . '<w:shd w:val="clear" w:color="auto" w:fill="' . $bg . '"/>'
                    . '<w:tcMar><w:top w:w="60" w:type="dxa"/><w:bottom w:w="60" w:type="dxa"/><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tcMar>'
                    . '</w:tcPr>'
                    . '<w:p><w:r><w:rPr><w:sz w:val="18"/></w:rPr><w:t xml:space="preserve">' . $esc($val) . '</w:t></w:r></w:p>'
                    . '</w:tc>';
            }
            $tblRows .= '<w:tr>' . $cells . '</w:tr>';
        }

        $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body>'
            . '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="60"/></w:pPr>'
            . '<w:r><w:rPr><w:b/><w:color w:val="164D3A"/><w:sz w:val="28"/></w:rPr><w:t>BAZNAS KOTA GORONTALO</w:t></w:r></w:p>'
            . '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="40"/></w:pPr>'
            . '<w:r><w:rPr><w:b/><w:sz w:val="24"/></w:rPr><w:t>' . $esc($title) . '</w:t></w:r></w:p>'
            . '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="200"/></w:pPr>'
            . '<w:r><w:rPr><w:color w:val="555555"/><w:sz w:val="18"/></w:rPr><w:t>' . $esc($subtitle) . '</w:t></w:r></w:p>'
            . '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . $totalWidth . '" w:type="dxa"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
            . '<w:left w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
            . '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
            . '<w:right w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
            . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="DDDDDD"/>'
            . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="DDDDDD"/>'
            . '</w:tblBorders>'
            . '</w:tblPr>'
            . '<w:tblGrid>' . $tblGrid . '</w:tblGrid>'
            . $tblRows
            . '</w:tbl>'
            . '<w:p><w:pPr><w:spacing w:before="200"/></w:pPr>'
            . '<w:r><w:rPr><w:i/><w:color w:val="666666"/><w:sz w:val="16"/></w:rPr>'
            . '<w:t>Diekspor oleh ' . $esc($creator) . ' pada ' . $esc(now()->isoFormat('D MMMM Y, HH:mm')) . '</w:t></w:r></w:p>'
            . '<w:sectPr><w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/><w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720"/></w:sectPr>'
            . '</w:body></w:document>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->close();

        return $tempPath;
    }

    /**
     * Ekstrak seluruh tabel dan paragraf dari berkas Word (.docx).
     *
     * @return array{tables: array<int, array<int, array<int, string>>>, paragraphs: array<int, string>}
     */
    public static function parseDocx(string $filePath): array
    {
        $tables = [];
        $paragraphs = [];

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return ['tables' => [], 'paragraphs' => []];
        }

        $xmlContent = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xmlContent) {
            return ['tables' => [], 'paragraphs' => []];
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadXML($xmlContent, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        // 1. Ekstrak tabel
        foreach ($xpath->query('//w:tbl') as $tblNode) {
            $tblRows = [];
            foreach ($xpath->query('.//w:tr', $tblNode) as $trNode) {
                $rowCells = [];
                foreach ($xpath->query('./w:tc', $trNode) as $tcNode) {
                    $cellTexts = [];
                    foreach ($xpath->query('.//w:p', $tcNode) as $pNode) {
                        $line = '';
                        foreach ($xpath->query('.//w:t', $pNode) as $tNode) {
                            $line .= $tNode->textContent;
                        }
                        $line = trim($line);
                        if ($line !== '') {
                            $cellTexts[] = $line;
                        }
                    }
                    $rowCells[] = trim(implode(' ', $cellTexts));
                }
                if (count(array_filter($rowCells, fn ($c) => $c !== '')) > 0) {
                    $tblRows[] = $rowCells;
                }
            }
            if (!empty($tblRows)) {
                $tables[] = $tblRows;
            }
        }

        // 2. Ekstrak paragraf di luar / seluruh dokumen
        foreach ($xpath->query('//w:body/w:p') as $pNode) {
            $line = '';
            foreach ($xpath->query('.//w:t', $pNode) as $tNode) {
                $line .= $tNode->textContent;
            }
            $line = trim($line);
            if ($line !== '') {
                $paragraphs[] = $line;
            }
        }

        return [
            'tables'     => $tables,
            'paragraphs' => $paragraphs,
        ];
    }
}
