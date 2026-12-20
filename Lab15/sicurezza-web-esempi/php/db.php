<?php
// Database SQLite di esempio: si crea da solo al primo accesso.
// Utenti di prova: alice / alice123  e  bob / bob123

// >>> cookie
// Attributi del cookie di sessione. Di default PHP NON mette HttpOnly né SameSite.
// La pagina cookie_sessione.php accende o spegne la protezione con il cookie "cookie_protetti".
if (($_COOKIE['cookie_protetti'] ?? '') === '1') {
    session_set_cookie_params([
        'httponly' => true,                          // JavaScript non può leggere il cookie
        'secure'   => !empty($_SERVER['HTTPS']),     // solo su HTTPS (qui in locale siamo in HTTP)
        'samesite' => 'Lax',                         // niente cookie nelle POST da altri siti
    ]);
}
session_start();
// <<< cookie

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $file = __DIR__ . '/demo.sqlite';
    $nuovo = !file_exists($file);
    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    if ($nuovo) {
        $pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, username TEXT UNIQUE,
                    password_plain TEXT,    -- SOLO per la demo vulnerabile!
                    password_hash TEXT)");
        $pdo->exec("CREATE TABLE photos (id INTEGER PRIMARY KEY, owner_id INTEGER, title TEXT)");
        $pdo->exec("CREATE TABLE comments (id INTEGER PRIMARY KEY, author TEXT, body TEXT)");
        $ins = $pdo->prepare("INSERT INTO users (username, password_plain, password_hash) VALUES (?, ?, ?)");
        foreach (['alice' => 'alice123', 'bob' => 'bob123'] as $u => $p) {
            $ins->execute([$u, $p, password_hash($p, PASSWORD_DEFAULT)]);
        }
        $pdo->exec("INSERT INTO photos (owner_id, title) VALUES
                    (1, 'Vacanze di Alice'), (1, 'Gatto di Alice'), (2, 'Documento privato di Bob')");
    }
    // Colonne aggiunte per gli esempi CSRF e clickjacking (funziona anche con un demo.sqlite già esistente)
    $colonne = array_column($pdo->query("PRAGMA table_info(users)")->fetchAll(), 'name');
    if (!in_array('email', $colonne)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email TEXT");
        $pdo->exec("UPDATE users SET email = username || '@esempio.it'");
    }
    if (!in_array('profilo_pubblico', $colonne)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN profilo_pubblico INTEGER DEFAULT 0");
    }
    return $pdo;
}

// >>> escape
// Escaping per il contesto HTML (testo e attributi tra virgolette)
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
// <<< escape

function utente(): ?array {
    if (!isset($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT id, username, email, profilo_pubblico FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function richiedi_login(string $titolo): array {
    $u = utente();
    if (!$u) {
        http_response_code(401);
        pagina($titolo, "<p>Devi prima fare il <a href='login_sicuro.php'>login</a> (alice / alice123).</p>");
        exit;
    }
    return $u;
}

// Mostra un pezzo di un file sorgente, delimitato da righe "// >>> nome" e "// <<< nome"
// (o "<!-- >>> nome -->" nei file HTML). Così le pagine di spiegazione mostrano il codice vero.
function codice(string $file, string $regione): string {
    $righe = file(__DIR__ . '/' . $file);
    $out = []; $dentro = false; $prima = 0;
    foreach ($righe as $i => $riga) {
        if ($regione === '*') { $prima = $prima ?: 1; $out[] = rtrim($riga, "\r\n"); continue; }   // file intero
        if (preg_match('/>>> ' . preg_quote($regione, '/') . '(?![\w-])/', $riga)) { $dentro = true; continue; }
        if (preg_match('/<<< ' . preg_quote($regione, '/') . '(?![\w-])/', $riga)) break;
        if (preg_match('/(>>>|<<<) [\w-]+/', $riga)) continue;    // marcatori di altre regioni
        if ($dentro) { $prima = $prima ?: $i + 1; $out[] = rtrim($riga, "\r\n"); }
    }
    if (!$out) return "<p class='bad'>Regione '$regione' non trovata in $file</p>";
    $testo = '';
    foreach ($out as $k => $r) {
        $testo .= "<span class='n'>" . str_pad((string)($prima + $k), 3, ' ', STR_PAD_LEFT) . "</span>  " . e($r) . "\n";
    }
    $nome = str_starts_with($file, '../') ? substr($file, 3) : 'php/' . $file;
    return "<div class='file'>" . e($nome) . "</div><pre class='src'>$testo</pre>";
}

function pagina(string $titolo, string $corpo): void {
    echo "<!doctype html><html lang='it'><head><meta charset='utf-8'><title>" . e($titolo) . "</title>
<style>body{font-family:system-ui,sans-serif;max-width:46rem;margin:2rem auto;padding:0 1rem;line-height:1.45}
pre,code{background:#f3f3f3;padding:.2rem .4rem}pre{padding:.8rem;overflow:auto}
.bad{color:#b00020}.ok{color:#1b5e20}
.file{font:600 .8rem monospace;background:#263238;color:#fff;padding:.3rem .8rem;border-radius:6px 6px 0 0;margin-top:1rem}
pre.src{margin-top:0;border-radius:0 0 6px 6px;font-size:.85rem;line-height:1.35}pre.src .n{color:#999;user-select:none}
ol.passi{counter-reset:p;list-style:none;padding-left:0}ol.passi>li{counter-increment:p;position:relative;padding:.5rem .8rem .5rem 2.8rem;margin:.6rem 0;border-left:4px solid #0b7a75;background:#f7fbfb}
ol.passi>li::before{content:counter(p);position:absolute;left:.7rem;top:.5rem;width:1.5rem;height:1.5rem;border-radius:50%;background:#0b7a75;color:#fff;text-align:center;font-weight:600}
ol.passi.att>li{border-color:#b00020;background:#fdf6f7}ol.passi.att>li::before{background:#b00020}
.nota{border:1px solid #e0c060;background:#fffbea;padding:.6rem .8rem;border-radius:6px}
.attori{display:flex;gap:.5rem;flex-wrap:wrap;margin:.5rem 0}.attori span{border:1px solid #ccc;border-radius:6px;padding:.3rem .6rem;font-size:.9rem}
</style></head><body>
<p><a href='index.php'>&larr; indice</a></p><h1>" . e($titolo) . "</h1>$corpo</body></html>";
}
