<?php

namespace App\Support\Docx;

use ZipArchive;

class DocxGenerator
{
    private ZipArchive $zip;
    private string $tempPath;
    private array $mediaFiles = [];
    private int $mediaIndex = 0;

    // rId1..rId4 reserved for styles, settings, webSettings, fontTable
    private int $relIdCounter = 4;

    public function __construct()
    {
        $this->zip = new ZipArchive();
        $this->tempPath = tempnam(sys_get_temp_dir(), 'docx_') . '.docx';
    }

    /**
     * Create the DOCX file and return the temp file path.
     *
     * $data keys:
     *   'title'       => string   document title
     *   'fields'      => array    [['label'=>..,'value'=>..], ...]
     *   'attachments' => array    [['type'=>..,'name'=>..,'size'=>..,'path'=>..], ...]
     *   'creator'     => string   who created the record
     *   'created_at'  => string   when it was created
     */
    public function create(array $data): string
    {
        if (!$this->zip->open($this->tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
            throw new \RuntimeException('Failed to create DOCX file');
        }

        // Process images FIRST so mediaFiles is populated before building XML
        if (!empty($data['attachments'])) {
            foreach ($data['attachments'] as &$att) {
                if (!empty($att['path']) && $this->isImageFile($att['path'])) {
                    $realPath = $att['path'];
                    if (file_exists($realPath)) {
                        $idx = $this->addMedia($realPath, basename($realPath));
                        $att['_media_index'] = $idx;
                        $att['_rel_id'] = $this->mediaFiles[$idx - 1]['id'];
                    }
                }
            }
            unset($att);
        }

        // Process images inside structured sections (SPJ compilation)
        if (!empty($data['sections'])) {
            foreach ($data['sections'] as &$sec) {
                if (!empty($sec['images'])) {
                    foreach ($sec['images'] as &$img) {
                        if (!empty($img['path']) && $this->isImageFile($img['path'])) {
                            $realPath = $img['path'];
                            if (file_exists($realPath)) {
                                $idx = $this->addMedia($realPath, basename($realPath));
                                $img['_media_index'] = $idx;
                                $img['_rel_id'] = $this->mediaFiles[$idx - 1]['id'];
                            }
                        }
                    }
                    unset($img);
                }
            }
            unset($sec);
        }

        // Build all XML parts
        $this->zip->addFromString('[Content_Types].xml', $this->getContentTypes());
        $this->zip->addFromString('_rels/.rels', $this->getPackageRels());
        $this->zip->addFromString('word/document.xml', $this->getDocumentXml($data));
        $this->zip->addFromString('word/_rels/document.xml.rels', $this->getDocumentRels());
        $this->zip->addFromString('word/styles.xml', $this->getStylesXml());
        $this->zip->addFromString('word/settings.xml', $this->getSettingsXml());
        $this->zip->addFromString('word/webSettings.xml', $this->getWebSettingsXml());
        $this->zip->addFromString('word/fontTable.xml', $this->getFontTableXml());

        // Add media files into the zip
        foreach ($this->mediaFiles as $media) {
            if (file_exists($media['path'])) {
                $this->zip->addFile($media['path'], 'word/media/' . $media['name']);
            }
        }

        $this->zip->close();
        return $this->tempPath;
    }

    /**
     * Register a media file and return 1-based index.
     */
    public function addMedia(string $filePath, string $fileName): int
    {
        $this->mediaIndex++;
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        $mediaName = 'image' . $this->mediaIndex . '.' . $ext;

        $this->relIdCounter++;
        $relId = 'rId' . $this->relIdCounter;

        $this->mediaFiles[] = [
            'path' => $filePath,
            'name' => $mediaName,
            'id'   => $relId,
            'ext'  => $ext,
        ];

        return $this->mediaIndex;
    }

    /**
     * Get list of registered media files.
     */
    public function getMediaFiles(): array
    {
        return $this->mediaFiles;
    }

    // ─── XML builders ────────────────────────────────────────────

    private function getContentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Default Extension="png" ContentType="image/png"/>
    <Default Extension="jpg" ContentType="image/jpeg"/>
    <Default Extension="jpeg" ContentType="image/jpeg"/>
    <Default Extension="gif" ContentType="image/gif"/>
    <Default Extension="bmp" ContentType="image/bmp"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
    <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
    <Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>
    <Override PartName="/word/webSettings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.webSettings+xml"/>
    <Override PartName="/word/fontTable.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.fontTable+xml"/>
</Types>';
    }

