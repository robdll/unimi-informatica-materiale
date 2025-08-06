---
title: |
    ![](img/logo.png){ width=3in }

    Relazione progetto basi di dati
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

\newpage

# Progettazione della base di dati

## Analisi dei requisiti

Si richiede di creare una base di dati per la gestione di una catena di negozi.

Ogni _negozio_ è identificato da un id e ha un indirizzo composto da città, via e civico. Ad un indirizzo si trova uno e un solo solo negozio. Ogni negozio ha uno e un solo _manager_ e un manager gestisce uno e un solo negozio. Un manager ha un nome, un cognome e una password.

Un _prodotto_ è identificato da un id, ha un nome e una descrizione. I prodotti sono venduti da più negozi con prezzi diversi. Per ogni negozio si conosce la quantità di prodotti in magazzino.

Un _cliente_ è identificato da un codice fiscale, ha un nome, un cognome e relativamente all'utenza una mail univoca e una password. Un cliente può richiedere una e una sola _tessera_, quest'ultima è associata a uno e un solo cliente. Una tessera è rilasciata da un negozio in una certa data e ha un saldo punti. Qualora un negozio chiudesse le tessere vanno mantenute.

I negozi riforniscono il proprio magazzino da _fornitori_ che vendono prodotti diversi a prezzi diversi. Un fornitore è identificato da una partita iva, ha un nome e un indirizzo composto da città, via e civico. Per ogni fornitore si conosce la quantità di prodotti in magazzino e il loro prezzo di vendita.

Un cliente può fare uno o più acquisti ognuno con uno o più prodotti da un negozio e per ogni acquisto genera una _fattura_. Una fattura è identificata da un id, contiene uno o più prodotti, ha un totale (incluso lo sconto) e uno sconto percentuale applicato.

In questo progetto la catena di negozi è specializzata in ciclismo e prende il nome di _Fioco Cicli_. 

## Schema concettuale

Dall'analisi dei requisiti si ricava il seguente schema concettuale.

![Diagramma E-R. Vettoriale disponibile in `schema_concettuale.svg`](schema_concettuale.png)

Cliente e utente sono due entità separate in quanto molte operazioni potrebbero necessitare solo di una delle due informazioni, similmente per l'entità manager. L'attributo `chiuso_definitivamente` su negozio modella il mantenimento delle tessere per i negozi chiusi. Si potrebbero valutare delle generalizzazioni: i negozi e i produttori vendono e hanno entrambi dei magazzini; gli utenti e i manager fanno un accesso e svolgono delle operazioni. Tuttavia tutte queste entità sono molto diverse, hanno associazioni e identificatori separati, quindi il risultato sarebbe scorporare il padre nelle figlie.

## Progettazione logica

Traducendo il precedente diagramma E-R si ottiene

```
Negozio(id PK, citta, via, civico, ora_apertura, ora_chiusura, chiuso_definitivamente)
Manager(negozio PK, nome, cognome, password)
Cliente(codice_fiscale PK, nome, cognome)
Utente(cliente PK, email, password)
Tessera(cliente PK, negozio, saldo, data_emissione)
Prodotto(id PK, nome, descrizione)
Magazzino_negozio(negozio PK, prodotto PK, quantita, prezzo_cad)
Fattura(id PK, cliente, negozio, data, sconto_percentuale)
Prodotto_fattura(id PK, fattura, prodotto, quantita, prezzo_cad)
Fornitore(p_iva PK, nome, citta, via, civico)
Magazzino_fornitore(fornitore PK, prodotto PK, quantita, prezzo_cad)
Ordine(id PK, negozio, fornitore, prodotto, data_consegna, quantita, prezzo_cad)

                    CHIAVI ESTERNE
Manager.negozio                 -> Negozio.id
Utente.cliente                  -> Cliente.codice_fiscale
Tessera.cliente                 -> Cliente.codice_fiscale
Tessera.negozio                 -> Negozio.id
Magazzino_negozio.negozio       -> Negozio.id
Magazzino_negozio.prodotto      -> Prodotto.id
Fattura.negozio                 -> Negozio.id
Fattura.cliente                 -> Cliente.id
Prodotto_fattura.fattura        -> Fattura.id
Prodotto_fattura.prodotto       -> Prodotto.id
Magazzino_fornitore.negozio     -> Negozio.id
Magazzino_fornitore.prodotto    -> Prodotto.id
Ordine.negozio                  -> Negozio.id
Ordine.fornitore                -> Fornitore.p_iva
Ordine.prodotto                 -> Prodotto.id
```

