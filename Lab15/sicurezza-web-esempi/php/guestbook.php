<?php require 'db.php';
// XSS memorizzato: il commento malevolo viene salvato nel DB e colpisce ogni visitatore.
$safe = isset($_GET['safe']);
// >>> csp
if ($safe) {
    // Difesa in profondità: Content Security Policy che blocca gli script inline
    header("Content-Security-Policy: script-src 'self'; object-src 'none'; base-uri 'none'");
}
// <<< csp
// >>> salva
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Salviamo il testo così com'è (con prepared statement): l'escaping si fa in OUTPUT
    db()->prepare('INSERT INTO comments (author, body) VALUES (?, ?)')
        ->execute([$_POST['author'] ?? '', $_POST['body'] ?? '']);
    header('Location: guestbook.php' . ($safe ? '?safe=1' : ''));   // Post/Redirect/Get
    exit;
}
// <<< salva
// >>> stampa
$lista = '';
foreach (db()->query('SELECT author, body FROM comments ORDER BY id') as $c) {
    $lista .= $safe ? '<li><b>' . e($c['author']) . '</b>: ' . e($c['body']) . '</li>'
                    : '<li><b>' . $c['author'] . '</b>: ' . $c['body'] . '</li>';
}
// <<< stampa
pagina('Guestbook (' . ($safe ? 'sicuro' : 'VULNERABILE') . ')', "
<p><a href='guestbook.php'>vulnerabile</a> &middot; <a href='guestbook.php?safe=1'>sicuro</a></p>
<ul>$lista</ul>
<form method='post' action='guestbook.php" . ($safe ? '?safe=1' : '') . "'>
  <p><label>Nome <input name='author'></label></p>
  <p><label>Commento<br><textarea name='body' rows='3' cols='50'></textarea></label></p>
  <button>Pubblica</button>
</form>
<p>Prova a pubblicare: <code>" . e('<script>alert("rubo " + document.cookie)</script>') . "</code></p>");