    /**
     * Package-level relationships: only points to the main document.
     */
    private function getPackageRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>';
    }

    /**
     * Document-level relationships: styles, settings, webSettings, fontTable, and images.
     */
    private function getDocumentRels(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n";
        $xml .= '    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' . "\n";
        $xml .= '    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>' . "\n";
        $xml .= '    <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/webSettings" Target="webSettings.xml"/>' . "\n";
        $xml .= '    <Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/fontTable" Target="fontTable.xml"/>' . "\n";

        foreach ($this->mediaFiles as $media) {
            $xml .= '    <Relationship Id="' . $media['id'] . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/' . $media['name'] . '"/>' . "\n";
        }

        $xml .= '</Relationships>';
        return $xml;
    }

    private function getStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
          xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006"
          mc:Ignorable="w14 w15"
          xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml"
          xmlns:w15="http://schemas.microsoft.com/office/word/2012/wordml">
    <w:docDefaults>
        <w:rPrDefault>
            <w:rPr>
                <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>
                <w:sz w:val="22"/>
                <w:szCs w:val="22"/>
            </w:rPr>
        </w:rPrDefault>
        <w:pPrDefault>
            <w:pPr>
                <w:spacing w:after="100" w:line="276" w:lineRule="auto"/>
            </w:pPr>
        </w:pPrDefault>
    </w:docDefaults>
    <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
        <w:name w:val="Normal"/>
        <w:qFormat/>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Heading1">
        <w:name w:val="heading 1"/>
        <w:basedOn w:val="Normal"/>
        <w:next w:val="Normal"/>
        <w:qFormat/>
        <w:pPr>
            <w:spacing w:before="240" w:after="0"/>
            <w:jc w:val="center"/>
        </w:pPr>
        <w:rPr>
            <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
            <w:b/>
            <w:sz w:val="32"/>
            <w:szCs w:val="32"/>
            <w:color w:val="164D3A"/>
        </w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Heading2">
        <w:name w:val="heading 2"/>
        <w:basedOn w:val="Normal"/>
        <w:next w:val="Normal"/>
        <w:qFormat/>
        <w:pPr>
            <w:spacing w:before="180" w:after="0"/>
            <w:jc w:val="center"/>
        </w:pPr>
        <w:rPr>
            <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
            <w:b/>
            <w:sz w:val="26"/>
            <w:szCs w:val="26"/>
            <w:color w:val="164D3A"/>
        </w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="FooterStyle">
        <w:name w:val="Footer Style"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr>
            <w:jc w:val="right"/>
        </w:pPr>
        <w:rPr>
            <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
            <w:sz w:val="18"/>
            <w:szCs w:val="18"/>
            <w:color w:val="666666"/>
        </w:rPr>
    </w:style>
    <w:style w:type="table" w:styleId="TableGrid">
        <w:name w:val="Table Grid"/>
        <w:basedOn w:val="Normal"/>
        <w:tblPr>
            <w:tblBorders>
                <w:top w:val="single" w:sz="4" w:space="0" w:color="999999"/>
                <w:left w:val="single" w:sz="4" w:space="0" w:color="999999"/>
                <w:bottom w:val="single" w:sz="4" w:space="0" w:color="999999"/>
                <w:right w:val="single" w:sz="4" w:space="0" w:color="999999"/>
                <w:insideH w:val="single" w:sz="4" w:space="0" w:color="999999"/>
                <w:insideV w:val="single" w:sz="4" w:space="0" w:color="999999"/>
            </w:tblBorders>
        </w:tblPr>
    </w:style>
</w:styles>';
    }

    private function getSettingsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
            xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006"
            mc:Ignorable="w14 w15"
            xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml"
            xmlns:w15="http://schemas.microsoft.com/office/word/2012/wordml">
    <w:zoom w:percent="100"/>
    <w:proofState w:spelling="clean" w:grammar="clean"/>
    <w:defaultTabStop w:val="720"/>
    <w:characterSpacingControl w:val="doNotCompress"/>
    <w:compat>
        <w:compatSetting w:name="compatibilityMode" w:uri="http://schemas.microsoft.com/office/word" w:val="16"/>
    </w:compat>
    <w:themeFontLang w:val="en-US" w:eastAsia="id-ID"/>
</w:settings>';
    }

    private function getWebSettingsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:webSettings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:allowPNG/>
</w:webSettings>';
    }

    private function getFontTableXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:fonts xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:font w:name="Times New Roman">
        <w:panose1 w:val="02020603050405020304"/>
        <w:charset w:val="00"/>
        <w:family w:val="roman"/>
        <w:pitch w:val="variable"/>
    </w:font>
