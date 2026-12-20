<?php require 'db.php';
// Path traversal: il nome del file arriva dall'URL e viene usato per costruire un percorso.
// Prova: download.php?file=../db.php   e poi   download.php?file=../db.php&safe=1
$safe = isset($_GET['safe']);
$file = $_GET['file'] ?? 'programma.txt';
$cartella = __DIR__ . '/documenti/';

if (!$safe) {
// >>> vulnerabile
    // VULNERABILE: "../" fa uscire dalla cartella documenti/
    $percorso = $cartella . $file;
    $contenuto = @file_get_contents($percorso);
// <<< vulnerabile
} else {
// >>> sicuro
    // SICURO, tre controlli:
    // 1. basename() toglie qualsiasi cartella: "../db.php" diventa "db.php"
    $nome = basename($file);
    // 2. whitelist: solo i file che sono davvero in documenti/ (e solo .txt)
    $ammessi = array_map('basename', glob($cartella . '*.txt'));
    // 3. realpath() risolve link e "..": il risultato deve stare dentro documenti/
    $percorso = realpath($cartella . $nome);
    if (in_array($nome, $ammessi, true) && $percorso !== false
            && str_starts_with($percorso, realpath($cartella) . DIRECTORY_SEPARATOR)) {
        $contenuto = file_get_contents($percorso);
    } else {
        $contenuto = false;
    }
// <<< sicuro
}

$link = fn($f) => "<a href='download.php?file=" . e(urlencode($f)) . ($safe ? '&amp;safe=1' : '') . "'>" . e($f) . "</a>";
if ($contenuto === false) http_response_code(404);
pagina('Documenti (' . ($safe ? 'sicuro' : 'VULNERABILE a path traversal') . ')', "
<p><a href='download.php?file=" . e(urlencode($file)) . "'>vulnerabile</a> &middot;
   <a href='download.php?file=" . e(urlencode($file)) . "&amp;safe=1'>sicuro</a></p>
<p>Documenti del corso: " . $link('programma.txt') . " &middot; " . $link('orari.txt') . "</p>
<p>Richiesto: <code>" . e($file) . "</code>" . ($safe ? '' : " &rArr; percorso: <code>" . e($percorso) . "</code>") . "</p>
" . ($contenuto === false ? "<p class='ok'>File non trovato.</p>" : "<pre>" . e($contenuto) . "</pre>") . "
<p>Prova: " . $link('../db.php') . " &middot; " . $link('../demo.sqlite') . " &middot; " . $link('../../README.md') . "</p>
<p><a href='spiega_path_traversal.php'>Spiegazione</a></p>");
