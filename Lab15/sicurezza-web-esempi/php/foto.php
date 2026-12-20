<?php require 'db.php';
// Controllo di accesso: l'id nell'URL lo sceglie l'utente, quindi va SEMPRE verificato sul server.
// Prova da alice: foto.php?id=3 (è di Bob). Aggiungi &vuln=1 per vedere la versione senza controllo.
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    pagina('Foto', "<p>Devi fare il <a href='login_sicuro.php'>login</a>.</p>");
    exit;
}
$id = (int)($_GET['id'] ?? 0);
// >>> query
if (isset($_GET['vuln'])) {
    // VULNERABILE (IDOR): cerca solo per id
    $stmt = db()->prepare('SELECT id, owner_id, title FROM photos WHERE id = ?');
    $stmt->execute([$id]);
} else {
    // SICURO: la foto deve appartenere all'utente della sessione
    $stmt = db()->prepare('SELECT id, owner_id, title FROM photos WHERE id = ? AND owner_id = ?');
    $stmt->execute([$id, $_SESSION['user_id']]);
}
$foto = $stmt->fetch();
// <<< query
if (!$foto) {
    http_response_code(404);   // 404 e non 403: non riveliamo che la risorsa esiste
    pagina('Foto', "<p>Foto non trovata.</p>");
    exit;
}
pagina('Foto #' . $foto['id'], "<p>Titolo: <b>" . e($foto['title']) . "</b> (proprietario: utente " . (int)$foto['owner_id'] . ")</p>
<p>Prova <a href='foto.php?id=3'>foto.php?id=3</a> e <a href='foto.php?id=3&amp;vuln=1'>foto.php?id=3&amp;vuln=1</a>.</p>");