</w:fonts>';
    }

    // ─── Document body ───────────────────────────────────────────

    private function getDocumentXml(array $data): string
    {
        $xml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"';
        $xml .= ' xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"';
        $xml .= ' xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"';
        $xml .= ' xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"';
        $xml .= ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"';
        $xml .= ' xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006"';
        $xml .= ' mc:Ignorable="w14 w15"';
        $xml .= ' xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml"';
        $xml .= ' xmlns:w15="http://schemas.microsoft.com/office/word/2012/wordml">';
        $xml .= "\n<w:body>\n";

        $xml .= $this->buildHeaderXml($data);
        $xml .= $this->buildFieldsTableXml($data);

        // Dynamic Data Grid Table (for Flexible Tables / Program Supporting Files)
        if (!empty($data['data_grid'])) {
            $xml .= $this->buildDataGridTableXml($data['data_grid']);
        }

        // Detailed Per-Mustahik Rincian Harga Bahan Tables (Complete data for all names)
        if (!empty($data['multiple_grids']) && is_array($data['multiple_grids'])) {
            foreach ($data['multiple_grids'] as $subGrid) {
                $xml .= $this->buildDataGridTableXml($subGrid);
            }
        }

        // SPJ multi-section photo compilation
        if (!empty($data['sections'])) {
            $xml .= $this->buildSpjSectionsXml($data['sections']);
            $xml .= $this->buildSignaturesTableXml($data);
        } elseif (!empty($data['include_signatures'])) {
            $xml .= $this->buildSignaturesTableXml($data);
        }

        if (!empty($data['attachments'])) {
            $xml .= $this->buildAttachmentsTableXml($data['attachments']);
            $xml .= $this->buildImagesSection($data['attachments']);
        }

        // Uploaded Word documents note
        if (!empty($data['word_files'])) {
            $xml .= $this->buildWordFilesNote($data['word_files']);
        }

        $xml .= $this->buildFooterXml($data);

        $xml .= "</w:body>\n</w:document>";
        return $xml;
    }

    private function buildHeaderXml(array $data): string
    {
        $title = $this->esc($data['title'] ?? 'SURAT PERTANGGUNGJAWABAN');
        $xml  = '';

        // BAZNAS KOTA GORONTALO
        $xml .= '<w:p><w:pPr><w:pStyle w:val="Heading1"/><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="32"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">BAZNAS KOTA GORONTALO</w:t></w:r></w:p>' . "\n";

        // Subtitle
        $xml .= '<w:p><w:pPr><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="22"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Badan Amil Zakat Nasional</w:t></w:r></w:p>' . "\n";

        // Document title
        $xml .= '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="26"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">' . $title . '</w:t></w:r></w:p>' . "\n";

        // Divider line
        $xml .= '<w:p><w:pPr><w:pBdr><w:bottom w:val="single" w:sz="12" w:space="1" w:color="164D3A"/></w:pBdr><w:spacing w:after="400"/></w:pPr>';
        $xml .= '<w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    private function buildFieldsTableXml(array $data): string
    {
        $fields = $data['fields'] ?? [];
        if (empty($fields)) {
            return '';
        }

        $xml  = '<w:tbl>' . "\n";
        $xml .= '<w:tblPr><w:tblStyle w:val="TableGrid"/><w:tblW w:w="5000" w:type="pct"/>';
        $xml .= '<w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/></w:tblPr>' . "\n";
        $xml .= '<w:tblGrid><w:gridCol w:w="3000"/><w:gridCol w:w="6000"/></w:tblGrid>' . "\n";

        foreach ($fields as $field) {
            $label = $this->esc($field['label'] ?? '');
            $value = $this->esc($field['value'] ?? '-');
            $xml .= '<w:tr>';
            // Label cell (shaded)
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="3000" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="F5F5F5"/><w:vAlign w:val="center"/></w:tcPr>';
            $xml .= '<w:p><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="22"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $label . '</w:t></w:r></w:p></w:tc>';
            // Value cell
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="6000" w:type="dxa"/><w:vAlign w:val="center"/></w:tcPr>';
            $xml .= '<w:p><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="22"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $value . '</w:t></w:r></w:p></w:tc>';
            $xml .= '</w:tr>' . "\n";
        }

        $xml .= '</w:tbl>' . "\n";
        $xml .= '<w:p><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    private function buildAttachmentsTableXml(array $attachments): string
    {
        // Section heading
        $xml  = '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="26"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Lampiran Dokumen</w:t></w:r></w:p>' . "\n";

        // Divider
        $xml .= '<w:p><w:pPr><w:pBdr><w:bottom w:val="single" w:sz="12" w:space="1" w:color="164D3A"/></w:pBdr><w:spacing w:after="200"/></w:pPr>';
        $xml .= '<w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        // Table header
        $xml .= '<w:tbl>' . "\n";
        $xml .= '<w:tblPr><w:tblStyle w:val="TableGrid"/><w:tblW w:w="5000" w:type="pct"/>';
        $xml .= '<w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/></w:tblPr>' . "\n";
        $xml .= '<w:tblGrid><w:gridCol w:w="600"/><w:gridCol w:w="3000"/><w:gridCol w:w="3600"/><w:gridCol w:w="1800"/></w:tblGrid>' . "\n";

        // Header row
        $headerCells = ['No', 'Jenis Dokumen', 'Nama File', 'Ukuran'];
        $headerWidths = ['600', '3000', '3600', '1800'];
        $xml .= '<w:tr>';
        foreach ($headerCells as $i => $hdr) {
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $headerWidths[$i] . '" w:type="dxa"/>';
            $xml .= '<w:shd w:val="clear" w:color="auto" w:fill="164D3A"/></w:tcPr>';
            $xml .= '<w:p><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="20"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $hdr . '</w:t></w:r></w:p></w:tc>';
        }
        $xml .= '</w:tr>' . "\n";

        // Data rows
        $no = 1;
        foreach ($attachments as $att) {
            $type = $this->esc($att['type'] ?? '-');
            $name = $this->esc($att['name'] ?? '-');
            $size = $this->esc($att['size'] ?? '-');

            $xml .= '<w:tr>';
            $vals = [(string)$no, $type, $name, $size];
            foreach ($vals as $i => $v) {
                $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $headerWidths[$i] . '" w:type="dxa"/></w:tcPr>';
                $xml .= '<w:p><w:r><w:rPr><w:sz w:val="20"/></w:rPr>';
                $xml .= '<w:t xml:space="preserve">' . $v . '</w:t></w:r></w:p></w:tc>';
            }
            $xml .= '</w:tr>' . "\n";
            $no++;
        }

        $xml .= '</w:tbl>' . "\n";
        $xml .= '<w:p><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    /**
     * Build embedded images section using DrawingML.
     */
    private function buildImagesSection(array $attachments): string
    {
        $hasImages = false;
        foreach ($attachments as $att) {
            if (!empty($att['_rel_id'])) {
                $hasImages = true;
                break;
            }
        }

        if (!$hasImages) {
            return '';
        }

        // Section heading
        $xml  = '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="26"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Gambar Lampiran</w:t></w:r></w:p>' . "\n";

        // Divider
        $xml .= '<w:p><w:pPr><w:pBdr><w:bottom w:val="single" w:sz="12" w:space="1" w:color="164D3A"/></w:pBdr><w:spacing w:after="200"/></w:pPr>';
        $xml .= '<w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        $imgNum = 0;
        foreach ($attachments as $att) {
            if (empty($att['_rel_id']) || empty($att['path'])) {
                continue;
            }

            $imgNum++;
            $relId = $att['_rel_id'];
            $fileName = $this->esc($att['name'] ?? 'image');

            // Get image dimensions; default to 15cm × 10cm if unreadable
            $dims = $this->getImageDimensions($att['path']);
            $cxEmu = $dims['cx'];
            $cyEmu = $dims['cy'];

            // Caption
            $xml .= '<w:p><w:pPr><w:spacing w:before="100" w:after="60"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="20"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">Lampiran ' . $imgNum . ': ' . $fileName . '</w:t></w:r></w:p>' . "\n";

            // DrawingML inline image
            $xml .= '<w:p><w:pPr><w:jc w:val="center"/></w:pPr>';
            $xml .= '<w:r>';
            $xml .= '<w:drawing>';
            $xml .= '<wp:inline distT="0" distB="0" distL="0" distR="0">';
            $xml .= '<wp:extent cx="' . $cxEmu . '" cy="' . $cyEmu . '"/>';
            $xml .= '<wp:docPr id="' . $imgNum . '" name="Picture ' . $imgNum . '" descr="' . $fileName . '"/>';
            $xml .= '<wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr>';
            $xml .= '<a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">';
            $xml .= '<a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">';
            $xml .= '<pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">';
            $xml .= '<pic:nvPicPr>';
            $xml .= '<pic:cNvPr id="' . $imgNum . '" name="' . $fileName . '"/>';
            $xml .= '<pic:cNvPicPr/>';
            $xml .= '</pic:nvPicPr>';
            $xml .= '<pic:blipFill>';
            $xml .= '<a:blip r:embed="' . $relId . '"/>';
            $xml .= '<a:stretch><a:fillRect/></a:stretch>';
            $xml .= '</pic:blipFill>';
            $xml .= '<pic:spPr>';
            $xml .= '<a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cxEmu . '" cy="' . $cyEmu . '"/></a:xfrm>';
            $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
            $xml .= '</pic:spPr>';
            $xml .= '</pic:pic>';
            $xml .= '</a:graphicData>';
            $xml .= '</a:graphic>';
            $xml .= '</wp:inline>';
            $xml .= '</w:drawing>';
            $xml .= '</w:r></w:p>' . "\n";
        }

        return $xml;
    }

    /**
     * Note about attached Word files (not merged, just listed).
     */
    private function buildWordFilesNote(array $wordFiles): string
    {
        if (empty($wordFiles)) {
            return '';
        }

        $xml  = '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="center"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="26"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Dokumen Word Terlampir</w:t></w:r></w:p>' . "\n";

        $xml .= '<w:p><w:pPr><w:spacing w:after="100"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:i/><w:sz w:val="20"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Dokumen Word berikut telah diunggah dan tersedia untuk diunduh melalui sistem SIAPZ. Isi dokumen tidak digabungkan ke file ini demi menjaga keaslian format.</w:t>';
        $xml .= '</w:r></w:p>' . "\n";

        $no = 1;
        foreach ($wordFiles as $wf) {
            $name = $this->esc($wf['file_name'] ?? $wf['name'] ?? 'dokumen.docx');
            $xml .= '<w:p><w:pPr><w:spacing w:after="40"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="20"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $no . '. ' . $name . '</w:t></w:r></w:p>' . "\n";
            $no++;
        }

        $xml .= '<w:p><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";
        return $xml;
    }

    /**
     * Build SPJ multi-section layout with embedded photos, headings, and descriptions.
     */
    private function buildSpjSectionsXml(array $sections): string
    {
        $xml = '';
        $sectionNo = 0;

        foreach ($sections as $section) {
            $sectionNo++;
            $title = $this->esc($section['title'] ?? ('Bagian ' . $sectionNo));
            $desc = !empty($section['description']) ? $this->esc($section['description']) : '';
            $images = $section['images'] ?? [];

            // Page Break for each section
            $xml .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>' . "\n";

            // Section Heading Banner (solid green)
            $xml .= '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="left"/><w:spacing w:before="120" w:after="60"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="28"/><w:color w:val="164D3A"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">LAMPIRAN ' . $sectionNo . ': ' . mb_strtoupper($title) . '</w:t></w:r></w:p>' . "\n";

            if ($desc) {
                $xml .= '<w:p><w:pPr><w:spacing w:after="100"/></w:pPr>';
                $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:i/><w:sz w:val="20"/><w:color w:val="555555"/></w:rPr>';
                $xml .= '<w:t xml:space="preserve">' . $desc . '</w:t></w:r></w:p>' . "\n";
            }

            // Divider line
            $xml .= '<w:p><w:pPr><w:pBdr><w:bottom w:val="single" w:sz="12" w:space="1" w:color="164D3A"/></w:pBdr><w:spacing w:after="240"/></w:pPr>';
            $xml .= '<w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

            if (empty($images)) {
                $xml .= '<w:p><w:pPr><w:spacing w:after="160"/></w:pPr>';
                $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:i/><w:sz w:val="20"/><w:color w:val="888888"/></w:rPr>';
                $xml .= '<w:t xml:space="preserve">(Tidak ada berkas / foto yang dilampirkan pada kategori ini)</w:t></w:r></w:p>' . "\n";
                continue;
            }

            $imgIndex = 0;
            foreach ($images as $img) {
                if (empty($img['_rel_id']) || empty($img['path'])) {
                    continue;
                }
                $imgIndex++;
                $relId = $img['_rel_id'];
                $caption = !empty($img['caption']) ? $this->esc($img['caption']) : $this->esc($img['name'] ?? ('Foto ' . $imgIndex));

                // Image dimensions
                $dims = $this->getImageDimensions($img['path']);
                $cxEmu = $dims['cx'];
                $cyEmu = $dims['cy'];

                // Caption
                $xml .= '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:before="120" w:after="60"/></w:pPr>';
                $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="20"/><w:color w:val="164D3A"/></w:rPr>';
                $xml .= '<w:t xml:space="preserve">Foto ' . $sectionNo . '.' . $imgIndex . ' - ' . $title . ' (' . $caption . ')</w:t></w:r></w:p>' . "\n";

                // DrawingML inline image
                $xml .= '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="200"/></w:pPr>';
                $xml .= '<w:r>';
                $xml .= '<w:drawing>';
                $xml .= '<wp:inline distT="0" distB="0" distL="0" distR="0">';
                $xml .= '<wp:extent cx="' . $cxEmu . '" cy="' . $cyEmu . '"/>';
                $xml .= '<wp:docPr id="' . ($sectionNo * 1000 + $imgIndex) . '" name="Picture" descr="' . $caption . '"/>';
                $xml .= '<wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr>';
                $xml .= '<a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">';
                $xml .= '<a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">';
                $xml .= '<pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">';
                $xml .= '<pic:nvPicPr>';
                $xml .= '<pic:cNvPr id="' . ($sectionNo * 1000 + $imgIndex) . '" name="' . $caption . '"/>';
                $xml .= '<pic:cNvPicPr/>';
                $xml .= '</pic:nvPicPr>';
                $xml .= '<pic:blipFill>';
                $xml .= '<a:blip r:embed="' . $relId . '"/>';
                $xml .= '<a:stretch><a:fillRect/></a:stretch>';
                $xml .= '</pic:blipFill>';
                $xml .= '<pic:spPr>';
                $xml .= '<a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cxEmu . '" cy="' . $cyEmu . '"/></a:xfrm>';
                $xml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>';
                $xml .= '</pic:spPr>';
                $xml .= '</pic:pic>';
                $xml .= '</a:graphicData>';
                $xml .= '</a:graphic>';
                $xml .= '</wp:inline>';
                $xml .= '</w:drawing>';
                $xml .= '</w:r></w:p>' . "\n";
            }
        }

        return $xml;
    }

    /**
     * Build signature section for SPJ validation.
     */
    private function buildSignaturesTableXml(array $data): string
    {
        $creator = $this->esc($data['creator'] ?? 'Amil Pelaksana');
        $kota = 'Kota Gorontalo';
        $tanggal = \Carbon\Carbon::now()->isoFormat('D MMMM Y');

        $xml  = '<w:p><w:r><w:br w:type="page"/></w:r></w:p>' . "\n";
        $xml .= '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="center"/><w:spacing w:before="120" w:after="60"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="24"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">LEMBAR PENGESAHAN PERTANGGUNGJAWABAN</w:t></w:r></w:p>' . "\n";

        $xml .= '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="300"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="20"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">' . $kota . ', ' . $tanggal . '</w:t></w:r></w:p>' . "\n";

        $xml .= '<w:tbl>' . "\n";
        $xml .= '<w:tblPr><w:tblW w:w="5000" w:type="pct"/><w:jc w:val="center"/>';
        $xml .= '<w:tblBorders><w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/><w:insideH w:val="none"/><w:insideV w:val="none"/></w:tblBorders></w:tblPr>' . "\n";
        $xml .= '<w:tblGrid><w:gridCol w:w="4500"/><w:gridCol w:w="4500"/></w:tblGrid>' . "\n";

        // Row 1: Header Jabatan
        $xml .= '<w:tr>';
        $xml .= '<w:tc><w:tcPr><w:tcW w:w="4500" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="22"/></w:rPr><w:t xml:space="preserve">Mengetahui,&#10;Pimpinan BAZNAS Kota Gorontalo</w:t></w:r></w:p></w:tc>';
        $xml .= '<w:tc><w:tcPr><w:tcW w:w="4500" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="22"/></w:rPr><w:t xml:space="preserve">Pelaksana Kegiatan,&#10;Amil BAZNAS Kota Gorontalo</w:t></w:r></w:p></w:tc>';
        $xml .= '</w:tr>' . "\n";

        // Row 2: Space for signature
        $xml .= '<w:tr><w:tc><w:p><w:pPr><w:spacing w:before="1200" w:after="800"/></w:pPr><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p></w:tc><w:tc><w:p><w:pPr><w:spacing w:before="1200" w:after="800"/></w:pPr><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p></w:tc></w:tr>' . "\n";

        // Row 3: Nama Pejabat / Amil
        $xml .= '<w:tr>';
        $xml .= '<w:tc><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:u w:val="single"/><w:sz w:val="22"/></w:rPr><w:t xml:space="preserve">( .................................................... )</w:t></w:r></w:p></w:tc>';
        $xml .= '<w:tc><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:u w:val="single"/><w:sz w:val="22"/></w:rPr><w:t xml:space="preserve">( ' . $creator . ' )</w:t></w:r></w:p></w:tc>';
        $xml .= '</w:tr>' . "\n";

        $xml .= '</w:tbl>' . "\n";
        $xml .= '<w:p><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    private function buildFooterXml(array $data): string
    {
        $creator = $this->esc($data['creator'] ?? 'System');
        $createdAt = $this->esc($data['created_at'] ?? '-');
        $printedAt = $this->esc(date('d/m/Y H:i'));

        $xml  = '<w:p><w:pPr><w:pStyle w:val="FooterStyle"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="18"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Dicetak pada: ' . $printedAt . ' WITA</w:t></w:r></w:p>' . "\n";

        $xml .= '<w:p><w:pPr><w:pStyle w:val="FooterStyle"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="18"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Data diinput oleh: ' . $creator . ' pada ' . $createdAt . '</w:t></w:r></w:p>' . "\n";

        $xml .= '<w:p><w:pPr><w:pStyle w:val="FooterStyle"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="18"/><w:color w:val="666666"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">Sistem Informasi Arsip Penerima dan Penyaluran Zakat (SIAPZ)</w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    /**
     * Build a dynamic multi-column data grid table in Word XML.
     * $grid = [
     *   'heading' => 'DAFTAR RINCIAN HARGA BAHAN',
     *   'headers' => ['Kolom 1', 'Kolom 2', ...],
     *   'rows'    => [['val1', 'val2', ...], ...]
     * ]
     */
    private function buildDataGridTableXml(array $grid): string
    {
        $headers  = $grid['headers'] ?? [];
        $rows     = $grid['rows'] ?? [];
        $heading  = $grid['heading'] ?? 'RINCIAN DATA TABEL PROGRAM';
        $subtitle = $grid['subtitle'] ?? '';

        if (empty($headers)) {
            return '';
        }

        $xml  = '<w:p><w:pPr><w:pStyle w:val="Heading2"/><w:jc w:val="left"/><w:spacing w:before="200" w:after="40"/></w:pPr>';
        $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="23"/><w:color w:val="164D3A"/></w:rPr>';
        $xml .= '<w:t xml:space="preserve">' . $this->esc($heading) . '</w:t></w:r></w:p>' . "\n";

        if ($subtitle !== '') {
            $xml .= '<w:p><w:pPr><w:jc w:val="left"/><w:spacing w:before="0" w:after="80"/></w:pPr>';
            $xml .= '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:sz w:val="20"/><w:color w:val="334155"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $this->esc($subtitle) . '</w:t></w:r></w:p>' . "\n";
        }

        // Calculate column widths (total width ~9000 dxa)
        $colCount = count($headers) + 1; // +1 for "No" column
        $noWidth  = 500;
        $remWidth = max(1200, (int) floor((8500) / max(1, count($headers))));

        $xml .= '<w:tbl>' . "\n";
        $xml .= '<w:tblPr><w:tblStyle w:val="TableGrid"/><w:tblW w:w="5000" w:type="pct"/>';
        $xml .= '<w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/></w:tblPr>' . "\n";

        $xml .= '<w:tblGrid><w:gridCol w:w="' . $noWidth . '"/>';
        foreach ($headers as $_) {
            $xml .= '<w:gridCol w:w="' . $remWidth . '"/>';
        }
        $xml .= '</w:tblGrid>' . "\n";

        // Header Row
        $xml .= '<w:tr>';
        $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $noWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="164D3A"/><w:vAlign w:val="center"/></w:tcPr>';
        $xml .= '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="0"/></w:pPr><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="19"/></w:rPr><w:t xml:space="preserve">No</w:t></w:r></w:p></w:tc>';

        foreach ($headers as $hdr) {
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $remWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="164D3A"/><w:vAlign w:val="center"/></w:tcPr>';
            $xml .= '<w:p><w:pPr><w:spacing w:after="0"/></w:pPr><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="19"/></w:rPr>';
            $xml .= '<w:t xml:space="preserve">' . $this->esc((string) $hdr) . '</w:t></w:r></w:p></w:tc>';
        }
        $xml .= '</w:tr>' . "\n";

        // Data Rows
        if (empty($rows)) {
            $xml .= '<w:tr>';
            $xml .= '<w:tc><w:tcPr><w:gridSpan w:val="' . $colCount . '"/></w:tcPr>';
            $xml .= '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:i/><w:sz w:val="19"/><w:color w:val="777777"/></w:rPr><w:t xml:space="preserve">(Belum ada baris data pada tabel ini)</w:t></w:r></w:p></w:tc>';
            $xml .= '</w:tr>' . "\n";
        } else {
            foreach ($rows as $rIdx => $rowCells) {
                $fill = ($rIdx % 2 === 1) ? 'F3F8F4' : 'FFFFFF';
                $xml .= '<w:tr>';
                // No column
                $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $noWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="' . $fill . '"/><w:vAlign w:val="center"/></w:tcPr>';
                $xml .= '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="0"/></w:pPr><w:r><w:rPr><w:sz w:val="19"/></w:rPr><w:t xml:space="preserve">' . ($rIdx + 1) . '</w:t></w:r></w:p></w:tc>';

                foreach (array_values($rowCells) as $cellVal) {
                    $xml .= '<w:tc><w:tcPr><w:tcW w:w="' . $remWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="' . $fill . '"/><w:vAlign w:val="center"/></w:tcPr>';
                    $xml .= '<w:p><w:pPr><w:spacing w:after="0"/></w:pPr><w:r><w:rPr><w:sz w:val="19"/></w:rPr>';
                    $xml .= '<w:t xml:space="preserve">' . $this->esc((string) ($cellVal !== null && $cellVal !== '' ? $cellVal : '-')) . '</w:t></w:r></w:p></w:tc>';
                }
                $xml .= '</w:tr>' . "\n";
            }
        }

        $xml .= '</w:tbl>' . "\n";
        $xml .= '<w:p><w:r><w:t xml:space="preserve"> </w:t></w:r></w:p>' . "\n";

        return $xml;
    }

    /**
     * Extract tables or structured rows from a .docx Word file.
     * Returns ['headers' => [...], 'rows' => [[...], ...]] or empty array if not parseable.
     */
    public static function extractTablesFromDocx(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $xmlContent = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xmlContent) {
            return [];
        }

        $dom = new \DOMDocument();
        @$dom->loadXML($xmlContent);
        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $tables = $xpath->query('//w:tbl');
        $bestRows = [];

        // Find the data table (skip 2-column metadata or signature tables if a larger data table exists)
        foreach ($tables as $tbl) {
            $trList = $xpath->query('./w:tr', $tbl);
            $parsedTable = [];
            foreach ($trList as $tr) {
                $tcList = $xpath->query('./w:tc', $tr);
                $rowVals = [];
                foreach ($tcList as $tc) {
                    $tNodes = $xpath->query('.//w:t', $tc);
                    $cellText = '';
                    foreach ($tNodes as $tNode) {
                        $cellText .= $tNode->nodeValue;
                    }
                    $rowVals[] = trim($cellText);
                }
                if (!empty(array_filter($rowVals, fn($v) => $v !== ''))) {
                    $parsedTable[] = $rowVals;
                }
            }

            if (count($parsedTable) >= 2) {
                // Prefer tables with >= 3 columns or more rows
                if (empty($bestRows) || count($parsedTable[0]) > count($bestRows[0]) || count($parsedTable) > count($bestRows)) {
                    $bestRows = $parsedTable;
                }
            }
        }

        if (count($bestRows) >= 2) {
            $headerRow = $bestRows[0];
            // If first column is 'No' or 'NO', we can strip it if all subsequent rows have numeric index in col 0
            $stripFirstNo = (count($headerRow) > 2 && in_array(mb_strtolower(trim($headerRow[0])), ['no', 'no.', 'nomor']));
            if ($stripFirstNo) {
                array_shift($headerRow);
            }

            $headers = [];
            foreach ($headerRow as $idx => $h) {
                $colName = trim($h) !== '' ? trim($h) : ('Kolom ' . ($idx + 1));
                $unique = $colName;
                $c = 2;
                while (in_array($unique, $headers)) {
                    $unique = $colName . ' ' . $c++;
                }
                $headers[] = $unique;
            }

            $dataRows = [];
            foreach (array_slice($bestRows, 1) as $r) {
                if ($stripFirstNo && count($r) > count($headers)) {
                    array_shift($r);
                }
                $assoc = [];
                $hasVal = false;
                foreach ($headers as $i => $colName) {
                    $val = trim((string) ($r[$i] ?? ''));
                    $assoc[$colName] = $val;
                    if ($val !== '') {
                        $hasVal = true;
                    }
                }
                if ($hasVal) {
                    $dataRows[] = $assoc;
                }
            }

            if (!empty($headers) && !empty($dataRows)) {
                return [
                    'headers' => $headers,
                    'rows'    => $dataRows,
                ];
            }
        }

        // Fallback: extract paragraphs if no table found
        $pNodes = $xpath->query('//w:body/w:p');
        $lines = [];
        foreach ($pNodes as $p) {
            $tNodes = $xpath->query('.//w:t', $p);
            $line = '';
            foreach ($tNodes as $t) {
                $line .= $t->nodeValue;
            }
            $line = trim($line);
            if ($line !== '') {
                $lines[] = $line;
            }
        }

        if (!empty($lines)) {
            $headers = ['Kategori / Bagian', 'Isi Rincian Dokumen Word', 'Keterangan'];
            $dataRows = [];
            foreach ($lines as $idx => $ln) {
                if (str_contains($ln, ':')) {
                    [$k, $v] = array_map('trim', explode(':', $ln, 2));
                    $dataRows[] = [
                        'Kategori / Bagian' => $k ?: ('Baris ' . ($idx + 1)),
                        'Isi Rincian Dokumen Word' => $v,
                        'Keterangan' => 'Diekstrak dari Word (.docx)',
                    ];
                } else {
                    $dataRows[] = [
                        'Kategori / Bagian' => 'Butir ' . ($idx + 1),
                        'Isi Rincian Dokumen Word' => $ln,
                        'Keterangan' => 'Diekstrak dari Word (.docx)',
                    ];
                }
            }

            return [
                'headers' => $headers,
                'rows'    => $dataRows,
            ];
        }

        return [];
    }

    // ─── Helpers ──────────────────────────────────────────────────

    /**
     * Escape text for XML content.
     */
    private function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Check if a file path points to a supported image.
     */
    private function isImageFile(string $path): bool
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']);
    }

    /**
     * Get image dimensions in EMUs (English Metric Units).
     * 1 inch = 914400 EMU. Max width = 15cm (~5905512 EMU).
     */
    private function getImageDimensions(string $path): array
    {
        $maxWidthEmu = 5400000; // ~14.5cm
        $defaultCx = 5400000;
        $defaultCy = 3600000;

        if (!file_exists($path)) {
            return ['cx' => $defaultCx, 'cy' => $defaultCy];
        }

        $info = @getimagesize($path);
        if (!$info || $info[0] <= 0 || $info[1] <= 0) {
            return ['cx' => $defaultCx, 'cy' => $defaultCy];
        }

        $widthPx  = $info[0];
        $heightPx = $info[1];

        // Convert pixels to EMU (assume 96 DPI)
        $cxEmu = (int)($widthPx * 914400 / 96);
        $cyEmu = (int)($heightPx * 914400 / 96);

        // Scale down if wider than max
        if ($cxEmu > $maxWidthEmu) {
            $ratio = $maxWidthEmu / $cxEmu;
            $cxEmu = $maxWidthEmu;
            $cyEmu = (int)($cyEmu * $ratio);
        }

        return ['cx' => $cxEmu, 'cy' => $cyEmu];
    }

    /**
     * Clean up temp file on destruction.
     */
    public function __destruct()
    {
        // Don't delete temp file here — caller downloads it then deletes
    }
}
