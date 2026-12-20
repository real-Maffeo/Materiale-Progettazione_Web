// Crittografia "giocattolo" a scopo didattico. NON usare in produzione!
// Funziona sia nel browser (index.html) sia in Node.js (node demo-node.js).
//
// Convenzione usata in tutto il file: ogni lettera vale un numero,
// A=0, B=1, ..., Z=25 (è la posizione della lettera nella stringa ALFABETO).
// "Spostare" una lettera vuol dire sommare un numero e poi fare "mod 26",
// cioè prendere il resto della divisione per 26, così dopo la Z si ricomincia dalla A.

const ALFABETO = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

// >>> cesare
// --- Cifrario di Cesare: ogni lettera spostata di k posizioni ---
// Cifrare:   cesare('CIAO', 3)  -> 'FLDR'
// Decifrare: cesare('FLDR', -3) -> 'CIAO' (basta usare lo spostamento opposto)
function cesare(testo, k) {
  // 1. toUpperCase(): lavoriamo solo con lettere maiuscole.
  // 2. replace(/[A-Z]/g, ...): la funzione freccia viene chiamata per OGNI lettera;
  //    spazi, apostrofi e punteggiatura non corrispondono a [A-Z] e restano uguali.
  // 3. indexOf(c) trasforma la lettera nel suo numero (A=0 ... Z=25).
  // 4. + k sposta; + 26 serve quando k è negativo: in JavaScript l'operatore %
  //    può dare un risultato negativo (-3 % 26 = -3), mentre sommando 26 prima
  //    del % il risultato resta sempre tra 0 e 25 (vale per -26 < k < 26).
  // 5. ALFABETO[...] ritrasforma il numero in lettera.
  return testo.toUpperCase().replace(/[A-Z]/g, c =>
    ALFABETO[(ALFABETO.indexOf(c) + k + 26) % 26]);
}
// <<< cesare

// >>> vigenere
// --- Vigenère (Bellaso, 1553): lo spostamento cambia lettera per lettera, A=0 ... Z=25 ---
// È una serie di cifrari di Cesare: la lettera i-esima del testo viene spostata
// del valore della lettera i-esima della chiave, e la chiave si ripete
// (HELLO + HOTDO -> OSEOC). Con decifra = true si sottrae invece di sommare.
function vigenere(testo, chiave, decifra = false) {
  // Pulizia della chiave: maiuscole e solo lettere (spazi e cifre vengono tolti).
  const k = chiave.toUpperCase().replace(/[^A-Z]/g, '');
  // i conta le lettere del testo già cifrate: avanza solo sulle lettere,
  // così gli spazi del testo non "consumano" lettere della chiave.
  let i = 0;
  return testo.toUpperCase().replace(/[A-Z]/g, c => {
    // k[i++ % k.length]: lettera di chiave da usare; il % la fa ripartire
    // dall'inizio quando finisce (è proprio questa ripetizione il punto debole).
    // indexOf la trasforma nello spostamento s (0..25), negativo se si decifra.
    const s = ALFABETO.indexOf(k[i++ % k.length]) * (decifra ? -1 : 1);
    // Stesso calcolo del Cesare, con uno spostamento diverso per ogni lettera.
    return ALFABETO[(ALFABETO.indexOf(c) + s + 26) % 26];
  });
}
// <<< vigenere

// >>> frequenze
// --- Frequenza delle lettere: la "firma" che tradisce i cifrari a sostituzione ---
// Restituisce un array di coppie [lettera, conteggio] ordinato dalla più frequente,
// ad esempio [['A', 12], ['E', 9], ...].
function frequenze(testo) {
  const f = {};                                   // oggetto usato come contatore: f['A'] = 12, ...
  // Teniamo solo le lettere e per ognuna incrementiamo il suo contatore
  // ((f[c] || 0): se la lettera non c'è ancora, si parte da 0).
  for (const c of testo.toUpperCase().replace(/[^A-Z]/g, '')) f[c] = (f[c] || 0) + 1;
  // Object.entries trasforma {A: 12, E: 9} in [['A', 12], ['E', 9]];
  // sort con (b[1] - a[1]) ordina per conteggio decrescente.
  return Object.entries(f).sort((a, b) => b[1] - a[1]);
}
// <<< frequenze

