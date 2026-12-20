<?php require 'db.php';
// SICURO: prepared statement + password_verify() su un hash lento con salt.
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// >>> query
    $stmt = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute([$_POST['username'] ?? '']);
    $row = $stmt->fetch();
// <<< query
// >>> login
    if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
        session_regenerate_id(true);           // nuova sessione dopo il login
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
// <<< login
        $msg = "<p class='ok'>Benvenuto/a " . e($row['username']) . "! <a href='foto.php?id=1'>Vai alle foto</a></p>";
    } else {
        $msg = "<p>Credenziali errate</p>";    // stesso messaggio per utente o password sbagliati
    }
}
pagina('Login sicuro', "
<form method='post'>
  <label>Username <input name='username'></label>
  <label>Password <input name='password' type='password'></label>
  <button>Entra</button>
</form>
<p>Riprova <code>' OR 1=1 --</code>: ora è solo un nome utente che non esiste.</p>$msg");
