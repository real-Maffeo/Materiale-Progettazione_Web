// Esegui con:  node demo-node.js
const C = require('./crypto-giocattolo.js');

console.log('== Cesare (k=3) ==');
console.log('CIAO ->', C.cesare('CIAO', 3), '->', C.cesare(C.cesare('CIAO', 3), -3));

console.log('\n== Vigenère (chiave HOTDOG) ==');
const v = C.vigenere('HELLODEARREADERS', 'HOTDOG');
console.log('HELLODEARREADERS ->', v, '->', C.vigenere(v, 'HOTDOG', true));

console.log('\n== Frequenze delle lettere in un testo cifrato con Cesare ==');
const testo = 'NEL MEZZO DEL CAMMIN DI NOSTRA VITA MI RITROVAI PER UNA SELVA OSCURA CHE LA DIRITTA VIA ERA SMARRITA';
console.log(C.frequenze(C.cesare(testo, 3)).slice(0, 5), '(in italiano le più frequenti sono E, A, I, O)');

console.log('\n== Metodo di Friedman: trovare la lunghezza della chiave di Vigenère ==');
const paragrafo = "La sicurezza di un sistema non dipende dal segreto del metodo ma soltanto dal segreto della chiave. Questo principio fu formulato da Kerckhoffs alla fine dell'Ottocento e vale ancora oggi per tutti i cifrari moderni. Il cifrario di Vigenere sembrava impossibile da rompere perche la stessa lettera in chiaro diventa ogni volta una lettera diversa, e quindi le frequenze delle lettere si confondono. Il suo punto debole pero e la chiave corta che si ripete sempre uguale lungo tutto il messaggio. Chi intercetta abbastanza testo cifrato puo scoprire la lunghezza della chiave con la statistica e poi attaccare ogni colonna come se fosse un semplice cifrario di Cesare, contando quale lettera compare piu spesso.";
const cifrato = C.vigenere(paragrafo, 'LUNA');
console.log('IC del testo in chiaro:', C.indiceCoincidenza(paragrafo).toFixed(3), '(italiano ≈ 0,07)');
for (let L = 1; L <= 10; L++) {
  const ic = C.icMedio(cifrato, L);
  console.log(`L = ${String(L).padStart(2)}  IC medio = ${ic.toFixed(3)}  ${'#'.repeat(Math.round(ic * 500))}`);
}
console.log('(spiccano 4 e il suo multiplo 8: la chiave LUNA è lunga 4)');

console.log('\n== Diffie-Hellman (p=23, g=5, a=6, b=15) ==');
console.log(C.diffieHellman(23, 5, 6, 15));

console.log('\n== RSA giocattolo (p=7, q=13, e=5) ==');
const k = C.rsaChiavi(7, 13, 5);
const c = C.rsaCifra(69, k.e, k.n);
console.log({ ...k, m: 69, c, decifrato: C.rsaDecifra(c, k.d, k.n) });

console.log('\n== SHA-256 ==');
(async () => {
  console.log('password  ->', await C.sha256('password'));
  console.log('password1 ->', await C.sha256('password1'), '(cambia tutto!)');
})();
