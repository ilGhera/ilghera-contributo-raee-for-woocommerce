# Changelog - ilGhera Notice Library

Libreria condivisa per gestire notifiche di licenza nei plugin WordPress di ilGhera.

## [1.2.0] - 2024-12-22

### 🎉 Nuova Architettura: Pattern Singleton

**Problema risolto:**
Conflitti quando più plugin che utilizzano questa libreria sono attivi contemporaneamente. Solo l'ultimo plugin caricato mostrava la notifica di licenza mancante.

### ✨ Funzionalità Aggiunte

#### Pattern Singleton
- Aggiunta istanza singleton `Ilghera_Notice::get_instance()`
- Costruttore privato per prevenire istanziazioni multiple
- Una sola istanza condivisa tra tutti i plugin attivi

#### Metodo `add_product()`
```php
Ilghera_Notice::get_instance()->add_product(
    array(
        'name'   => 'Nome Plugin - Premium',
        'slug'   => 'slug-plugin-premium',
        'sign'   => 'sign',
        'domain' => 'text-domain',
    )
);
```

#### Closures per Notifiche Multiple
- Ogni notifica cattura il proprio prodotto tramite closure
- Supporto corretto per N plugin attivi contemporaneamente
- Fix: `$this->current_product` non viene più sovrascritto nel loop

### 🔧 Modifiche Breaking Changes

#### File Rimossi
- ❌ `extension.php` - Non più necessario

  **Prima:**
  ```php
  require PLUGIN_INCLUDES . 'ilghera-notice/extension.php';
  ```

  **Ora:**
  ```php
  require PLUGIN_INCLUDES . 'ilghera-notice/class-ilghera-notice.php';
  Ilghera_Notice::get_instance()->add_product([...]);
  ```

#### Architettura Modificata
- La classe base non viene più istanziata automaticamente
- Ogni plugin deve registrare il proprio prodotto usando `add_product()`
- Il costruttore è ora privato (singleton pattern)

### 📊 Impatto

**Prima (v1.1.0 e precedenti):**
- ❌ Solo 1 notifica visualizzata (ultimo plugin caricato)
- ❌ Conflitti tra istanze multiple
- ❌ Architetture diverse tra branch (wccd vs wss)

**Ora (v1.2.0):**
- ✅ N plugin attivi = N notifiche funzionanti
- ✅ Istanza singleton condivisa
- ✅ Architettura unificata per tutti i branch
- ✅ Nessun conflitto tra plugin

### 🧪 Testing

Test eseguiti con successo:
- ✅ 2 plugin attivi contemporaneamente (wccd + wss)
- ✅ 2 notifiche visualizzate correttamente
- ✅ 0 errori nel debug log
- ✅ Array prodotti condiviso correttamente nel singleton

### 📝 Branch Aggiornati

Submodule ilghera-notice:
- `dev-version`: ✅ Implementato (commit cc075b0)
- `master`: ✅ Merge completato
- `wccd`: ✅ Merge completato
- `wss`: ✅ Merge completato
- Altri branch: ⏳ Da aggiornare quando necessario

### 🔄 Guida Migrazione

Per aggiornare un plugin esistente alla v1.2.0:

1. **Fare merge del branch `master`** nel branch specifico del plugin
   ```bash
   cd includes/ilghera-notice
   git checkout [branch-plugin]
   git merge master
   ```

2. **Aggiornare il main file del plugin:**
   ```php
   // RIMUOVERE QUESTA RIGA:
   // require PLUGIN_INCLUDES . 'ilghera-notice/extension.php';

   // AGGIUNGERE QUESTE RIGHE:
   require PLUGIN_INCLUDES . 'ilghera-notice/class-ilghera-notice.php';

   Ilghera_Notice::get_instance()->add_product(
       array(
           'name'   => 'Nome Plugin - Premium',
           'slug'   => 'slug-plugin-premium',
           'sign'   => 'plugin-sign',
           'domain' => 'plugin-text-domain',
       )
   );
   ```

3. **Testare** che le notifiche funzionino correttamente

---

## [1.1.0] - 2024-06-15

### Modifiche (branch wss)
- Aggiunto costruttore nella classe base
- Hook `plugins_loaded` per caricare l'istanza
- Chiamata a `parent::__construct()` nell'extension

---

## [1.0.1] - 2023-02-15

### Release Iniziale
- Classe base `Ilghera_Notice`
- Gestione notifiche licenza
- Supporto per expired, bad, e no license
- File extension.php per ogni plugin
