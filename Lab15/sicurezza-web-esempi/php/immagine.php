<?php
// Serve un'immagine dall'archivio fuori dalla radice del sito.
// >>> servi
$nome = basename($_GET['f'] ?? '');
$file = dirname(__DIR__) . '/archivio_upload/' . $nome;
if (!preg_match('/^[0-9a-f]{32}\.(png|jpg|gif)$/', $nome) || !is_file($file)) {
    http_response_code(404);
    exit('Immagine non trovata');
}
header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($file));
header('X-Content-Type-Options: nosniff');     // il browser non deve "indovinare" il tipo
header("Content-Security-Policy: default-src 'none'");
readfile($file);                               // readfile() legge i byte: NON esegue il PHP
// <<< servi
