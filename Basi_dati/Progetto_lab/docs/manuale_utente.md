---
title: |
    ![](img/logo.png){ width=3in }

    Manuale Utente progetto basi di dati
subtitle: Fioco Cicli
date: a.a. 2024-2025
author: Gabriele Fioco
lang: it-IT
geometry: margin=1.5in
toc: true
toc-depth: 1
numbersections: true
header-includes: |
    \usepackage{fancyhdr}
    \usepackage{amsmath}
...

# Software necessari

Tutti i percorsi sono relativi all'inizio della cartella del progetto.

Per l'esecuzione dell'applicativo è necessario installare:

- `php` con l'estensione `php-postgresql`
- `postgresql`

# Installazione

Si assume che i software necessari sopra indicati siano installati e che postgres sia configurato. Creare un nuovo database con `CREATE DATABASE fioco_cicli` e connettersi al database. Assumendo che si sia correntemente connessi al database `fioco_cicli`, bisogna:

1. Creare lo schema della base di dati: eseguire il file `db/schema.sql`.
2. Far si che le prossime query siano sullo schema `fioco_cicli`, dunque eseguire `SET search_path TO fioco_cicli` (nel sito questo avviene già nella funzione di connessione).
3. Procedere con l'inserimento dei dati iniziali eseguendo il file `db/dati.sql`.
4. Aprire `src/lib/config.php` e cambiare i valori di `myhost`, `myport`, `myuser`, `mypsw` mettendo rispettivamente l'url del server postgres, la porta su cui si trova il server, l'utente e la relativa password.

# Utilizzo

Eseguire `php -S localhost:8080 -t ./src` e connettersi a `localhost:8080` col browser per utilizzare il sito.

# Utenti iniziali

Si danno il login di un utente e di un manager.

Utente:
- email: mario.rossi@email.it
- password: pwdmario

Manager:
- negozio: Roma, Via del Corso 101
- password: pwd1