<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Support/Docx/DocxGenerator.php';

use App\Support\Docx\DocxGenerator;

// Buat gambar dummy 200x100 PNG
$img = imagecreatetruecolor(200, 100);
$bg = imagecolorallocate($img, 22, 77, 58);
imagefilledrectangle($img, 0, 0, 200, 100, $bg);
$dummyImgPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_baznas_img.png';
imagepng($img, $dummyImgPath);
imagedestroy($img);

$gen = new DocxGenerator();
$data = [
    'title' => 'SURAT PERTANGGUNGJAWABAN PENYALURAN DENGAN GAMBAR',
    'fields' => [
        ['label' => 'Nomor Arsip', 'value' => 'PDS-2024-TEST-IMG'],
        ['label' => 'Nama Kegiatan', 'value' => 'Penyaluran Zakat Disertai Dokumentasi'],
        ['label' => 'Asnaf', 'value' => 'Fakir Miskin'],
        ['label' => 'Total Anggaran', 'value' => 'Rp 5.000.000'],
    ],
    'attachments' => [
        [
            'type' => 'image/png',
            'name' => 'dokumentasi_kegiatan.png',
            'size' => '15 KB',
            'path' => $dummyImgPath
        ],
        [
            'type' => 'PDF',
            'name' => 'surat_tugas.pdf',
            'size' => '120 KB',
            'path' => ''
        ]
    ],
    'word_files' => [
        ['file_name' => 'Dokumen_SPJ_Asli.docx', 'file_size' => '245 KB']
    ],
    'creator' => 'Petugas BAZNAS',
    'created_at' => date('d/m/Y H:i'),
];

$docxPath = $gen->create($data);
echo "DOCX generated at: " . $docxPath . PHP_EOL;

$zip = new ZipArchive();
if ($zip->open($docxPath) === true) {
    echo "Entries count: " . $zip->numFiles . PHP_EOL;
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $stat = $zip->statIndex($i);
        echo " - " . $stat['name'] . " (" . $stat['size'] . " bytes)" . PHP_EOL;
    }

    $docXml = $zip->getFromName('word/document.xml');
    $dom = new DOMDocument();
    if ($dom->loadXML($docXml)) {
        echo "word/document.xml is VALID XML!" . PHP_EOL;
        $drawings = $dom->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'drawing');
        echo "Found <w:drawing> tags: " . $drawings->length . PHP_EOL;
    } else {
        echo "word/document.xml XML INVALID!" . PHP_EOL;
    }

    $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
    $domR = new DOMDocument();
    if ($domR->loadXML($relsXml)) {
        echo "word/_rels/document.xml.rels is VALID XML!" . PHP_EOL;
        $rels = $domR->getElementsByTagNameNS('http://schemas.openxmlformats.org/package/2006/relationships', 'Relationship');
        echo "Total document relationships: " . $rels->length . PHP_EOL;
        for ($i = 0; $i < $rels->length; $i++) {
            $r = $rels->item($i);
            echo "   " . $r->getAttribute('Id') . " -> " . $r->getAttribute('Target') . " (" . $r->getAttribute('Type') . ")" . PHP_EOL;
        }
    }

    $hasMedia = $zip->getFromName('word/media/image1.png') !== false;
    echo "Media image1.png exists in archive: " . ($hasMedia ? "YES" : "NO") . PHP_EOL;

    $zip->close();
} else {
    echo "Cannot open zip" . PHP_EOL;
}
