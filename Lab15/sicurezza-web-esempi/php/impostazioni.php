<?php require 'db.php';
// Bersaglio del clickjacking: un'azione che si fa con un solo click (e ha pure il token CSRF!).
// Con ?safe=1 la pagina vieta di essere mostrata dentro un iframe di un altro sito.
$safe = isset($_GET['safe']);
// >>> header
if ($safe) {
    header('X-Frame-Options: DENY');                         // header storico, capito da tutti i browser
    header("Content-Security-Policy: frame-ancestors 'none'"); // versione moderna (CSP)
}
// <<< header
$u = richiedi_login('Impostazioni');
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    db()->prepare('UPDATE users SET profilo_pubblico = ? WHERE id = ?')
        ->execute([(int)($_POST['pubblico'] ?? 0), $u['id']]);
    $u = utente();
}
$q = $safe ? '?safe=1' : '';
$pub = (int)$u['profilo_pubblico'];
pagina('Impostazioni di ' . $u['username'] . ($safe ? ' (protetta)' : ''), "
<p>Profilo pubblico: <b class='" . ($pub ? 'bad' : 'ok') . "'>" . ($pub ? 'SÌ, tutti vedono le tue foto' : 'no') . "</b></p>
<!-- >>> form -->
<form method='post' action='impostazioni.php$q' id='bottone'>
  <input type='hidden' name='csrf_token' value='" . e($_SESSION['csrf_token']) . "'>
  <input type='hidden' name='pubblico' value='" . ($pub ? 0 : 1) . "'>
  <button style='font-size:1.2rem;padding:1rem 1.5rem;width:16rem'>"
    . ($pub ? 'Rendi privato il profilo' : 'Rendi PUBBLICO il profilo') . "</button>
</form>
<!-- <<< form -->
<p>Pagina dell'attaccante: <a href='http://localhost:9000/clickjacking.html'>http://localhost:9000/clickjacking.html</a>
&middot; <a href='spiega_clickjacking.php'>Spiegazione</a></p>
<div style='height:100vh'></div>");