// >>> friedman
// --- Metodo di Friedman: indice di coincidenza (IC) ---
// IC = probabilità che due lettere prese a caso dal testo siano uguali.
// Testo italiano ≈ 0,07; lettere casuali ≈ 1/26 ≈ 0,038.
function indiceCoincidenza(testo) {
  const s = testo.toUpperCase().replace(/[^A-Z]/g, '');   // solo lettere
  const f = {};
  for (const c of s) f[c] = (f[c] || 0) + 1;              // conteggio di ogni lettera
  // Se una lettera compare n volte, le coppie (ordinate) di posizioni diverse
  // che contengono entrambe quella lettera sono n·(n-1).
  let somma = 0;
  for (const n of Object.values(f)) somma += n * (n - 1);
  // Si divide per tutte le coppie possibili di posizioni diverse, N·(N-1):
  // il risultato è la probabilità di pescare due lettere uguali.
  // Con meno di 2 lettere non esistono coppie, quindi si restituisce 0.
  return s.length > 1 ? somma / (s.length * (s.length - 1)) : 0;
}

// Divide il cifrato in L colonne (una lettera ogni L) e restituisce l'IC medio.
// Con la lunghezza di chiave giusta ogni colonna è un Cesare e l'IC torna ≈ 0,07.
// Perché: un Cesare non cambia le frequenze, le "rinomina" soltanto
// (se E era la più frequente, ora lo è H), quindi l'IC resta quello dell'italiano.
function icMedio(cifrato, L) {
  const s = cifrato.toUpperCase().replace(/[^A-Z]/g, '');
  let totale = 0;
  for (let j = 0; j < L; j++) {
    // Colonna j: lettere nelle posizioni j, j+L, j+2L, ...
    // sono tutte cifrate con la stessa lettera della chiave (se la chiave è lunga L).
    let colonna = '';
    for (let i = j; i < s.length; i += L) colonna += s[i];
    totale += indiceCoincidenza(colonna);
  }
  return totale / L;                              // media degli IC delle L colonne
}
// <<< friedman

// >>> modpow
// --- Esponenziazione modulare veloce con BigInt: (base^exp) mod m ---
// Serve sia a Diffie-Hellman (g^a mod p) sia a RSA (m^e mod n, c^d mod n).
//
// Perché non scrivere semplicemente (base ** exp) % m?
//  - Con numeri veri (2048 bit) base^exp avrebbe un numero di cifre
//    astronomico: non entrerebbe in nessuna memoria.
//  - Anche con numeri piccoli i Number di JavaScript sono esatti solo fino
//    a 2^53: già 69^29 (esempio RSA delle slide) li supera e il risultato sarebbe sbagliato.
//    Per questo usiamo BigInt (interi di precisione arbitraria, letterali con la "n": 1n, 2n).
//
// Le due idee che lo rendono veloce:
//  1. Ridurre "mod m" a ogni passo. Per le slide sull'aritmetica modulare
//     (a·b) mod m = [(a mod m)·(b mod m)] mod m, quindi possiamo prendere il resto
//     dopo ogni moltiplicazione senza cambiare il risultato finale: i numeri
//     restano sempre più piccoli di m (al massimo m² prima della riduzione).
//  2. "Quadra e moltiplica" (square-and-multiply): si scrive exp in binario.
//     Esempio: 5 = 101 in binario = 4 + 1, quindi x^5 = x^4 · x^1.
//     Le potenze x, x², x⁴, x⁸, ... si ottengono elevando al quadrato la
//     precedente; si moltiplicano nel risultato solo quelle che corrispondono
//     a un bit 1 di exp. Servono circa 2·(numero di bit di exp) moltiplicazioni
//     invece di exp moltiplicazioni: per un esponente di 2048 bit sono
//     ~4000 operazioni invece di ~2^2048 (impossibile).
//
// Esempio passo per passo, 69^5 mod 91 (cifratura RSA delle slide, exp = 5 = 101₂):
//   inizio:  r = 1,  base = 69,  exp = 101₂
//   giro 1:  bit 1 -> r = 1·69 mod 91 = 69;   base = 69² mod 91 = 4761 mod 91 = 29;  exp = 10₂
//   giro 2:  bit 0 -> r resta 69;             base = 29² mod 91 =  841 mod 91 = 22;  exp = 1₂
//   giro 3:  bit 1 -> r = 69·22 mod 91 = 1518 mod 91 = 62;                           exp = 0 -> fine
//   risultato: 62 (lo stesso c delle slide)
function modPow(base, exp, m) {
  // Conversione a BigInt: la funzione accetta anche Number o stringhe (es. dai campi
  // di index.html). base viene subito ridotta mod m: (a mod m)^d mod m = a^d mod m.
  base = BigInt(base) % BigInt(m); exp = BigInt(exp); m = BigInt(m);
  let r = 1n;                     // risultato parziale (x^0 = 1)
  // Invariante del ciclo: r · base^exp ≡ valore cercato (mod m).
  // A ogni giro consumiamo il bit meno significativo di exp, finché exp diventa 0.
  while (exp > 0n) {
    // exp & 1n: AND bit a bit con 1, vale 1 se exp è dispari (ultimo bit = 1).
    // In quel caso la potenza corrente "base" fa parte del prodotto: la moltiplichiamo in r.
    if (exp & 1n) r = (r * base) % m;
    // Prepariamo la potenza successiva: x -> x² -> x⁴ -> x⁸ ... (sempre mod m).
    base = (base * base) % m;
    // exp >>= 1n: shift a destra di un bit, cioè exp = floor(exp / 2).
    // Il bit appena usato viene scartato e si passa al successivo.
    exp >>= 1n;
  }
  return r;                       // BigInt compreso tra 0 e m-1
}
// <<< modpow

