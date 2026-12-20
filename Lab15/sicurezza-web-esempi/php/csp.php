<?php require 'db.php';
// CSP come difesa in profondità: la pagina ha un XSS riflesso (di proposito NON facciamo escaping)
// e confrontiamo cosa succede senza CSP, con una CSP debole e con una CSP basata su nonce.
$modo = in_array($_GET['csp'] ?? '', ['1', '2'], true) ? $_GET['csp'] : '0';
$q = $_GET['q'] ?? 'gatti';

// >>> header
$nonce = base64_encode(random_bytes(16));      // nuovo a ogni richiesta: l'attaccante non lo conosce
if ($modo === '1') {
    // DEBOLE: 'unsafe-inline' permette qualunque script inline, anche quello iniettato
    header("Content-Security-Policy: script-src 'self' 'unsafe-inline'");
} elseif ($modo === '2') {
    // FORTE: eseguo solo gli script che hanno il nonce giusto; niente onerror=, niente <script> iniettati
    header("Content-Security-Policy: script-src 'nonce-$nonce'; object-src 'none'; base-uri 'none'");
}
// <<< header

$nomi = ['0' => 'nessuna CSP', '1' => 'CSP debole', '2' => 'CSP con nonce'];
$attacco = '<img src=x onerror="alert(\'XSS: \' + document.cookie)">';
$url = fn($m, $query) => 'csp.php?csp=' . $m . '&q=' . urlencode($query);
$menu = '';
foreach ($nomi as $m => $n) {
    $menu .= ((string)$m === $modo ? "<b>$n</b>" : "<a href='" . e($url($m, $q)) . "'>$n</a>") . ' &middot; ';
}
pagina('CSP: ' . $nomi[$modo], "
<p>" . rtrim($menu, ' &middot; ') . "</p>
<form><input type='hidden' name='csp' value='" . e($modo) . "'>
<label>Cerca <input name='q' value='" . e($q) . "'></label> <button>Cerca</button></form>
<!-- >>> riflesso -->
<p>Risultati per: $q</p>
<!-- <<< riflesso -->
<!-- >>> legittimo -->
<p id='stato' class='bad'>Lo script legittimo della pagina NON è stato eseguito.</p>
<script nonce='$nonce'>
  const s = document.getElementById('stato');
  s.textContent = 'Lo script legittimo (con il nonce) è stato eseguito.';
  s.className = 'ok';
</script>
<!-- <<< legittimo -->
<p>Prova l'attacco: <a href='" . e($url($modo, $attacco)) . "'>cerca <code>" . e($attacco) . "</code></a>
e apri la console del browser (F12) per leggere i messaggi della CSP.</p>
<p>Nonce di questa risposta: <code>" . e($nonce) . "</code> (ricarica: cambia ogni volta). <a href='spiega_csp.php'>Spiegazione</a></p>");
