VERDETTO: pronto

Cosa cambia: readme.txt del plugin Contributo RAEE free tradotto interamente in italiano (descrizione breve e lunga, funzionalità, categorie, installazione, FAQ, didascalie screenshot, changelog completo con «Data di rilascio», «Correzione bug», «Miglioramento», «Compatibilità»). Un solo commit `chore`, toccato solo readme.txt.

Cosa ha corretto la revisione: niente. Ho verificato con script in .tmp/ che intestazioni wp.org, campi iniziali, elenco e ordine delle 13 versioni, numero voci per versione, indirizzi, date e numero di righe siano identici all'originale; descrizione breve 138 caratteri; nessuna etichetta inglese nel changelog; etichette e formato data («17 Dicembre 2026», mese maiuscolo) coerenti con lo script di rilascio (weekly-release-premium.sh). Nessun file PHP toccato; php -l su tutti i file passa.

Decisione per Andrea: unire il ramo (il push lo fa lo script). Nessun rischio funzionale: cambia solo testo del readme. Dubbi minori, già segnalati nel resoconto: scelta delle righe di categoria R2 «Grandi bianchi» e R4 «Piccoli elettrodomestici ed elettronica di consumo»; la FAQ cita l'opzione «Esente da contributo» (traduzione fedele dell'inglese originale, ma nel codice non ho trovato l'etichetta italiana corrispondente — non lo considero un difetto della traduzione).
