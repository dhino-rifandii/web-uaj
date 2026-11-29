<?php
// includes/docx_parser.php
// Pure native PHP parser for Microsoft Word .docx documents (Hostinger Shared Hosting Compatible)

function extractDocxText($filePath) {
    if (!file_exists($filePath) || !is_readable($filePath)) {
        return ['error' => 'Berkas tidak ditemukan atau tidak dapat dibaca.'];
    }

    if (!class_exists('ZipArchive')) {
        return ['error' => 'Ekstensi PHP ZipArchive tidak aktif pada server ini.'];
    }

    $zip = new ZipArchive();
    $res = $zip->open($filePath);
    if ($res !== true) {
        return ['error' => 'Format berkas rusak atau bukan format .docx yang valid.'];
    }

    $xml = $zip->getFromName('word/document.xml');
    $zip->close();

    if ($xml === false) {
        return ['error' => 'Dokumen Word tidak memiliki word/document.xml.'];
    }

    $dom = new DOMDocument();
    @$dom->loadXML($xml, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);

    $paragraphs = [];
    $pNodes = $dom->getElementsByTagName('p');

    foreach ($pNodes as $p) {
        $tNodes = $p->getElementsByTagName('t');
        $pText = '';
        foreach ($tNodes as $t) {
            $pText .= $t->nodeValue;
        }
        $pText = trim($pText);
        if ($pText !== '') {
            $paragraphs[] = $pText;
        }
    }

    if (empty($paragraphs)) {
        return ['error' => 'Dokumen Word kosong atau tidak memiliki paragraf teks.'];
    }

    $title = '';
    $excerpt = '';
    $contentParagraphs = [];

    if (count($paragraphs) > 0) {
        if (mb_strlen($paragraphs[0]) < 160) {
            $title = array_shift($paragraphs);
        } else {
            $title = mb_substr($paragraphs[0], 0, 80) . '...';
        }
    }

    if (count($paragraphs) > 0) {
        $excerpt = $paragraphs[0];
        if (mb_strlen($excerpt) > 220) {
            $excerpt = mb_substr($excerpt, 0, 200) . '...';
        }
        $contentParagraphs = $paragraphs;
    } else {
        $contentParagraphs = [$title];
    }

    $content = implode("\n\n", $contentParagraphs);

    return [
        'success' => true,
        'title' => $title,
        'excerpt' => $excerpt,
        'content' => $content,
        'paragraph_count' => count($contentParagraphs) + ($title ? 1 : 0)
    ];
}