// >>> dh
// --- Diffie-Hellman con numeri piccoli ---
// p (primo) e g (base) sono pubblici; a è il segreto di Alice, b quello di Bob.
function diffieHellman(p, g, a, b) {
  const A = modPow(g, a, p);          // Alice invia A = g^a mod p
  const B = modPow(g, b, p);          // Bob invia   B = g^b mod p
  // Ognuno eleva il valore ricevuto al proprio segreto:
  //   Alice: B^a = (g^b)^a = g^(ab)      Bob: A^b = (g^a)^b = g^(ab)   (mod p)
  // Le due chiavi kAlice e kBob coincidono. Chi intercetta vede solo p, g, A, B:
  // per risalire ad a dovrebbe risolvere il logaritmo discreto.
  return { A, B, kAlice: modPow(B, a, p), kBob: modPow(A, b, p) };
}
// <<< dh

// >>> rsa
// --- RSA "da libro" (senza padding: insicuro, solo per capire l'idea) ---
//
// A COSA SERVE L'INVERSO MODULARE
// Nelle slide ("RSA: creare la coppia di chiavi") il passo 4 dice:
//   "Scegli d tale che e·d − 1 sia divisibile per z, cioè e·d mod z = 1".
// Un numero d con questa proprietà si chiama INVERSO MODULARE di e modulo z
// (si scrive d = e⁻¹ mod z): è l'analogo di 1/e, ma nei numeri interi "modulo z".
// La chiave privata d È l'inverso modulare dell'esponente pubblico e.
//
// Perché proprio l'inverso? Perché decifrare deve annullare la cifratura.
// Se e·d = 1 + k·z (che è la stessa cosa di e·d mod z = 1), allora, come nella
// slide "Perché RSA funziona" (teorema di Eulero, m^z mod n = 1 con z = φ(n)):
//   c^d = (m^e)^d = m^(e·d) = m^(1 + k·z) = m · (m^z)^k ≡ m · 1^k = m   (mod n)
// L'esponente d "disfa" l'esponente e, così come moltiplicare per 1/e disfa
// la moltiplicazione per e.
//
// Perché nelle slide e deve essere coprimo con z (passo 3)?
// Perché l'inverso modulare esiste SOLO se MCD(e, z) = 1. Esempio: con z = 72
// ed e = 6, e·d è sempre pari e 72·k + 1 è sempre dispari: nessun d funziona.
//
// Come lo si trova? Provare d = 1, 2, 3, ... fino a z va bene con z = 72,
// ma con z di 2048 bit servirebbero ~2^2048 tentativi. L'algoritmo di Euclide
// esteso lo trova in un numero di passi proporzionale al numero di cifre di z
// (poche migliaia di operazioni anche per chiavi vere).
//
// E la sicurezza? Il calcolo di d è facile SOLO se si conosce z = (p−1)(q−1),
// cioè se si conoscono p e q. Chi ha solo la chiave pubblica (n, e) dovrebbe
// prima scomporre n in p·q (slide "Perché RSA è sicuro"): fattorizzare è difficile,
// quindi non può calcolare z e non può calcolare l'inverso d.

