"use strict";

class Veicolo {
  constructor(modello, tariffaGiornaliera) {
    this.modello = modello;
    this.tariffaGiornaliera = tariffaGiornaliera;
  }

  descrizione() {
    return this.modello;
  }

  calcolaCosto(giorni) {
    return this.tariffaGiornaliera * giorni;
  }
}

class Automobile extends Veicolo {
  constructor(modello, tariffaGiornaliera, seggiolino) {
    super(modello, tariffaGiornaliera);
    this.seggiolino = seggiolino;
  }

  descrizione() {
    const opzione = this.seggiolino ? "con seggiolino" : "senza seggiolino";
    return `Automobile: ${super.descrizione()}, ${opzione}`;
  }

  calcolaCosto(giorni) {
    return super.calcolaCosto(giorni) + (this.seggiolino ? 5 * giorni : 0);
  }
}

class Furgone extends Veicolo {
  constructor(modello, tariffaGiornaliera, capacitaCarico, servizioCarico) {
    super(modello, tariffaGiornaliera);
    this.capacitaCarico = capacitaCarico;
    this.servizioCarico = servizioCarico;
  }

  descrizione() {
    const opzione = this.servizioCarico ? "con servizio di carico" : "senza servizio di carico";
    return `Furgone: ${super.descrizione()}, ${this.capacitaCarico} kg, ${opzione}`;
  }

  calcolaCosto(giorni) {
    return super.calcolaCosto(giorni) + (this.servizioCarico ? 30 : 0);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-noleggio");
  const tipo = document.getElementById("tipo");
  const modello = document.getElementById("modello");
  const tariffa = document.getElementById("tariffa");
  const giorni = document.getElementById("giorni");
  const seggiolino = document.getElementById("seggiolino");
  const capacita = document.getElementById("capacita");
  const servizioCarico = document.getElementById("servizio-carico");
  const campiAutomobile = document.getElementById("campi-automobile");
  const campiFurgone = document.getElementById("campi-furgone");
  const elenco = document.getElementById("elenco-preventivi");
  const tabella = document.getElementById("tabella-preventivi");
  const statoVuoto = document.getElementById("stato-vuoto");

  let preventivi = [];
  let prossimoId = 1;

  function aggiornaCampi() {
    const automobile = tipo.value === "automobile";
    // Mostra i campi dell'automobile quando è selezionata.
    campiAutomobile.hidden = !automobile;
    // Disabilita i campi dell'automobile quando non è selezionata.
    campiAutomobile.disabled = !automobile;
    // Mostra i campi del furgone quando è selezionato.
    campiFurgone.hidden = automobile;
    // Disabilita i campi del furgone quando non è selezionato.
    campiFurgone.disabled = automobile;
  }

  function aggiungiCella(riga, testo) {
    const cella = document.createElement("td");
    cella.textContent = testo;
    riga.append(cella);
    return cella;
  }

  function aggiornaElenco() {
    // Rimuove tutti i figli dell'elemento elenco, in quanto non ha argomenti
    elenco.replaceChildren();

    // Aggiunge una riga per ogni preventivo.
    for (const preventivo of preventivi) {
      const { id, veicolo, giorni } = preventivo;
      const riga = document.createElement("tr");

      // Stesse chiamate per entrambe le sottoclassi: polimorfismo.
      aggiungiCella(riga, veicolo.descrizione());
      aggiungiCella(riga, veicolo.tariffaGiornaliera.toFixed(2) + " €");
      aggiungiCella(riga, giorni);
      aggiungiCella(riga, veicolo.calcolaCosto(giorni).toFixed(2) + " €");

      // Aggiunge un pulsante per eliminare il preventivo.
      const azioni = aggiungiCella(riga, "");
      const elimina = document.createElement("button");
      elimina.type = "button";
      elimina.textContent = "Elimina";
      elimina.addEventListener("click", () => {
        // Rimuove il preventivo dall'array.
        preventivi = preventivi.filter(elemento => elemento.id !== id);
        // Aggiorna l'elenco dei preventivi.
        aggiornaElenco();
      });
      // Aggiunge il pulsante alla cella delle azioni.
      azioni.append(elimina);
      // Aggiunge la riga alla tabella.
      elenco.append(riga);
    }

    // Mostra la tabella solo se ci sono preventivi.
    tabella.hidden = preventivi.length === 0;
    // Mostra il messaggio di stato vuoto solo se non ci sono preventivi.
    statoVuoto.hidden = preventivi.length !== 0;
  }

  // Aggiorna i campi del form quando cambia il tipo di veicolo.
  tipo.addEventListener("change", aggiornaCampi);

  // Gestisce l'invio del form.
  form.addEventListener("submit", evento => {
    // Impedisce l'invio del form e il ricaricamento della pagina.
    evento.preventDefault();

    // valueAsNumber converte i valori numerici del form in numeri.
    let veicolo;
    if (tipo.value === "automobile") {
      veicolo = new Automobile(modello.value.trim(), Number(tariffa.value), seggiolino.checked);
    } else {
      veicolo = new Furgone(modello.value.trim(), Number(tariffa.value), Number(capacita.value), servizioCarico.checked);
    }

    // Aggiunge il preventivo all'array dei preventivi.
    preventivi.push({ id: prossimoId++, veicolo, giorni: Number(giorni.value) });
    // Aggiorna l'elenco dei preventivi.
    aggiornaElenco();
    // Resetta il form e aggiorna i campi.
    form.reset();
    aggiornaCampi();
    // satmpa l'array dei preventivi nella console per il debug.
    console.log(preventivi);
  });

  // Inizializza i campi del form e l'elenco dei preventivi.
  aggiornaCampi();
  // Inizializza l'elenco dei preventivi.
  aggiornaElenco();
});
