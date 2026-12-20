<?php require 'db.php';
// Cookie di sessione: chi ha il cookie È l'utente. Qui si vede cosa può leggere JavaScript
// e si accendono/spengono gli attributi HttpOnly, SameSite (e Secure, che serve HTTPS).

// >>> toggle
// Passo 1: memorizzo la scelta in un cookie di configurazione e ricarico la pagina.
if (isset($_GET['protetti'])) {
    setcookie('cookie_protetti', $_GET['protetti'] === '1' ? '1' : '0', ['path' => '/', 'httponly' => true]);
    header('Location: cookie_sessione.php?rigenera=1');
    exit;
}
// Passo 2: alla richiesta successiva db.php ha già impostato i nuovi attributi;
// rigenero l'id così il browser riceve un nuovo Set-Cookie con quegli attributi.
if (isset($_GET['rigenera'])) {
    session_regenerate_id(true);
    header('Location: cookie_sessione.php');
    exit;
}
// <<< toggle

$protetti = ($_COOKIE['cookie_protetti'] ?? '') === '1';
$p = session_get_cookie_params();
$u = utente();
$attr = 'HttpOnly: <b>' . ($p['httponly'] ? 'sì' : 'no') . '</b> &middot; SameSite: <b>' . e($p['samesite'] ?: '(non impostato)')
      . '</b> &middot; Secure: <b>' . ($p['secure'] ? 'sì' : 'no') . '</b>';
pagina('Cookie di sessione', "
<p>Utente collegato: <b>" . ($u ? e($u['username']) : 'nessuno') . "</b>"
 . ($u ? '' : " (fai il <a href='login_sicuro.php'>login</a> come alice)") . "</p>
<p>Id di sessione visto dal <b>server</b>: <code>" . e(session_id()) . "</code></p>
<p>Attributi del cookie <code>" . e(session_name()) . "</code>: $attr</p>
<p>Cosa vede <b>JavaScript</b> in <code>document.cookie</code>:</p>
<pre id='js'>(JavaScript disattivato?)</pre>
<script>document.getElementById('js').textContent = document.cookie || '(niente: il cookie di sessione è HttpOnly)';</script>
<p>Modalità attuale: " . ($protetti
    ? "<b class='ok'>cookie protetti</b> &middot; <a href='cookie_sessione.php?protetti=0'>torna ai valori di default di PHP</a>"
    : "<b class='bad'>default di PHP (cookie leggibile da JavaScript)</b> &middot; <a href='cookie_sessione.php?protetti=1'>attiva HttpOnly + SameSite=Lax</a>") . "</p>
<p>Prova il furto del cookie con il <a href='guestbook.php'>guestbook vulnerabile</a>
e il server dell'attaccante (<a href='http://127.0.0.1:9000/ruba.php'>registro dei cookie rubati</a>).
I passaggi sono nella <a href='spiega_cookie.php'>spiegazione</a>.</p>");