// inversoModulare(e, z) restituisce d, con 0 <= d < z, tale che (e·d) mod z = 1.
// Algoritmo di Euclide esteso.
//  - Euclide "normale" calcola MCD(z, e) con divisioni ripetute:
//    MCD(z, e) = MCD(e, z mod e) = ... finché il resto diventa 0.
//  - La versione "estesa" porta con sé un secondo numero s per ogni resto r,
//    in modo che valga sempre (invariante):  s · e ≡ r  (mod z).
//    Quando il resto arriva a 1 (= MCD, se e e z sono coprimi), il suo s
//    soddisfa s · e ≡ 1 (mod z): s è proprio l'inverso cercato.
//
// Esempio delle slide, e = 5, z = 72 (q = quoziente intero r0 / r1):
//   r0  r1 | s0   s1  | q
//   72   5 |  0    1  | 14    (72 = 14·5 + 2)
//    5   2 |  1  -14  |  2    ( 5 =  2·2 + 1)
//    2   1 | -14  29  |  2    ( 2 =  2·1 + 0)
//    1   0 | 29  -72  |       r1 = 0: fine. r0 = 1 = MCD, s0 = 29
//   Controllo: 5 · 29 = 145 = 2·72 + 1  ->  145 mod 72 = 1, quindi d = 29.
function inversoModulare(e, z) {          // algoritmo di Euclide esteso
  // Due "righe" di partenza che rispettano l'invariante s · e ≡ r (mod z):
  //   r0 = z con s0 = 0   (0 · e = 0 ≡ z mod z)
  //   r1 = e con s1 = 1   (1 · e = e)
  let [r0, r1, s0, s1] = [BigInt(z), BigInt(e), 0n, 1n];
  while (r1 !== 0n) {
    // Divisione intera: con BigInt l'operatore / tronca già (7n / 2n = 3n).
    const q = r0 / r1;
    // Nuovo resto: r0 - q·r1 = r0 mod r1 (passo di Euclide classico).
    // Assegnazione con destrutturazione: i valori a destra sono calcolati con
    // i vecchi r0 e r1 e poi assegnati insieme, senza variabili temporanee.
    [r0, r1] = [r1, r0 - q * r1];
    // Stessa combinazione sui coefficienti s: poiché l'invariante vale per
    // entrambe le righe, vale anche per la loro combinazione r0 - q·r1.
    [s0, s1] = [s1, s0 - q * s1];
  }
  // Ora r0 = MCD(z, e) e s0 · e ≡ r0 (mod z).
  // Attenzione: la funzione non controlla che r0 sia 1. Se e non è coprimo
  // con z l'inverso non esiste e il valore restituito non è valido
  // (per questo le slide chiedono di scegliere e senza fattori comuni con z).
  //
  // s0 può essere negativo (es. -43): lo riportiamo nell'intervallo 0..z-1.
  // Il primo % dà un valore tra -(z-1) e z-1, + z lo rende positivo,
  // il secondo % lo riporta sotto z. Es.: -43 mod 72 -> (-43 + 72) % 72 = 29.
  return ((s0 % BigInt(z)) + BigInt(z)) % BigInt(z);
}

// Genera la coppia di chiavi seguendo i passi delle slide.
// p e q devono essere primi, e deve essere coprimo con z (qui non si controlla).
function rsaChiavi(p, q, e) {
  // Passo 2: n = p·q (modulo, pubblico) e z = (p−1)(q−1) (segreto: si calcola solo conoscendo p e q).
  const n = BigInt(p) * BigInt(q), z = (BigInt(p) - 1n) * (BigInt(q) - 1n);
  // Passi 4-5: d = inverso di e modulo z.
  // Chiave pubblica (n, e), chiave privata (n, d). Con p=7, q=13, e=5: n=91, z=72, d=29.
  return { n, z, e: BigInt(e), d: inversoModulare(e, z) };
}
// Cifratura e decifratura sono la stessa operazione (esponenziazione modulare)
// con esponenti diversi. Il messaggio m deve essere un numero minore di n.
const rsaCifra   = (m, e, n) => modPow(m, e, n);   // c = m^e mod n
const rsaDecifra = (c, d, n) => modPow(c, d, n);   // m = c^d mod n
// Scambiando i ruoli di e e d si ottiene la firma: modPow(m, d, n) firma,
// modPow(firma, e, n) verifica (slide "l'ordine non conta").
// <<< rsa

// >>> sha
// --- Hash SHA-256 con la Web Crypto API (vera, non giocattolo) ---
// È async perché crypto.subtle.digest restituisce una Promise: si usa con
// await sha256('ciao') oppure sha256('ciao').then(h => ...).
async function sha256(testo) {
  // 1. TextEncoder trasforma la stringa in byte (UTF-8): gli hash lavorano sui byte.
  // 2. digest('SHA-256', ...) calcola l'hash: 32 byte (256 bit) in un ArrayBuffer.
  const buf = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(testo));
  // 3. Ogni byte (0..255) diventa due cifre esadecimali (padStart aggiunge lo 0
  //    iniziale, es. 10 -> "0a"); unite danno la stringa di 64 caratteri.
  return [...new Uint8Array(buf)].map(b => b.toString(16).padStart(2, '0')).join('');
}
// <<< sha

// In Node.js esiste l'oggetto "module": esportiamo le funzioni per demo-node.js
// (require('./crypto-giocattolo.js')). Nel browser module non esiste e le
// funzioni restano semplicemente globali, usate da index.html.
if (typeof module !== 'undefined') {
  module.exports = { cesare, vigenere, frequenze, indiceCoincidenza, icMedio, modPow, diffieHellman, rsaChiavi, rsaCifra, rsaDecifra, sha256 };
}
