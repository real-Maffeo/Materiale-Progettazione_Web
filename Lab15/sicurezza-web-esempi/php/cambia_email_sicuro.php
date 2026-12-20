<?php require 'db.php';
// PROTETTO da CSRF: token segreto legato alla sessione, solo POST.
$u = richiedi_login('Cambia email (protetto)');
$msg = '';
// >>> token
// 1. Un token casuale per sessione, che un altro sito non può conoscere
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
// <<< token
// >>> verifica
// 2. Le modifiche si fanno solo in POST, e solo se il token inviato coincide
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        $msg = "<p class='ok'>Richiesta rifiutata: token CSRF mancante o sbagliato.</p>";
    } else {
        db()->prepare('UPDATE users SET email = ? WHERE id = ?')
            ->execute([$_POST['email'] ?? '', $u['id']]);
        $msg = "<p class='ok'>Email cambiata in <b>" . e($_POST['email'] ?? '') . "</b></p>";
    }
}
// <<< verifica
$u = utente();
$token = e($_SESSION['csrf_token']);
pagina('Cambia email (protetto da CSRF)', "
<p>Utente: <b>" . e($u['username']) . "</b> &middot; email attuale: <b>" . e($u['email']) . "</b></p>
$msg
<!-- >>> form-sicuro -->
<form method='post' action='cambia_email_sicuro.php'>
  <input type='hidden' name='csrf_token' value='$token'>
  <label>Nuova email <input name='email' type='email' required></label>
  <button>Salva</button>
</form>
<!-- <<< form-sicuro -->
<p>Il token è nel campo nascosto del form (guardalo con &laquo;Visualizza sorgente&raquo;). La pagina
<a href='http://127.0.0.1:9000/csrf.html'>csrf.html</a> dell'attaccante non può leggerlo, quindi i suoi attacchi falliscono.</p>
<p><a href='spiega_csrf.php'>Spiegazione</a> &middot; <a href='cambia_email.php'>versione vulnerabile</a></p>");
