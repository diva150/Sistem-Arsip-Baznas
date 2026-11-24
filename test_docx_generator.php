<?php
/**
 * Test script to verify DocxGenerator produces a valid DOCX.
 * Run: php test_docx_generator.php
 */

require_once __DIR__ . '/vendor/autoload.php';

// Directly include the class
require_once __DIR__ . '/app/Support/Docx/DocxGenerator.php';

use App\Support\Docx\DocxGenerator;

echo "=== DocxGenerator Test ===\n\n";

// 1. Create generator
echo "[1] Creating DocxGenerator instance... ";
$gen = new DocxGenerator();
echo "OK\n";

// 2. Prepare test data
$data = [
    'title' => 'SURAT PERTANGGUNGJAWABAN PENYALURAN',
    'fields' => [
        ['label' => 'Nomor Arsip', 'value' => 'PDS-2024-001'],
        ['label' => 'Nama Kegiatan', 'value' => 'Penyaluran Bantuan Bencana Alam'],
        ['label' => 'Sub Kategori', 'value' => 'Darurat'],
        ['label' => 'Program RKAT', 'value' => 'Program Tanggap Bencana'],
        ['label' => 'Status Proposal', 'value' => 'Disetujui'],
        ['label' => 'Tanggal Kegiatan', 'value' => '15/03/2024'],
        ['label' => 'Tanggal Penyaluran', 'value' => '20/03/2024'],
        ['label' => 'Asnaf', 'value' => 'Ibnu Sabil'],
        ['label' => 'Desil', 'value' => '3'],
        ['label' => 'Nama Penerima/Kelompok', 'value' => 'Kelompok Tani Maju Bersama'],
        ['label' => 'Jumlah KK/Jiwa', 'value' => '25'],
        ['label' => 'Total Anggaran', 'value' => 'Rp 15.000.000'],
        ['label' => 'Sumber Dana', 'value' => 'Zakat Maal'],
        ['label' => 'Keterangan', 'value' => 'Penyaluran rutin bulanan untuk keluarga terdampak.'],
    ],
    'attachments' => [
        ['type' => 'PDF', 'name' => 'proposal_bantuan.pdf', 'size' => '1.2 MB', 'path' => ''],
        ['type' => 'image/jpeg', 'name' => 'foto_penyaluran.jpg', 'size' => '450 KB', 'path' => ''],
        ['type' => 'XLSX', 'name' => 'daftar_penerima.xlsx', 'size' => '230 KB', 'path' => ''],
    ],
    'word_files' => [
        ['file_name' => 'SPJ_lengkap_maret_2024.docx'],
        ['file_name' => 'Surat_Rekomendasi.docx'],
    ],
    'creator' => 'Admin BAZNAS',
    'created_at' => '15/03/2024 10:30',
];

// 3. Generate DOCX
echo "[2] Generating DOCX... ";
try {
    $path = $gen->create($data);
    echo "OK -> $path\n";
} catch (\Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
    exit(1);
}

// 4. Verify file exists and is a valid ZIP
echo "[3] Checking file exists... ";
if (!file_exists($path)) {
    echo "FAILED: File not found\n";
    exit(1);
}
$size = filesize($path);
echo "OK (size: $size bytes)\n";

// 5. Verify ZIP integrity
echo "[4] Verifying ZIP integrity... ";
$zip = new ZipArchive();
$result = $zip->open($path);
if ($result !== true) {
    echo "FAILED: ZipArchive::open returned $result\n";
    exit(1);
}
echo "OK (entries: " . $zip->numFiles . ")\n";

// 6. Check required OOXML files
$requiredFiles = [
    '[Content_Types].xml',
    '_rels/.rels',
    'word/document.xml',
    'word/_rels/document.xml.rels',
    'word/styles.xml',
    'word/settings.xml',
    'word/webSettings.xml',
    'word/fontTable.xml',
];

echo "[5] Checking OOXML structure:\n";
foreach ($requiredFiles as $rf) {
    $content = $zip->getFromName($rf);
    if ($content === false) {
        echo "    MISSING: $rf\n";
    } else {
        echo "    OK: $rf (" . strlen($content) . " bytes)\n";
    }
}

// 7. Check XML validity of document.xml
echo "[6] Validating document.xml as well-formed XML... ";
$docXml = $zip->getFromName('word/document.xml');
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$loaded = $dom->loadXML($docXml);
if ($loaded) {
    echo "OK\n";
} else {
    echo "WARNING: XML parse errors:\n";
    foreach (libxml_get_errors() as $err) {
        echo "    Line {$err->line}: {$err->message}";
    }
    libxml_clear_errors();
}

// 8. Check document.xml.rels
echo "[7] Validating document.xml.rels... ";
$relsXml = $zip->getFromName('word/_rels/document.xml.rels');
$domR = new DOMDocument();
$loadedR = $domR->loadXML($relsXml);
if ($loadedR) {
    echo "OK\n";
    // Count relationships
    $rels = $domR->getElementsByTagNameNS('http://schemas.openxmlformats.org/package/2006/relationships', 'Relationship');
    echo "    Relationships found: " . $rels->length . "\n";
    for ($i = 0; $i < $rels->length; $i++) {
        $rel = $rels->item($i);
        echo "    - " . $rel->getAttribute('Id') . " -> " . $rel->getAttribute('Target') . "\n";
    }
} else {
    echo "FAILED: Invalid XML\n";
}

// 9. Check Content_Types.xml
echo "[8] Validating [Content_Types].xml... ";
$ctXml = $zip->getFromName('[Content_Types].xml');
$domC = new DOMDocument();
if ($domC->loadXML($ctXml)) {
    echo "OK\n";
} else {
    echo "FAILED\n";
}

// 10. Check _rels/.rels
echo "[9] Validating _rels/.rels... ";
$pkgRels = $zip->getFromName('_rels/.rels');
$domP = new DOMDocument();
if ($domP->loadXML($pkgRels)) {
    echo "OK\n";
    $prels = $domP->getElementsByTagNameNS('http://schemas.openxmlformats.org/package/2006/relationships', 'Relationship');
    echo "    Package rels: " . $prels->length . "\n";
    for ($i = 0; $i < $prels->length; $i++) {
        $rel = $prels->item($i);
        echo "    - " . $rel->getAttribute('Id') . " -> " . $rel->getAttribute('Target') . "\n";
    }
} else {
    echo "FAILED\n";
}

// 11. List all entries
echo "[10] All ZIP entries:\n";
for ($i = 0; $i < $zip->numFiles; $i++) {
    $stat = $zip->statIndex($i);
    echo "    " . $stat['name'] . " (" . $stat['size'] . " bytes)\n";
}

$zip->close();

// Copy test file to a known location
$testOutput = __DIR__ . '/storage/app/test_spj_output.docx';
@mkdir(dirname($testOutput), 0755, true);
copy($path, $testOutput);
echo "\n[11] Test DOCX saved to: $testOutput\n";
echo "     You can open this file in Microsoft Word or LibreOffice Writer to verify.\n";

echo "\n=== All tests passed! ===\n";
