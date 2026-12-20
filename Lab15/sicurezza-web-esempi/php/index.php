<?php require 'db.php'; db();
$utente = $_SESSION['username'] ?? null;
pagina('Esempi di sicurezza Web (PHP)', "
<p>Utente collegato: <b>" . ($utente ? e($utente) : 'nessuno') . "</b>
" . ($utente ? " &middot; <a href='logout.php'>logout</a>" : '') . "</p>
<ol>
<li><b>SQL injection</b>: <a href='login_vulnerabile.php'>login vulnerabile</a> e <a href='login_sicuro.php'>login sicuro</a>
  &middot; <a href='spiega_sql_injection.php'>spiegazione passo per passo</a></li>
<li><b>Hash delle password</b>: <a href='password_demo.php'>MD5 e password_hash()</a>
  &middot; <a href='spiega_password.php'>spiegazione passo per passo</a></li>
<li><b>XSS riflesso</b>: <a href='xss_riflesso.php?name=Alice'>saluto con il nome nell'URL</a>
  &middot; <a href='spiega_xss_riflesso.php'>spiegazione passo per passo</a></li>
<li><b>XSS memorizzato</b>: <a href='guestbook.php'>guestbook</a>
  &middot; <a href='spiega_xss_memorizzato.php'>spiegazione passo per passo</a></li>
<li><b>Controllo di accesso (IDOR)</b>: <a href='foto.php?id=1'>foto.php?id=1</a> (serve il login)
  &middot; <a href='spiega_idor.php'>spiegazione passo per passo</a></li>
</ol>
<h2>Altri attacchi</h2>
<p>Alcuni esempi usano un secondo server che fa la parte del sito dell'attaccante. Dalla cartella principale degli esempi:
<code>php -S 127.0.0.1:9000 -t attaccante</code>.</p>
<ol start='6'>
<li><b>CSRF</b>: <a href='cambia_email.php'>cambia email (vulnerabile)</a> e <a href='cambia_email_sicuro.php'>con token</a>
  &middot; <a href='spiega_csrf.php'>spiegazione passo per passo</a></li>
<li><b>Furto del cookie di sessione</b>: <a href='cookie_sessione.php'>cookie di sessione</a>, HttpOnly, Secure, SameSite, <code>session_regenerate_id()</code>
  &middot; <a href='spiega_cookie.php'>spiegazione passo per passo</a></li>
<li><b>Path traversal</b>: <a href='download.php?file=programma.txt'>documenti del corso</a>
  &middot; <a href='spiega_path_traversal.php'>spiegazione passo per passo</a></li>
<li><b>Upload di file malevoli</b>: <a href='upload.php'>upload vulnerabile</a> e <a href='upload_sicuro.php'>protetto</a>
  &middot; <a href='spiega_upload.php'>spiegazione passo per passo</a></li>
<li><b>Content Security Policy</b>: <a href='csp.php'>lo stesso XSS con e senza CSP</a>
  &middot; <a href='spiega_csp.php'>spiegazione passo per passo</a></li>
<li><b>Open redirect</b>: <a href='vai.php?url=http://127.0.0.1:9000/finto-login.html'>vai.php?url=...</a>
  &middot; <a href='spiega_open_redirect.php'>spiegazione passo per passo</a></li>
<li><b>Clickjacking</b>: <a href='impostazioni.php'>impostazioni</a> e <a href='http://localhost:9000/clickjacking.html'>pagina dell'attaccante</a>
  &middot; <a href='spiega_clickjacking.php'>spiegazione passo per passo</a></li>
</ol>
<h2>Esempi JavaScript (cartella <code>js/</code>)</h2>
<p>Sono file statici: si aprono direttamente nel browser con un doppio clic.</p>
<ol start='13'>
<li><b>XSS nel DOM</b>: <code>js/xss-dom.html</code> &middot; <a href='spiega_xss_dom.php'>spiegazione passo per passo</a></li>
<li><b>Crittografia giocattolo</b> (Cesare, frequenze, Vigenère, Friedman, Diffie-Hellman, RSA, SHA-256): <code>js/index.html</code>
  &middot; <a href='spiega_crittografia.php'>spiegazione passo per passo</a></li>
</ol>
<p>Utenti di prova: <code>alice / alice123</code>, <code>bob / bob123</code>.
Per ripartire da zero cancella <code>demo.sqlite</code> (e le cartelle <code>uploads/</code> e <code>../archivio_upload/</code>).</p>");