Si noti che non vi è il totale fattura. Questo infatti si inserirà come vista virtuale in quanto si tratta di un valore calcolabile da altri. Inoltre, l'uso di una vista permette di non doversi preoccupare di creare trigger e garantire la consistenza tra la somma del contenuto della fattura e del suo totale. Per concludere, si nota che la realizzazione di alcuni vincoli (es. unicità dell'indirizzo di un negozio) sarà presente nella definizione dello schema con DDL.

# Realizzazione della base di dati

Si discute ora la definizione con DDL dello schema della base di dati.

## Creazione delle tabelle

Al fine di non rendere questo file troppo grosso, vengono discusse alcune scelte e presi i relativi pezzi di codice della creazione delle tabelle, senza incollare tutte le `CREATE TABLE` del dump.

Innanzitutto si giustifica che tutti i vincoli di chiave esterna presentano `ON UPDATE CASCADE` perchè una chiave primaria modificata deve modificare anche i valori nelle tabelle che la referenziano.

`Manager`
: \hfill
- `FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE`: un negozio non può essere eliminato senza eliminare il suo manager.

`Utente`
: \hfill
- `FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE CASCADE ON UPDATE CASCADE`: se un cliente viene eliminato allora si elimina anche l'utenza.

`Tessera`
: \hfill
- `FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE CASCADE ON UPDATE CASCADE`: l'eliminazione di un cliente comporta l'eliminazione della tessera.
- `FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE`: compatibilmente col mantenimento dello storico delle tessere, non si può eliminare un negozio se vi sono tessere ad esso associate.

`Magazzino_negozio`
: \hfill
- `FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE`: non si può eliminare un prodotto se vi è ancora traccia nel magazzino di un negozio.
- `FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE CASCADE ON UPDATE CASCADE`: se un negozio viene eliminato allora si perde il suo magazzino.

`Fattura`
: \hfill
- `FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE NO ACTION ON UPDATE CASCADE`: non si può perdere traccia delle fatture emesse, quindi non è ammessa l'eliminazione di un cliente che ha delle fatture.
- `FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE`: vale quanto detto sopra.

`Magazzino_fornitore`
: \hfill
- `FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE`: non si può eliminare un prodotto se è nel magazzino di un fornitore.
- `FOREIGN KEY (fornitore) REFERENCES Fornitore(p_iva) ON DELETE CASCADE ON UPDATE CASCADE`: similmente al magazzino di un negozio, l'eliminazione di un fornitore comporta l'eliminazione del suo magazzino.

`Ordine`
: \hfill
- `FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE`: se un ordine contiene un prodotto non si può eliminare.
- `FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE`: se un negozio ha effettuato un ordine non si può procedere con l'eliminazione perchè va mantenuto lo storico dell'ordine.
- `FOREIGN KEY (fornitore) REFERENCES Fornitore(p_iva) ON DELETE NO ACTION ON UPDATE CASCADE`: vale quanto detto sopra. 

Tutti questi vincoli `NO ACTION` sulle chiavi esterne rendono effettivamente difficile l'eliminazione fisica di molti dati, anche se vi è un `CASCADE` in alcune parti. Questo però ha senso: ad esempio, un negozio è interessato a mantenere lo storico di tutte le operazioni effettuate per motivi di contabilità o eventuali obblighi legali. Ne va cioè della consistenza dei dati. Se fosse richiesto eliminare fisicamente molti dati, si potrebbe procedere con delle transazioni. In alternativa si potrebbe aggiungere ad alcune tabelle un attributo booleano che marca l'oggetto come eliminato, settando eventuali valori a cui non si è più interessati come nulli.

## Viste

`clienti_300`
: Realizza la richiesta _saldi punti_ restituendo i clienti con più di 300 punti. Si sceglie una vista virtuale perchè una vista materializzata verrebbe aggiornata troppe volte.

`Totale_fattura`
: Serve a mantenere il totale per ogni fattura come modellato da schema concettuale. Si sceglie una vista virtuale perchè con una vista materializzata diventa problematico scegliere il momento di aggiornamento: si potrebbe procedere in maniera differita dopo l'inserimento in `Fattura`, ma l'aggiunta fuori dalla transazione di prodotti nella fattura non ne aggiornerebbe il contenuto. Si potrebbe quindi procedere aggiornando la vista dopo un inserimento in `Prodotto_fattura` ma si avrebbero troppi aggiornamenti e si farebbero troppi calcoli. 

`tessere_storiche`
: Realizza la richiesta _storico tessere_ restituendo tutte le tessere di negozi chiusi definitivamente. Non è un'operazione richiesta spesso pertanto non è necessaria una vista materializzata. 

## Trigger per modellare vincoli

Si discutono ora i trigger realizzati per rispettare vincoli definiti dallo schema concettuale o dall'analisi dei requisiti. L'implementazione del trigger è, per ogni trigger, nella funzione `tg_<nome_trigger>`.

