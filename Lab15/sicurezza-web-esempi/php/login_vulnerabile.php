<?php require 'db.php';
// VULNERABILE: la query è costruita concatenando l'input dell'utente.
// Prova come username:   ' OR 1=1 --
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// >>> query
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    $sql = "SELECT id, username FROM users
            WHERE username = '$user' AND password_plain = '$pass'";
    $row = db()->query($sql)->fetch();
// <<< query
    $msg = "<p>Query eseguita:</p><pre>" . e($sql) . "</pre>"
         . ($row ? "<p class='bad'>Accesso come <b>" . e($row['username']) . "</b></p>"
                 : "<p>Credenziali errate</p>");
}
pagina('Login VULNERABILE a SQL injection', "
<form method='post'>
  <label>Username <input name='username'></label>
  <label>Password <input name='password' type='password'></label>
  <button>Entra</button>
</form>
<p>Prova come username: <code>' OR 1=1 --</code> e password qualsiasi.</p>$msg");
