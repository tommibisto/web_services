# 🍽️ Ristorante Web Service — Sistema di Prenotazione Tavoli

Web service in PHP per la gestione delle prenotazioni di un ristorante.  
Progetto d'esame — Sistemi Informativi Aziendali.

---

## Stack tecnologico
- **Backend**: PHP 8.x (architettura MVC semplificata)
- **Database**: MySQL 8.x (PDO + prepared statements)
- **Frontend**: HTML5, CSS3, JavaScript vanilla
- **Server locale**: XAMPP (Apache 2.4)

---

## Installazione su XAMPP

### 1. Clona il repository
```bash
cd C:\xampp\htdocs\       # Windows
# oppure
cd /opt/lampp/htdocs/     # Linux/Mac

git clone https://github.com/TUO_USERNAME/ristorante-webservice.git
cd ristorante-webservice
```

### 2. Crea il database
- Apri **phpMyAdmin** → `http://localhost/phpmyadmin`
- Crea un database chiamato `ristorante` (charset: utf8mb4)
- Importa il file `sql/schema.sql`

### 3. Configura la connessione
Apri `config/database.php` e verifica/modifica:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ristorante');
define('DB_USER', 'root');
define('DB_PASS', '');       // vuota di default in XAMPP
```

### 4. Avvia il progetto
- Assicurati che Apache e MySQL siano avviati nel pannello XAMPP
- Apri il browser su `http://localhost/ristorante-webservice/`

---

## Credenziali di default

| Ruolo | Username | Password |
|-------|----------|----------|
| Admin | admin | admin123 |

> ⚠️ **Importante**: cambia la password dopo il primo accesso.  
> Per generare un nuovo hash: `php -r "echo password_hash('nuovapassword', PASSWORD_BCRYPT);"`  
> Poi aggiorna il campo `password_hash` in `users` tramite phpMyAdmin.

---

## Struttura del progetto

```
ristorante-webservice/
├── index.php                  # Homepage pubblica
├── prenota.php                # Form prenotazione cliente
├── cancella.php               # Cancellazione prenotazione
├── config/
│   └── database.php           # Configurazione DB
├── controllers/
│   ├── AuthController.php     # Login / logout / sessioni
│   ├── BookingController.php  # CRUD prenotazioni
│   └── TableController.php   # CRUD tavoli
├── models/
│   ├── Booking.php            # Logica prenotazioni + query
│   ├── Table.php              # Logica tavoli + query
│   └── User.php               # Logica utenti + auth
├── views/
│   ├── public/                # Viste lato cliente
│   └── admin/                 # Pannello staff/admin
├── assets/
│   └── css/                   # Fogli di stile
├── admin/                     # Entry point pannello admin
└── sql/
    └── schema.sql             # Script creazione DB
```

---

## Funzionalità principali

### Lato cliente (pubblico)
- Prenotazione tavolo online con verifica disponibilità automatica
- Email di conferma con codice univoco
- Cancellazione prenotazione tramite codice (fino a 2h prima)

### Lato staff / admin (autenticato)
- Login con sessione (timeout 60 min)
- Gestione prenotazioni: lista giornaliera, check-in, no-show, eliminazione
- Creazione prenotazioni in loco
- Gestione tavoli: censimento, modifica, disabilitazione
- Dashboard con statistiche (oggi / settimana / mese / no-show)
- Esportazione CSV (solo admin)
- Gestione account staff (solo admin)

---

## Sicurezza
- Password memorizzate con `password_hash()` (bcrypt)
- Tutte le query usano **PDO prepared statements** (no SQL injection)
- Accesso pannello protetto da sessione PHP
- Input utente sanificato con `htmlspecialchars()` nelle viste