`controllo_manager_negozio`
: Controlla che un negozio abbia un manager. Poichè `manager` ha chiave esterna su negozio, l'inserimento di un negozio e di un manager va effettuato con una transazione. A questo scopo si crea un constraint trigger differito.

`controllo_utenza_cliente`
: Controlla che a un cliente sia associata un'utenza. Similmente a `controllo_manager_negozio` bisogna procedere con una transazione.

`controllo_prodotto_fattura`
: Controlla che la fattura comprenda un prodotto. Similmente al trigger precedente, l'inserimento di una fattura coi relativi prodotti deve avvenire con transazione e quindi si tratta di un constraint trigger differito.

`controllo_sconto_fattura`
: Realizza il vincolo "uno sconto non può essere superiore a 100 euro". È un constraint trigger differito per quanto detto sopra.

## Trigger per mantenimento consistenza

I seguenti trigger mantengono la consistenza dei dati e realizzano una base di dati attiva.

`controllo_disponibilita_fornitore` e `controllo_disponibilita_negozio`
: Controllano rispettivamente la disponibilità nel magazzino di un fornitore e la disponibilità nel magazzino di un negozio prima di un ordine o l'immissione di un prodotto in una fattura.

`aggiornamento_saldo_punti`
: Realizza _aggiornamento saldo punti su tessera fedeltà_. Aggiorna il saldo dei punti di una tessera dopo l'inserimento di un prodotto nella fattura. Se il saldo diventa negativo verrebbe violato il vincolo `CHECK(saldo >= 0)` portando a un warning e di conseguenza a un abort dell'inserimento del prodotto nella fattura. Si osserva che se l'inserimento dei prodotti nella fattura avviene tutto in un'unica transazione, allora vi è un abort della transazione e dunque non vi è una fattura parziale.

`aggiornamento_magazzino_fornitore` e `aggiornamento_magazzino_negozio_rifornimento`
: Aggiornano rispettivamente il magazzino del fornitore e il magazzino del negozio dopo un ordine da parte di quest'ultimo.

`aggiornamento_magazzino_negozio_fattura`
: Aggiorna il magazzino del negozio dopo un inserimento di un prodotto nella fattura.

`aggiornamento_saldo_punti_sconto`
: Realizza _applicazione sconto sulla spesa_. Aggiorna il saldo della tessera del cliente dopo l'inserimento di una fattura con sconto.

## Funzioni e procedure di utilità

Questa sezione contiene la descrizione delle funzioni fornite all'utente. Ogni funzione o procedura di questo tipo è nel formato `fn_<nome_funzione>`.

`fn_chiudi_definitivamente_negozio(bigint)`
: Procedura per chiudere il negozio con id `$1`, ovvero per settare a 1 l'attributo `chiuso_definitivamente` della tabella `Negozio`.

`fn_lista_tesserati(bigint)`
: Realizza _lista tesserati_. Funzione che restituisce la lista degli id delic lienti tesserati nel negozio con id `$1`.

`fn_storico_ordini_fornitori(char(11))`
: Realizza _storico ordini a fornitori_. Funzione che restituisce l'id degli ordini consegnati dal fornitore con partita iva `$1`.

Le procedure che seguono realizzano l'inserimento di alcuni dati. Le procedere (e le funzioni) sono infatti eseguite atomicamente e permettono l'inserimento di dati differendo il controllo dei vincoli dov'è possibile, cioè lasciando la base di dati temporaneamente in uno stato non consistente.

```
fn_inserimento_negozio_manager(
	negozio_citta varchar(255),
	negozio_via varchar(255),
	negozio_civico varchar(6),
	negozio_ora_apertura time,
	negozio_ora_chiusura time,
	manager_nome varchar(255),
	manager_cognome varchar(255),
	manager_password varchar(255)
)
```
: Procedura che inserisce un negozio coi dati in `negozio_` e il manager coi dati in `manager_`.

```
fn_inserisci_fattura_con_prodotti (
  fattura_cliente char(16),
  fattura_negozio bigint,
  fattura_data date,
  fattura_sconto_percentuale sconto,
  prodotto_id bigint[],
  prodotto_quantita int[],
  prodotto_prezzo_cad prezzo[]
)
```
: Procedura che inserisce una fattura con dati in `fattura_` e i prodotti in `Prodotto_fattura` scorrendo i dati dei prodotti passati negli array `prodotto_id`, `prodotto_quantita` e `prodotto_prezzo_cad`.

