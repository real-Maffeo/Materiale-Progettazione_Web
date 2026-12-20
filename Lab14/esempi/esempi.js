// Mostra il codice sorgente degli esempi.
// Ogni <pre data-da="ID"> viene riempito con il codice dell'elemento con quell'id:
// per un <script> o uno <style> il testo, per gli altri elementi l'HTML interno.
// Il codice viene letto al caricamento, prima di qualsiasi interazione.
(function () {
  function togliRientro(testo) {
    const righe = testo.replace(/^\n+|\s+$/g, "").split("\n");
    const rientri = righe
      .filter(r => r.trim() !== "")
      .map(r => r.match(/^ */)[0].length);
    const min = rientri.length ? Math.min(...rientri) : 0;
    return righe.map(r => r.slice(min)).join("\n");
  }
  document.querySelectorAll("pre[data-da]").forEach(pre => {
    const origine = document.getElementById(pre.dataset.da);
    if (!origine) return;
    const tag = origine.tagName;
    const testo = (tag === "SCRIPT" || tag === "STYLE") ? origine.textContent : origine.innerHTML;
    const code = document.createElement("code");
    code.textContent = togliRientro(testo.replace(/ (hidden|disabled|open|inert|required|checked)=""/g, " $1"));
    pre.replaceChildren(code);
  });
})();

// Scrive un messaggio nel registro visibile di un esempio (non è una live region).
function registra(id, messaggio) {
  const r = document.getElementById(id);
  if (!r) return;
  const ora = new Date().toLocaleTimeString("it-IT");
  r.textContent = ora + " · " + messaggio;
}
