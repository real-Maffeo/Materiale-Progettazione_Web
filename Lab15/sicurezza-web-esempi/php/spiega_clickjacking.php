<?php require 'db.php';
pagina('Spiegazione: clickjacking', "
<p><b>In breve.</b> L'attaccante carica il sito vero dentro un <code>&lt;iframe&gt;</code> trasparente e lo posiziona sopra un pulsante
esca (&laquo;Clicca qui per vincere&raquo;). La vittima crede di cliccare sull'esca ma il click arriva al sito vero, dove è collegata.
Il token CSRF non serve a nulla: la richiesta parte davvero dalla pagina del sito, con il token giusto.</p>
<p class='nota'>Serve il server dell'attaccante: <code>php -S 127.0.0.1:9000 -t attaccante</code>, aprendo però la pagina come
<code>http://localhost:9000/clickjacking.html</code>. La porta diversa la rende un'altra <i>origine</i> (quindi non può leggere né toccare
la pagina nell'iframe) ma lo stesso <i>sito</i>, così il browser invia il cookie anche dentro l'iframe. Contro un dominio diverso
l'attacco funziona allo stesso modo se il cookie ha <code>SameSite=None</code>, come succede per molti servizi integrabili in altri siti.</p>

<h2>1. La pagina bersaglio</h2>
<p><a href='impostazioni.php'>impostazioni.php</a> ha un'azione da un solo click, protetta anche da token CSRF:</p>
" . codice('impostazioni.php', 'form') . "

<h2>2. La trappola</h2>
" . codice('../attaccante/clickjacking.html', 'trappola') . "
<ul>
<li><code>opacity:0.0001</code>: l'iframe è invisibile ma riceve i click, perché sta sopra l'esca.</li>
<li><code>#bottone</code> nell'URL fa scorrere la pagina dentro l'iframe fino al form, così il pulsante vero finisce sempre nello stesso punto.</li>
<li>Pulsante esca e pulsante vero hanno la stessa posizione e dimensione.</li>
</ul>

<h2>3. L'attacco passo per passo</h2>
<ol class='passi att'>
<li>Fai il <a href='login_sicuro.php'>login</a> come alice e controlla in <a href='impostazioni.php'>impostazioni.php</a> che il profilo sia privato.</li>
<li>Apri <a href='http://localhost:9000/clickjacking.html'>http://localhost:9000/clickjacking.html</a> e clicca &laquo;CLICCA QUI PER VINCERE&raquo;.</li>
<li>Non succede niente di visibile... ma il click ha premuto &laquo;Rendi PUBBLICO il profilo&raquo; nell'iframe. Ricarica
<a href='impostazioni.php'>impostazioni.php</a>: il profilo è pubblico.</li>
<li>Sposta il cursore &laquo;Opacità&raquo; della pagina dell'attaccante per vedere l'iframe sopra l'esca.</li>
</ol>

<h2>4. La difesa: vietare l'inclusione in un frame</h2>
" . codice('impostazioni.php', 'header') . "
<ul>
<li><code>X-Frame-Options: DENY</code> (o <code>SAMEORIGIN</code> per permettere i frame solo dal proprio sito): header storico, supportato ovunque.</li>
<li><code>Content-Security-Policy: frame-ancestors 'none'</code>: la versione moderna; permette anche elenchi di siti autorizzati
(<code>frame-ancestors 'self' https://partner.example</code>). Se ci sono entrambi, i browser recenti seguono la CSP.</li>
<li>Il browser riceve la pagina ma si rifiuta di mostrarla nell'iframe.</li>
</ul>
<ol class='passi'>
<li>Nella pagina dell'attaccante spunta &laquo;Usa la versione protetta&raquo;: al posto del sito compare un riquadro vuoto o un errore.</li>
<li>In console: <i>Refused to display 'http://localhost:8000/' in a frame because it set 'X-Frame-Options' to 'deny'</i>.</li>
<li>Clicca l'esca: il click resta sull'esca e il profilo non cambia.</li>
</ol>

<h2>Da ricordare</h2>
<ul>
<li>Ogni pagina con azioni importanti deve dire se può stare in un frame: di solito <code>frame-ancestors 'none'</code> o <code>'self'</code>.</li>
<li>I token CSRF non proteggono dal clickjacking, e <code>SameSite</code> solo se il sito attaccante è davvero di un altro dominio.</li>
<li>Per azioni critiche, una conferma (password, codice) rende inutile il singolo click rubato.</li>
</ul>");