```
fn_negozio_ordina_prodotto(
	negozio_id bigint,
	prodotto_id bigint,
	quantita_richiesta int,
	data_consegna_input date
)
```
: Realizza _ordine prodotti da fornitore_. Procedura che dato il negozio con id `negozio_id` e un prodotto con id `prodotto_id` inserisce un ordine che rifornisce il negozio. Prende il fornitore più economico tra quelli che hanno la disponibilità richiesta.

`fn_sconto_percentuale_disponibile(cliente_cf char(16))`
: Realizza _applicazione sconto sulla spesa_. Procedura che dato un cliente con codice fiscale `cliente_cf` ne restituisce il massimo sconto disponibile. 

```
fn_inserimento_cliente_utente(
	cliente_cf char(16),
	cliente_nome varchar(255),
	cliente_cognome varchar(255),
	utente_email varchar(255),
	utente_password varchar(255)
)
```
: Procedura che inserisce un cliente coi relativi dati in `client_` e associa l'utente coi dati in `utente_`.


# Prove di funzionamento

La home del sito si presenta così

\begin{center}
\includegraphics[width=1\linewidth]{./img/home.png}
\end{center}

## Cliente

Cliccando su area cliente si accede all'area di login.

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_login.png}
\end{center}

Mettendo email e password errati viene sollevato un errore

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_login_errore.png}
\end{center}

Mettendo email e password corretti si accede alla dashboard. Sotto la scritta di benvenuto appare anche il saldo della tessera. Bisogna selezionare un negozio.

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard.png}
\end{center}

Si seleziona un negozio e la selezione fatta appare sopra il form

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard_negozio_scelto.png}
\end{center}

Si può procedere con un acquisto. Si può scegliere se applicare o meno lo sconto che dipende dal saldo tessera. Ora si acquista una BMX.

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard_acquisto.png}
\end{center}

Si osserva la scritta gialla "Prodotti acquistati con successo".

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard_acquisto_successo.png}
\end{center}

Se si applica lo sconto e questo è maggiore di 100 euro il messaggio riporta un errore nell'acquisto.

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard_acquisto_sconto.png}
\end{center}

\begin{center}
\includegraphics[width=1\linewidth]{./img/cliente_dashboard_acquisto_errore.png}
\end{center}

## Manager

Cliccando su area manager si accede all'area manager

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_login.png}
\end{center}

Mettendo negozio e password errati viene mostrato un errore

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_login_errore.png}
\end{center}

Se la password è giusta si accede all'area manager con il nome, le informazioni sul negozio e le operazioni disponibili.

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard.png}
\end{center}

Si passa alla scheda clienti

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_clienti.png}
\end{center}

Si può inserire un cliente

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_cliente_inserimento.png}
\end{center}

Non avendo messo il check a tessera allora appare tra il rilascio tessera

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_tessera_inserimento.png}
\end{center}

Rilasciando la tessera non appare più

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_tessera_inserimento_successo.png}
\end{center}

La pagina gestione prodotti presenta il magazzino del negozio.

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_prodotti.png}
\end{center}

Si può cambiare il prezzo di un prodotto

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_cambia_prezzo.png}
\end{center}

Si osserva che il prezzo del casco è cambiato

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_cambia_prezzo_successo.png}
\end{center}

Si può inserire un nuovo prodotto non ancora in vendita

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_nuovo_prodotto.png}
\end{center}

Si osserva che ora vi è la BMX col prezzo indicato

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_nuovo_prodotto_successo.png}
\end{center}

Infine si può ordinare un prodotto, ad esempio la BMX

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_ordina_prodotto.png}
\end{center}

E si osserva che è cambiata la quantità in magazzino

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_nuovo_prodotto_successo.png}
\end{center}

Se non è disponibile presso nessun fornitore non si può ordinare. Ad esempio mettendo una quantità estremamente alta.

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_inserimento2.png}
\end{center}

E quindi da errore

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_inserimento2_fallimento.png}
\end{center}

La pagina di gestione fornitori si presenta così. Bisogna selezionare il fornitore

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori.png}
\end{center}

Selezionando il fornitore di Bergamo cambia l'indicazione sul fornitore corrente

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_cambio.png}
\end{center}

Si può rifornire il magazzino

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_rifornimento.png}
\end{center}

e osservare il cambiamento nel magazzino

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_rifornimento_successo.png}
\end{center}

Si può cambiare prezzo a un prodotto (es. casco a 30)

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_cambia_prezzo.png}
\end{center}

e osservare il cambiamento

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_cambia_prezzo_successo.png}
\end{center}

Infine si può inserire un nuovo prodotto in magazzino

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_nuovo_prodotto.png}
\end{center}

e osservare il cambiamento nel magazzino

\begin{center}
\includegraphics[width=1\linewidth]{./img/manager_dashboard_fornitori_nuovo_prodotto_successo.png}
\end{center}
