<?php require 'db.php';
$pw = $_GET['pw'] ?? 'password';

// >>> hash
$t = microtime(true); $md5 = md5($pw);  $tMd5 = (microtime(true) - $t) * 1000;
$t = microtime(true); $h1 = password_hash($pw, PASSWORD_DEFAULT); $tBc = (microtime(true) - $t) * 1000;
$h2 = password_hash($pw, PASSWORD_DEFAULT);
// <<< hash

pagina('Hash delle password', "
<form><label>Password <input name='pw' value='" . e($pw) . "'></label> <button>Calcola</button></form>
<h2 class='bad'>MD5 (da NON usare per le password)</h2>
<pre>" . e($md5) . "</pre>
<p>Tempo: " . number_format($tMd5, 4) . " ms. Stessa password &rArr; stesso hash, sempre: si trova con una ricerca web
o una rainbow table. Un attaccante con una GPU prova miliardi di MD5 al secondo.</p>
<h2 class='ok'>password_hash() (bcrypt, con salt casuale incluso)</h2>
<pre>" . e($h1) . "\n" . e($h2) . "</pre>
<p>Tempo: " . number_format($tBc, 1) . " ms (lento di proposito). Due chiamate &rArr; due hash diversi,
perché il salt cambia. Il formato è <code>\$algoritmo\$costo\$salt+hash</code>.</p>
<p>Verifica: <code>password_verify(\$pw, \$hash)</code> &rArr; <b>" . (password_verify($pw, $h1) ? 'true' : 'false') . "</b></p>");
