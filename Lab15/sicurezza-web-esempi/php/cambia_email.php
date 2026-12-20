<?php require 'db.php';
// VULNERABILE a CSRF: basta che il browser invii il cookie di sessione e l'email cambia.
// Nessun token, e per di più accetta anche richieste GET ($_REQUEST).
$u = richiedi_login('Cambia email (VULNERABILE)');
$msg = '';
// >>> vulnerabile
if (isset($_REQUEST['email'])) {
    // L'unica "prova" che la richiesta viene dall'utente è il cookie di sessione,
    // che il browser allega da solo anche se la richiesta parte da un altro sito.
    db()->prepare('UPDATE users SET email = ? WHERE id = ?')
        ->execute([$_REQUEST['email'], $u['id']]);
    $msg = "<p class='bad'>Email cambiata in <b>" . e($_REQUEST['email']) . "</b></p>";
}
// <<< vulnerabile
$u = utente();
pagina('Cambia email (VULNERABILE a CSRF)', "
<p>Utente: <b>" . e($u['username']) . "</b> &middot; email attuale: <b>" . e($u['email']) . "</b></p>
$msg
<!-- >>> form-vulnerabile -->
<form method='post' action='cambia_email.php'>
  <label>Nuova email <input name='email' type='email' required></label>
  <button>Salva</button>
</form>
<!-- <<< form-vulnerabile -->
<p>Ora apri la pagina dell'attaccante: <a href='http://127.0.0.1:9000/csrf.html'>http://127.0.0.1:9000/csrf.html</a>
(serve il secondo server, vedi la <a href='spiega_csrf.php'>spiegazione</a>).</p>
<p>Versione protetta: <a href='cambia_email_sicuro.php'>cambia_email_sicuro.php</a></p>");
