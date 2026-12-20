# Progetti CRUD PHP + MySQL – Modou Fall (5IA)

Consegna: **applicazione CRUD con tabella singola e autenticazione**.

Il progetto principale è **GymManager**, la gestione degli iscritti di una palestra (cartella `palestra/`).
La cartella `employees/` contiene l'esercizio di partenza Employees, aggiornato con gli stessi requisiti.

---

## Provare subito online (nessuna installazione)

| Progetto | Link |
|---|---|
| **GymManager (palestra)** – progetto da valutare | http://modoufallitispaleocapa.altervista.org/palestra/ |
| Employees (esercizio di partenza) | http://modoufallitispaleocapa.altervista.org/employees/ |

> Usare l'indirizzo con `http://`: con `https://` alcuni browser segnalano il certificato di Altervista.

**Come provarlo:**

1. Aprire il link: l'elenco degli iscritti si consulta **senza login**, con ricerca, filtri e pagine.
2. Cliccare **Registrati** e creare un account.
   - Username: 4-20 caratteri, inizia con una lettera.
   - Password: almeno 8 caratteri, con maiuscola, minuscola, numero e simbolo (es. `Prova2026!`).
3. Dopo il login compaiono i pulsanti per **aggiungere, modificare ed eliminare** gli iscritti, e le pagine **Utenti** e **Importa**.
4. **Nuovo iscritto** oppure **Modifica**: si può caricare la **foto** dell'iscritto e provare le regex, per esempio un codice fiscale sbagliato.
5. **Importa → Genera e importa**: crea e inserisce automaticamente 1000 iscritti con codici fiscali validi.

---

## Requisiti della consegna e dove si trovano (palestra)

| Requisito | Come è realizzato | File |
|---|---|---|
| CRUD tabella singola informazioni | tabella `iscritti`: elenco, inserimento, modifica, eliminazione | `index.php`, `iscritto_form.php`, `iscritto_elimina.php` |
| Informazione non testuale | **foto dell'iscritto** salvata nel database come `MEDIUMBLOB`. Il file viene controllato leggendo davvero l'immagine (`getimagesize`): JPG/PNG/GIF/WEBP, max 2 MB. `foto.php` la restituisce al browser; se manca disegna un avatar SVG con le iniziali | `iscritto_form.php`, `foto.php`, `lib.php` |
| CRUD utenti registrati | registrazione, modifica profilo, elenco, eliminazione, ruoli `utente` / `admin` | `utente_form.php`, `utenti.php` |
| Password non in chiaro | `password_hash()` (bcrypt con salt) e `password_verify()` al login | `utente_form.php`, `login.php` |
| Modifiche solo se autenticati | `richiedi_login()` su tutte le pagine che scrivono; token CSRF su ogni form | `lib.php` |
| Esempio originale di controllo input con regex | **codice fiscale**: la regex accetta solo le lettere dei mesi validi (`A B C D E H L M P R S T`) e i giorni 01-31 (maschi) o 41-71 (femmine); poi PHP calcola il **carattere di controllo** con l'algoritmo ufficiale. Altre regex: tessera `GYM-AAAA-NNNNN`, cellulare italiano, email, username, password. Le stesse regex valgono lato server (PHP) e lato client (`validazione.js`) | `lib.php`, `validazione.js` |
| Almeno 1000 informazioni importate automaticamente | `generatore.php` crea iscritti casuali con nomi italiani e CF validi; `import.php` li inserisce con un clic (oppure da file CSV), validando ogni riga in un'unica transazione | `generatore.php`, `import.php` |
| Filtrare la ricerca | testo (nome, cognome, email, CF, tessera), corso, abbonamento, stato (attivi / in scadenza / scaduti), certificato medico, con/senza foto, ordinamento cliccando le colonne | `index.php` |
| Paginare le risposte | `LIMIT` / `OFFSET`, 10-20-50-100 per pagina, i filtri restano attivi cambiando pagina | `index.php` |

Sicurezza: query preparate (PDO) contro la SQL injection, `htmlspecialchars` contro l'XSS, rigenerazione dell'id di sessione al login.

---

## Avviarlo in locale con XAMPP

1. Scaricare il repository: pulsante verde **Code → Download ZIP**, poi estrarlo.
2. Copiare la cartella `palestra` in `C:\xampp\htdocs\` (per Employees, la cartella `employees`).
3. Avviare **Apache** e **MySQL** dal pannello di XAMPP.
4. Aprire http://localhost/phpmyadmin e creare un database chiamato **`crud_db`**.
5. Solo per palestra: nel database `crud_db` aprire la scheda **SQL**, incollare il contenuto di `palestra/schema.sql` ed eseguirlo. Employees crea le sue tabelle da solo.
6. Aprire http://localhost/palestra/ (oppure http://localhost/employees/).
7. Registrarsi, accedere e usare **Importa** per caricare i 1000+ dati di prova.

La connessione è in `config.php`: il programma riconosce da solo se gira su Altervista o in locale (XAMPP con utente `root` e password vuota).

---

## Struttura del repository

```
palestra/                GymManager – progetto principale
  index.php              elenco iscritti: ricerca, filtri, ordinamento, paginazione
  iscritto_form.php      nuovo / modifica iscritto, con foto
  iscritto_elimina.php   eliminazione iscritto
  foto.php               restituisce la foto (BLOB) o l'avatar con le iniziali
  utente_form.php        registrazione e modifica utente
  utenti.php             elenco ed eliminazione utenti
  login.php, logout.php  accesso e uscita
  import.php             importazione automatica (genera / CSV)
  generatore.php         generatore di iscritti con codice fiscale valido
  lib.php                connessione DB, sicurezza, regex, layout
  config.php             dati di connessione (Altervista / XAMPP)
  validazione.js         controllo regex lato browser
  schema.sql             creazione delle tabelle
  style.css              grafica

employees/               esercizio Employees aggiornato
  crud.php               CRUD dipendenti con foto, filtri e paginazione
  login.php, utenti.php  utenti registrati
  import.php, dati/      generazione e import di 1200 dipendenti
```

### Employees in breve

Stessi requisiti, su una tabella `employees` (nome, indirizzo, stipendio, foto).
La regex originale controlla un **indirizzo italiano completo**, nel formato `Via Roma 12, 24121 Bergamo`: tipo di via, nome, civico (anche `3/B`), CAP di 5 cifre e città.
