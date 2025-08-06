---
title: Basi di dati
date: a.a. 2024-2025
author: Gabriele Fioco
lang: it-IT
geometry: margin=1.5in
toc: true
toc-depth: 2
numbersections: true
header-includes: |
    \usepackage{fancyhdr}
    \usepackage{amsmath}
...

\part{Introduzione}

# Introduzione alle basi di dati

## Dati e informazioni

Un sistema informativo organizza e gestisce le informazioni necessarie per perseguire gli scopi di un'organizzazione. Il sistema informatico è la porzione automatizzata del sistema informativo.

Nei sistemi informatici i concetti di rappresentazione e codifica sono separati: un dato ha bisogno di un'interpretazione per avere significato, ovvero diventare informazione.

## Basi di dati e DBMS

Un sistema di gestione dei dati (DataBase Management System, DBMS) è un sistema software in grado di gestire collezioni di dati grandi, condivise e persistenti assicurando affidabilità, sicurezza, efficienza ed efficacia. Una base di dati è una collezione di dati gestita da un DBMS.

Approfondendo, le basi di dati sono:

- Grandi: possono avere dimensioni enormi, anche maggiori della memoria centrale.
- Condivise: utenti e applicazioni diversi devono poter accedere a dati comuni, secondo opportune modalità. Per garantire l'accesso condiviso il DBMS dispone di un meccanismo detto controllo di concorrenza.
- Persistenti: hanno un tempo di vita che non è limitato a quello delle singole esecuzioni dei programmi.

I DBMS garantiscono:

- Affidabilità: il contenuto della base di dati deve rimanere intatto in caso di malfunzionamenti hardware e software. A questo scopo i DBMS forniscono meccanismi di salvataggio e ripristino (backup e recovery) e, in alcuni casi, gestiscono repliche di dati su dispositivi fisici e server diversi.
- Sicurezza: ciascun utente deve essere opportunamente riconosciuto e effettuare soltanto determinate operazioni sui dati, attraverso meccanismi di autorizzazione.
- Efficienza: i DBMS sono in grado di svolgere operazioni utilizzando un insieme di risorse accettabile per gli utenti.
- Efficacia: i DBMS sono capaci di rendere produttive le attività degli utenti.

Solitamente un'organizzazione complessa utilizza un insieme di basi di dati, ciascuna dedicata a un insieme di applicazioni correlate e coinvolte in operazioni di interscambio di informazioni finalizzate a evitare duplicazioni di dati e ripetizioni di attività.

## Modelli dei dati

Un modello dei dati è un insieme di concetti utilizzati per organizzare i dati di interesse e descriverne la struttura in modo che essa risulti comprensibile a un elaboratore. Ogni modelli dei dati fornisce meccanismi di strutturazione che permette di definire nuovi tipi basati sui tipi elementari e su costruttori di tipi.

Esistono diversi modelli dei dati:

- Modello relazionale: permette di definire nuovi tipi per mezzo del costrutto relazione, che consente di organizzare i dati in insiemi di record a struttura fissa. Una relazione è descritta come una tabella. È il più utilizzato e oggetto principale di questa trattazione.
- Modello gerarchico: basato sull'uso di alberi.
- Modello reticolare: basati sull'uso di grafi.
- Modello a oggetti: estende alle basi di dati il paradigma di programmazione a oggetti.
- Modello XML: evoluzione del modello gerarchico, i dati vengono rappresentati assieme alla loro descrizione e non devono sottostare a una determinata struttura logica.
- Modelli semi strutturati e flessibili: superano alcune limitazioni del modello relazionale sia in termini di prestazioni che di rigidità dell'organizzazione dei dati.

Questi modelli sono detti logici in quanto le strutture utilizzate riflettono una particolare organizzazione. Esistono altri modelli, detti concettuali, che descrivono i dati in maniera completamente indipendente dal modello logico, descrivendo i concetti del mondo reale piuttosto che i dati utili a rappresentarli.

## Schemi e istanze

Si dice della base di dati la parte che rimane invariata nel tempo, costituita dalle caratteristiche dei dati. Si dice istanza della base di dati la parte variabile nel tempo, costituita dai valori effettivi.

## Architettura a livelli e indipendenza dei dati

I DBMS seguono un'architettura a livelli standardizzata, ognuna caratterizzata da uno schema:

- Schema logico: costituisce la descrizione della base di dati secondo il modello logico adottato.
- Schema interno: costituisce la rappresentazione dello schema logico secondo strutture fisiche di memorizzazione.
- Schema esterno: costituisce la descrizione di una porzione della base di dati di interesse, per mezzo del modello logico. Uno schema esterno può fornire un'organizzazione dei dati diversa rispetto a quella dello schema logico, che riflette il punto di vista di un particolare utente. Nei sistemi moderni non è presente lo schema esterno ma è possibile definire relazioni derivate, dette viste; tramite meccanismi di autorizzazioni di accesso è possibile utilizzare le viste per disciplinare gli accessi degli utenti alla base di dati.

L'indipendenza dei dati è una proprietà dei DBMS che permette a utenti e programmi che utilizzano una base di dati di interagire a un elevato livello di astrazione che prescinde dai dettagli realizzativi utilizzati nella costruzione della base di dati. In particolare L'indipendenza dei dati può essere caratterizzata in:

- Indipendenza fisica: consente di interagire col DBMS in modo indipendente dalla struttura fisica dei dati. È possibile modificare le strutture fisiche senza influire sulla descrizione dei dati ad alto livello.
- Indipendenza logica: consente di interagire con il livello esterno in modo indipendente dal modello logico. È possibile aggiungere uno schema esterno senza modificare quello logico.

L'accesso ai dati avviene solo attraverso il livello esterno. Il DBSM traduce le operazioni nei livelli sottostanti. Dunque l'architettura a livelli dei DBMS è il meccanismo che garantisce l'indipendenza dei dati.

## Linguaggi e utenti

I linguaggi per interagire con le basi di dati si dividono in:

- Linguaggi di definizione dei dati (Data Definition Language, DDL): consentono di definire gli schemi logici, interni ed esterni.
- Linguaggi di manipolazione dei dati (Data Manipulation Language, DML): consentono di interrogare e aggiornare le istanze delle basi di dati.

L'accesso ai dati può avvenire tramite linguaggi testuali interattivi; tramite comandi simili a quelli interattivi ma immersi nei linguaggi di programmazione, detti linguaggi ospite poichè ospitano comandi scritti nel linguaggio per basi di dati; tramite comandi simili a quelli interattivi imersi nei linguaggi di programmazione, ma ad hoc, con funzionalità specifiche; tramite interfacce amichevoli che permettono di sintetizzare interrogazioni senza usare un linguaggio testuale.

Esistono varie categorie di utenti che interagiscono con un DBMS:

- Amministratore della base di dati (DataBase Administrator, DBA): è il responsabile di progettazione, controllo e amministrazione della base di dati. Deve garantire sufficienti prestazioni, assicuare l'affidabilità del sistema e gestire le autorizzazioni di accesso ai dati.
- Progettisti e programmatori di applicazioni: realizzano i programmi che devono accedere alla base di dati. Utilizzano il DML o altri strumenti di di supporto alla generazione di interfacce.
- Utenti finali: utilizzano transazioni, ovvero programmi che effettuano attivitò predefinite con frequenze elevate.
- Utenti casuali: utilizzano i linguaggi interattivi per l'accesso alla base di dati, formulando interrogazioni di tipo diverso. Casuale si riferisce al fatto che le interrogazioni fatte dall'utente non sono predefinite.

\part{Modello relazionale}

# Modello relazionale

## Relazioni e basi di dati

Definizione
: Il modello relazionale modella la base di dati come una collezione di relazioni matematiche.

Ciascuna $n$-upla contiene i dati tra loro collegati, ovvero ne stabilisce un legame. Una relazione può essere rappresentata con una tabella, le cui righe sono gli elementi della relazione. Una riga rappresenta un'entità del mondo reale.

Proprietà
: Poichè una relazione è un insieme, si osservano tre proprietà:

- Non è definito alcun ordinamento tra le $n$-uple, ovvero due tabelle con le stesse righe rappresentano la stessa relazione.
- Ciascuna $n$-upla è internamente ordinata, ovvero l'$i$-esimo elemento proviene dall'$i$-esimo dominio, vi è quindi un ordinamento tra i domini.
- Le $n$-uple sono distinte l'una dall'altra, poichè un insieme non può contenere duplicati non possono esistere $n$-uple uguali.

L'ordinamento interno delle $n$-uple è significativo nell'interpretazione dei dati. Questa notazione è insoddisfacente, sarebbe preferibile una notazione non posizionale. Dunque si associa a ciascuna occorrenza del dominio un nome, detto attributo. Ogni attributo deve essere diverso l'uno dall'altro. Si osserva che con l'introduzione degli attributi l'ordinamento interno nelle $n$-uple è irrilevante, basta fare riferimento all'attributo. Da un punto di vista delle tabelle l'ordinamento delle colonne diventa irrilevante; l'intestazione della tabella contiene il nome dell'attributo.

Formalizzando, siano $D$ l'insieme dei domini della relazione, $dom : X \rightarrow D$ una funzione che associa a un attributo $A \in X$ un dominio $dom(A) \in D$, $t : X \rightarrow dom(A)$ una funzione detta tupla che associa a un insieme di attributi $A \in X$ un valore del dominio $dom(A)$ con notazioni $t[A]$ e $t.A$ che indicano il valore di $t$ su $A$. Si definisce relazione su $X$ un insieme di tuple su $X$. A differenza della $n$-upla matematica, la tupla così definita individua gli elementi con una tecnica non posizionale.

Una caratteristica del modello relazionale è che è basato sui valori: i riferimenti fra dati in relazioni diversi sono rappresentati con valori che appaiono nelle tuple. Rispetto a un modello absato su puntatori e record vi sono diversi vantaggi: è necessario rappresentare solo ciò che è rilevante per l'applicazioni, i puntatori infatti sono qualcosa di aggiuntivo; la rappresentazione logica dei dati non fa riferimento a quella fisica; essendo l'informazione contenuta nei valori è semplice trasferire i dati da un contesto a un altro.

Si danno diverse definizioni e notazioni:

- Uno schema di relazione è costituito da un simbolo $R$ e da un insieme di attributi $X$. Si denota con $R(X)$.
- Uno schema di base di dati è un insieme di schemi di relazione di nomi diversi. Si denota con $R = \{ R_1(X_1), R_2(X_2), \dots, R_m(X_m) \}$.
- Un'istanza di relazione su uno schema di relazione $R(X) è un insieme di tuple su $X$. Si denota con $r(X)$.
- Un'istanza di base di dati su uno schema di base di dati è un insieme di istanze di relazioni $r = \{ r_1, r_2, \dots, r_m \}$

## Valori mancanti

Un dato potrebbe non essere disponibile in quanto sconosciuto o inesistente: si parla di assenza di informazione. Per rappresentare in modo semplice questa situazione il concetto di relazione viene esteso prevedendo che una tupla possa assumere, oltre ai valori del suo dominio, il valore nullo. È necessario moderare l'utilizzo del valore nullo ammettendolo solo per alcuni attributi.

## Vincoli di integrità

Si definisce vincolo di integrità una proprietà che deve essere soddisfatta dalle istanze della base di dati. Un vincolo si può vedere come un predicato che associa ad ogni istanza il valore vero o falso. A uno schema di base di dati si associa una collezione di vincoli e si considerano corrette le istanze che li rispettano tutti. I vincoli di integrità sono utili perchè i valori contenuti nelle tuple potrebbero non avere valori corretti per le applicazioni, il DBMS dunque impedisce l'inserimento di record che non rispettano i vincoli.

Si possono classificare i vincoli per categorie:

- Vincoli intrarelazionali: il soddisfacimento del vincolo è definito rispetto a singole relazioni della base di dati. Si dice vincolo di tupla se può essere valutato sulla tupal indipendentemente dalle altre. Si dice vincolo di dominio (o su valori) se è definito a singoli valori. Si osserva che i vincoli di dominio sono casi particolari di vincoli di tupla.
- Vincoli interrelazionali: il vincolo coinvolge più relazioni.

### Vincoli di tupla

Per esprimere vincoli di tupla si utilizzano espressioni booleane formate dai connettivi booleani e i cui atomi confrontano o valori di attributo o espressioni aritmetiche con valori di attributo.

### Vincoli di chiave

Definizione (Superchiave)
: Un insieme di attributi $K$ è detto _superchiave_ di una relazione $r$ sse $r$ non contiene due tuple distinte $t_1$ e $t_2$ con $t_1[K] = t_2[K]$.

Definizione (Chiave)
: Un insieme di attributi $K$ si dice _chiave_ di una relazione $r$ sse è una superchiave minimale di $r$, ovvero non esiste un'altra superchiave $K'$ di $r$ sottoinsieme proprio di $K$.

Definizione (Chiave primaria)
: Si definisce _chiave primaria_ una chiave su cui vi è un vincolo che vieta il valore nullo.

Si osserva che una chiave che ammette un valore nullo non può identificare univocamente una tupla e neanche stabilire riferimenti fra tuple di relazioni diverse. La presenza di una chiave primaria permette di supportare il modello basato sui valori, utilizzandola per i riferimenti tra relazioni. Se non è possibile identificare una chiave primaria si procede inserendo un codice identificativo non significativo, generato al momento dell'inserimento.

Si può dimostrare che l'insieme di tutti gli attributi forma una chiave: una relazione è un insieme di tuple e per definizione di insieme non vi possono essere due tuple uguali, ovvero con gli stessi attributi. Di conseguenza ogni schema ha una chiave. Questa proprietà permette l'accessibilità e l'univoca identificazione di ogni record della base di dati.

### Vincoli di integrità referenziale

Un vincolo di integrità referenziale fra un insieme di attributi $X$ di una relazione $R_1$ e un'altra relazione $R_2$ è soddisfatto se i valori di $X$ in ciascuna tupla appartenente all'istanza di $R_1$ compaiono come valori delle chiavi primarie di $R_2$.

# Algebra relazionale

L'algebra relazionale è un linguaggio procedurale basato su concetti algebrici usato per interrogare (estrarre dati) un database. È definito da un insieme di operatori su relazioni che producono altre relazioni.

Interrogazione
: Sia $R$ uno schema di base di dati, un'interrogazione è una fnzione che per ogni istanza $r$ di $R$ produce una relazione su un dato insieme di attributi $X$. Un linguaggio di interrogazione rappresenta interrogazioni.l

## Operatori insiemistici: unione, intersezione e differenza

Una relazione è un insieme di tuple omogenee, pertanto ha senso definire su di essa le operazioni insiemistiche unione, intersezione e differenza. Da un punto di vista del modello relazionale non ha senso definirle su relazioni con attributi diversi.

Siano $r_1$ e $r_2$ due relazioni definite sullo stesso insieme di attributi $X$, allora si definiscono le seguenti operazioni.

- Unione: si definisce unione e si scrive $r_1 \cup r_2$ la relazione $r$ sugli attributi $X$ contenente tutte le tuple che appartengono a $r_1$ o a $r_2$.
- Intersezione: si definisce intersezione e si srive $r_1 \cap r_2$ la relazione $r$ sugli attributi $X$ contenente tutte le tuple che appartengono a $r_1$ e anche a $r_2$.
- Differenza: si definisce differenza tra $r_1$ e $r_2$ e si scrive $r_1 - r_2$ la relazione $r$ sugli attributi $X$ contenente le tuple che appartengono a $r_1$ e non appartengono a $r_2$.

![Operazioni di unione, intersezione e differenza](img/operatori_insiemistici.png){ width=300px }

## Ridenominazione

Sia $r$ una relazione definita su un insieme di attributi $X$, sia $Y$ un insieme di attributi tale che $|X| = |Y|$. Siano $A_1 A_2 \dots A_k$ e $B_1 B_2 \dots B_k$ rispettivamente un ordinamento per gli attributi in $X$ e un ordinamento per gli attributi in $Y$. L'operatore di ridenominazione $\phi B_1 B_2 \dots B_k \leftarrow A_1 A_2 \dots A_k$ restituisce una relazione contenente una tupla $t'$ per ciascuna tupla in $r$, dove $t'$ è una tupla su $Y$ e $t'[B_i] = t[A_i]$ per $i = 1, \dots, k$.

Dunque l'operatore di ridenominazione, data una relazione, produce una relazione in cui alcuni nomi di attributi sono diversi da quelli corrispondenti nell'operando. Agisce solo sullo schema e cambia solo i nomi degli attributi, mentre i valori rimangono inalterati.

![Operatore ridenominazione](img/operatore_ridenominazione.png){ width=300px }

## Selezione

Sia $r$ una relazione sugli attributi $X$ e sia $F$ una formula proposizionale. L'operatore di selezione $\sigma_F (r)$ produce una relazione su $X$ che contiene le tuple di $r$ su cui $F$ è vera.

![Operatore selezione](img/operatore_selezione.png){ width=300px }

## Proiezione

Sia $r$ una relazione sugli attributi $X$ e sia $Y$ un sottoinsieme di $X$. L'operatore di proiezione $\pi_Y (r)$ produce una relazione contenente tutte le tuple di $r$ considerando solo i valori su $Y$.

$$
\pi_Y (r) = \{ t[Y] : t \in r \}
$$

Si osserva che l'operatore di selezione produce un sottoinsieme delle tuple dell'operando, mentre la proiezione produce un insieme contenente tutte le tuple ma su un sottoinsieme degli attributi. Rispettivamente selezione e proiezione generano una decomposizione orizzontale e una decomposizione verticale.

![Confronto tra selezione e proiezione](img/operatori_selezione_proiezione.png){ width=300px }

## Join

Join naturale
: Siano $r_1(X_1)$ e $r_2(X_2)$ due relazioni definite rispettivamente sugli attributi $X_1$ e $X_2$. Si definisce join naturale la relazione su $X_1 X_2$ definita come segue:

$$
R \bowtie S = \{ t \ \text{su} \ X_1 X_2 : \exists t_1 \in r_1, t_2 \in r_2 : t[X_1] = t_1 \land t[X_2] = t_2 \} = \{ t \ \text{su} \ X_1 X_2 : t[X_1] \in r_1 \land t[X_2] \in r_2 \}
$$

Il join naturale dunque correla dati in relazioni diverse sulla base di valori uguali in attributi con lo stesso nome, restituendo una relazione sull'unione degli insiemi degli attributi degli operandi e le cui tuple sono ottenute combinando le tuple degli operandi con valori uguali sugli attributi comuni.

![Esempio di join naturale](img/join_naturale.png){ width=300px }

Si osserva che il join naturale è commutativo e associativo. Inoltre se i due insiemi di attributi sono uguali allora il join naturale coincide con l'intersezione; se i due insiemi sono disgiunti le tuple non hanno attributi in comune quindi non viene richiesta nessuna condizione per partecipare al join che degenera in una condizione sempre vera, si dice che il join diventa prodotto cartesiano ovvero contiene tutte le concatenazioni di tuple della prima relazione con la seconda.

![Join naturale come prodotto cartesiano](img/join_prodotto_cartesiano.png){ width=300px }

Un join tra $r_1$ e $r_2$ si dice completo se per ogni tupla $t_1 \in r_1$ esiste una tupla $t \in r_1 \bowtie r_2$ tale che $t[X_1] = t_1$ e analogamente per $r_2$. Ovvero se ciascuna tupla degli operandi contribuisce ad almeno una tupla nel risultato. Il join di $r_1$ e $r_2$ può contenere o nessuna tupla o al più $|r_1| \cdot |r_2|$ tuple. In particolare:

- se il join di $r_1$ e $r_2$ è completo allora contiene un numero di tuple esattamente pari al massimo tra $|r_1|$ e $|r_2|$;
- se $X_1 \cap X_2$ contiene una chiave per $r_2$ allora il join di $r_1(X_1)$ e $r_2(X_2)$ contiene al più $|r_1|$ tuple;
- se $X_1 \cap X_2$ coincide con una chiave per $r_2$ ed è verificato il vincolo di integrità referenziale fra $X_1 \cap X_2$ in $r_1$ e la chiave di $r_2$ allora il join di $r_1(X_1)$ e $r_2(X_2)$ contiene esattamente $|r_1|$ tuple.

Join esterni
: Il join naturale tralascia tutte le tuple che non hanno controparte nell'altra, questo comportamento però può omettere informazioni utili. Il join esterno prevede che tutte le tuple diano un contributo al risultato, eventualmente estese con valori nulli ove non vi siano corrispondenze. Si divide in: join esterno sinistro $R \bowtie_{\text{left}}$ che estende solo le tuple del primo operando, join esterno destro $R \bowtie_{\text{right}}$ che estende solo le tuple del secondo operando e join esterno completo che estende le tuple del primo e del secondo operando.

![Join esterni](img/join_esterni.png){ width=300px }

Semijoin
: Siano $r_1(X_1)$ e $r_2(X_2)$ due relazioni rispettivamente sugli attributi $X_1$ e $X_2$. Il semijoin $r_1 \bowtie r_2$ è una relazione su $X_1$ definita come segue

$$
r_1 \bowtie r_2 = \{ t : t \in r_1 \land \exists t_2 \in r_2 : t[X_1 \cap X_2] = t_2[X_1 \cap X_2] \}
$$

Ovvero il semijoin restituisce le tuple di una relazione che partecipano al join naturale di tale relazione con un'altra. Si osserva che può essere espresse come proiezione del join

$$
r_1 \bowtie r_2 = \pi_{X_1} (r_1 \bowtie r_2)
$$

![Semijoin](img/semijoin.png){ width=300px }

Theta-join ed equi-join
: Si definisce theta-join $r_1 \bowtie_F r_2$ il prodotto cartesiano seguito da una selezione con formula proposizionale $F$.

$$
r_1 \bowtie_F r_2 = \sigma_F(r_1 \bowtie r_2)
$$

Si definisce equi-join un theta-join in cui $F$ è una congiunzione di atomi di eguaglianza con un attributo della prima relazione e un attributo della seconda relazione. Theta-join ed equi-join sono utili da un punto di vista pratico perchè la maggior parte delle basi di dati non utilizzano nomi di attributo per correlare relazioni.

## Divisione

Siano $X_1$ e $X_2$ due insiemi di attributi disgiunti, sia $r$ una relazione su $X_1 X_2$, sia $r_2$ una relazione su $X_2$. Si definisce divisione tra $r$ e $r_1$ la relazione seguente.

$$
r \div r_2 = \{ t \ \text{su} \ X_1 : \forall t_2 \in r_2 \exists t \in r : t[X_1] = t_1 \land t[X_2] = t_2 \}
$$

Ovvero la divisione $r \div r_2$ è una relazione su $X_1$ che contiene tutte le tuple ottenute come proiezione di tuple di $r$ che si combinano con tutte le tuple di $r_2$ per formare le tuple di $r$.

Si osserva che la divisione si può esprimere con altri operatori:

$$
r \div r_2 = \pi_{X_1}(r) - ((\pi_{X_1}(r) \times r_2) - r)
$$

Inoltre la divisione applicata a un prodotto cartesiano restituisce la relazione originale. In particolare $(r_1 \times r_2) \div r_1 = r_2$ e $(r_1 \times r_2) \div r_2 = r_1$.

![Divisione](img/divisione.png){ width=300px }

## Relazioni derivate, viste

Una relazione può essere:

- _di base_: il contenuto è autonomo;
- _derivata_: il contenuto è in funzione di altre relazioni. Una relazione derivata si classifica a sua volta:
	+ _vista materializzata_: la relazione derivata è memorizzata nella base di dati;
	+ _relazione virtuale_ (_vista_): relazione derivata non memorizzata, ma utilizzabile nelle interrogazionie come se le fosse, definita tramite funzioni.
	
A causa della difficoltà di tenere allineate viste materializzate spesso le basi di dati permettono soltanto di definire relazioni virtuali, solitamente risolte sostituendo alla vista la sua defoinizione e cioè componendola con l'espressione.

Gli aggiornamenti dei dati non sono spessi permessi tramite viste in quanto la semantica non è chiara.

## Equivalenza di espressioni algebriche

L'algebra relazionale permette di formulare espressioni equivalenti. Si mostrano le più importanti.

1. Atomizzazione delle selezioni

$$
\sigma_{F_1 \land F_2}(E)
$$

2. Idempotenza delle proiezioni

$$
\pi_X(E) = \pi_X ( \pi_{XY} (E) )
$$

3. Anticipazione della selezione rispetto al join

$$
\sigma_F (E_1 \bowtie E_2) = E_1 \sigma_F (E_2)
$$

4. Anticipazione della proiezione rispetto al join

$$
\pi_{X_1 Y_2} (E_1 \bowtie E_2) = E_1 \bowtie \pi_{Y_2 (E_2)}
$$

5. Inglobamento di una selezione in un prodotto cartesiano a formare un join

$$
\sigma_F (E_1 \bowtie E_2) = E_1 \bowtie_F E_2
$$

\part{SQL}

# Concetti base di SQL

Lo Structured Query Language (SQL, pronunciato _sequel_) è il linguaggio per le basi di dati relazionali. Si articola in:

- DDL (Data Definition Language): creazione e modifica degli schemi del database.
- DML (Data Manipulation Language): inserimento, modifica ed eliminazione dei dati.
- DQL (Data Query Language): interrogazione dei dati.
- DCL (Data Control Language): creazione e gestione degli strumenti per l'accesso i dati.

Vi sono diversi standard, suddivisi in SQL-1, SQL-2 e SQL-3. Nel corso si utilizza SQL-2 e alcune funzionalità di SQL-3.

## Definizione dei dati (TODO)

## Interrogazione dei dati

Le interrogazioni rientrano nel DML (Data Manipulation Language). Le interrogazioni sono espresse in maniera dichiarativa, a differenza dell'algebra relazionale che è invece procedurale. Il DBMS possiede un componente, detto query optimizer, che analizza l'interrogazione e formila un'interrogazione nel linguaggio procedurale interno alla base di dati. Questo livello è nascosto all'utente che deve preoccuparsi solo di scrivere interrogazioni leggibili.

### Interrogazioni di base

Un'interrogazione SQL è specificata dall'istruzione `select` (detta clausola), di base è così composta:

```default
select Attributo [[as] alias] {, Attributo [[as] alias]}
from Tabella [[as] alias] {, Tabella [[as] alias]}
[where Condizione]
```

L'interrogazione restituisce le righe appartenenti al prodotto cartesiano delle tabelle specificate dalla clausola `from` che rispettano condizioni specificate dalla clausola `where`. Le colonne sono quelle specificate dalla clausola `select`.

Attributi e tabelle possono essere associati a un alias. Al posto degli attributi in `select` può comparire `*` che specifica di restituire tutte le colonne. Al posto degli attributi possono apparire espressioni generiche sul valore degli attributi.

La clausola `where` ammette un'espressione booleana, i cui predicati semplici utilizzano gli operatori `=, <>, <, >, <=, >=` e l'espressione è costruita con gli operatori `and, or, not`. L'espressione viene valutata riga per riga: se per una riga è vero il predicato essa appartiene al risultato dell'interrogazione, viceversa non appartiene. Nei predicati semplici il confronto tra stringhe avviene con l'operatore `Attributo like Stringa` dove `Stringa` può contenere i caratteri specali `_` e `%` che indicano rispettivamente un singolo carattere o un numero arbitrario di caratteri.

### Join

Si osserva che è possibile effettuare un join attraverso la clausola `where` e `from`: selezionando più tabelle se ne ottiene il prodotto cartesiano; se in `where` si mette una condizione di uguaglianza sugli attributi che esplicitano il legame tra le tabelle. QUando si utilizzano più tabelle è possibile usare la sintassi `nomeTabella.attributo` per riferirsi all'attributo della tabella specificata.

SQL ha però una sintassi specifica per il join, che passa attraverso la clausola `from`. Questa permette di aggiungere il join esplicito, attraverso la sintassi `from Tabella [[as] alias] {[TipoJoin] join Tabella [[as] Alias] on Condizione}` dove `TipoJoin` può essere `inner, right [outer], left [outer], full [outer]`. Il tipo `inner` rappresenta il theta-join. Gli outer join sono utili se si vogliono mantenere quelle righe che non hanno corrispondenze, introducendo valori nulli per le colonne della tabella che non ha corrispondenza.

### Valori nulli

Per gestire i valori nulli nei predicati SQL-2 utilizza una logica a tre valori. Se il predicato contiene attributi non nulli allora esso sarà vero o falso; qualora vi sia un attributo nullo allora l'espressione è di tipo `unknown` e in generale la tupla non appartiene al risultato. Per selezionare o meno i termini con valori nulli si utilizza la sintassi `Attributo is [not] null`.

### Duplicati

Nell'algebra relazionale una tabella è una relazione matematica e quindi un insieme, pertanto non possono apparire duplicati. In SQL vi è invece la possibilità di duplicati. Si possono eliminare le righe duplicate specificando `distinct` immediatamente dopo `select`.

### Ordinamento

SQL permette di ordinare le righe del risultato di un'interrogazione tramite la clausola `order by AttributoOrdinamento [asc | desc] {, AttributoOrdinamento [asc | desc]}` posta alla fine. Si specificano gli attributid a usare per l'ordinamento, in caso di parità si considerano gli attributi successivi in sequenza. L'ordinamento può essere ascendente o discendente rispettivamente specificando `asc` o `desc`, di default ordina in maniera ascendente.

### Operatori aggregati

Gli operatori aggregati sono delle funzioni applicate su un insieme che restituiscono un valore. Prima viene eseguita l'interrogazione considerando le clausole `from` e `where`, successivamente l'operatore aggregato viene applicato alla tabella contenente il risultato dell'interrogazione. Vi sono cinque operatori aggregati:

- `count (< * | [distinct | all] ListaAttributi >)`: se scritto con `*` restituisce il numero di righe della tabella; se scritto con `all ListaAttributi` restituisce il numero di righe che hanno un valore diverso da `null` per gli attributi in `ListaAttributi`; se scritto con `distinct ListaAttributi` restituisce il numero di righe della tabella con valori unichi in `ListaAttributi`; se scritto solo con `ListaAttributi` si assume `all ListaAttributi`.
- `< sum | max | min | avg > ([distinct | all] EspressioneAttributi)`: gli operatori `sum`, `max`, `min` e `avg` restituiscono rispettivamente la somma dei valori in `EspressioneAttributi`, il valore massimo, il valore minimo e la media dei valori. `distinct` elimina i duplicati; `all` esclude i valori nulli.

### Raggruppamento

La clausola `group by` permette di partizionare le righe in sottoinsiemi, prende come argomento un insieme di attributi e divide in insiemi di righe che possiedono gli stessi valori per questo insieme di attributi. Qualora vi sia il `group by` allora nella `select` può apparire soltanto un sottoinsieme degli attributi usati per aggregare oltre agli operatori aggregati che vengono applicati su ogni osttoinsieme. `group by` va posto dopo il `where`, SQL infatti esegue prima le clausole `from` e `where` come le altre query, infine aggrega.

La clausola `where` non accetta predicati contenenti operatori aggregati. Per esprimere condizioni di tipo aggregato è necessario utilizzare la clausola `having`. Se non vi è la clausola `group by` vi è un unico insieme di righe che corrisponde alla tabella risultato intera, dunque `having` viene applicato all'intera tabella, a questo punto il risultato potrebbe essere vuoto.

### Operazioni insiemistiche

Vi sono gli operatori insiemistici `union`, `intersect` ed `excpet`. La sintassi è: `SelectSQL {<union | intersect | except> [all] SelectSQL}`. A meno che non si specifichi `all` il risultato della query elimina automaticamente i duplicati. A differenza dell'algebra relazione gli schemi delle relazioni non devono essere identici ma, attributi sulla stessa posizione, devono avere domini compatibili. Chiaramente devono anche essere dello stesso numero.

### Interrogazioni nidificate

SQL supporta le interrogazioni nidificate che permettono di inserire interrogazioni all'interno di altre interrogazioni. La nidificazione può avvenire nelle tre clausole `select`, `from` e `where.`

Usare le interrogazioni nidificate nella clausola `where` permette di confrontare un attributo con il risultato di una query, ammesso che i due domini siano compatibili. Alla destra degli operatori di confronto si può specificare `any` o `all`; nel primo caso l'espressione è vera se l'attributo soddisfa l'operatore con almeno una riga del risultato dell'interrogazione nidificata; nel secondo se soddisfa l'operatore con tutte le righe del risultato.

## Manipolazione dei dati

### Inserimento

L'inserimento avviene attraverso il comando:

```
insert into NomeTabella [ Attributo1, ..., AttributoN]
	values <(Valore1, ..., ValoreN) {, (Valore 1, ..., ValoreN)} | SelectSQL>
```

Data la lista attributi si assegna all'attributo $i$ il valore in posizione $i$ nella lista valori. Se non è specificato un valore si assegna se presente un valore di default, altrimenti il valore nullo. Se si vincola un vincolo not null l'inserimento viene rifiutato. È anche possibile aggiungere degli insiemi di righe estratti con la `SelectSQL`, in questo caso all'attributo $i$ viene inserito il valore dell'espressione $i$ nella `select`.

### Cancellazione

La cancellazione dei dati avviene attraverso il comando:

```
delete from NomeTabella [ where Condizione ]
```

il comando elimina tutte le righe che soddisfano le condizione specificata. Se non è specificata la clausola `where` allora vengono eliminate tutte le righe. La clausola `where` è identica a quella della `select` per cui possono comparire interrogazioni nidificate nelle condizioni.

### Modifica

La modifica dei dati avviene col comando `update` che permette di modificare una o più righe della tabella data, eventualmente che soddisfano una condizione data. Se non vi è nessuna condizione si suppone che sia vera su tutte le righe.

```
update NomeTabella
	set Attributo = <Espressione | SelectSQL | null | default>
		{, Attributo = <Expressione | SelectSQL | null | default>}
	[where Condizione]
```

Bisogna porre attenzione perchè nel caso di due aggiornamenti consecutivi, il primo potrebbe influenzare la condizione del secondo su alcune righe e questo potrebbe non essere un comportamento desiderato.

# Concetti avanzati di SQL

## Trigger

Un trigger permette di definrire un comportamento automatico della base di dati a fronte di un evento di modifica dei dati.

## Transazioni

Una _transazione_ è un'unità elementare di lavoro svolta da un'applicazione con caratteristiche di correttezza, robustezza e isolamento. In SQL le transazioni sono utili quando si vuole modificare il contenuto della base di dati. Un sistema che mette a disposizione un meccanismo per definire ed eseguire transazioni è detto sistema transazionale.

### Specifica di transazioni

Una transazione è specificata racchiudendo una sequenza di istruzioni all'interno di una coppia di istruzioni che ne specificano inizio e fine.

In SQL l'istruzione di inizio è `start transaction`. A questo punto si possono inserire varie istruzioni, tra cui due di fine. La `commit work` conclude positivamente la transazione ed salva gli aggiornamenti effettuati; la `rollback now` annulla gli aggiornamenti effettuati e porta la base di dati allo stato precedente all'inizio della transazione. Quest'ultima fine risulta utile nei casi in cui, dopo vari aggiornamenti, si arrivi a una condizione che deve far annullare tali aggiornamenti.

Esempio:

```
start transaction;
update ContoCorrente
	set Saldo = Saldo + 10
	where NumConto = 12202;
update ContoCorrente
	set Saldo = Saldo - 10
	where NumConto = 42177;
select Saldo into A
	from ContoCorrente
	where NumConto = 42177;
if A >= 0
	then commit work;
	else rollback work;
```

Alcuni sistemi adottano la _modalità autocommit_: ogni istruzione da sola è una transazione, non sono richieste le istruzioni `start transaction` e `commit`.

### Proprietà delle transazioni

Il codice eseguito all'interno di una transazione gode di quattro proprietà dette _proprietà ACID_ (sta per Atomicity, Consistency, Isolation, Durability). Si descrivono queste proprietà.

Atomicità
: La proprietà di atomicità richiede che la transazione sia un'unità indivisibile di esecuzioni. O vengono resi effettivi tutti gli effetti della transazione o nessuno. Si garantisce quindi che la base di dati non rimanga in uno stato intermedio attraversato durante l'esecuzione della transazione. Se durante l'esecuzione di una transazione vi è un errore o una condizione che non ne permette il compimento, allora il sistema deve annullare la transazione (_abort_) e ricostruire lo stato iniziale. La transazione può essere annullata o con una `rollback work` (si dice _suicidio_) o a seguito di un guasto del sistema (si dice _omicidio_).

Consistenza
: La proprietà di consistenza richiede che una transazione non debba violare nessun vincolo di integrità della base di dati. Se durante una transazione viene violato un vincolo, il sistema o abortisce la transazione o corregge la violazione. Un vincolo violato si dice di tipo _immediato_ se la base di dati può agire immediatamente senza abortire la transazione e correggendo il vincolo; un vincolo violato si dice _differito_ se la verifica può essere effettuata soltanto alla fine, giunti alla `commit work`, in questo caso bisogna abortire la transazione.

Isolamento
: La proprietà di isolamento richiede che l'esecuzione di una transazione debba essere indipendente dalla contemporanea esecuzione di altre transazioni. Il risultato dell'esecuzione concorrente di transazioni deve essere lo stesso qualora ciascuna fosse eseguita da sola. In caso di concorrenza potrebbero infatti nascere diversi problemi:

- _Lost Update_: due utenti $U_1$ e $U_2$ leggono lo stesso dato $X$ e lo aggiornano. Se $U_2$ legge il dato prima che $U_1$ scrive allora l'aggiornamento è perso.
- _Dirty Read_: un utente $U_1$ aggiorna un dato $X$ e fallisce l'operazione. Se $U_2$ legge il dato $X$ prima dell'undo allora $U_2$ legge un dato sbagliato.
- _Incorrect Summary_: se un utente $U_1$ effettua delle operazioni aggregate su un insieme di tuple mentre un altro utente $U_2$ le aggiorna allora $U_1$ sta aggregando considerando alcuni valori aggiornati e altri no.

Tutti i problemi di consistenza si risolvono utilizzando dei lock di read/write sulla relazione prima l dell'inizio della transazione.

Persistenza
: La proprietà di persistenza richiede che l'effetto di una transazione che ha eseguito il commit non venga perso. Il DBMS mantiene un log dove sono annotate tutte le operazioni, in questo modo in caso di malfunzionamenti tra l'impegno a scrivere i dati su disco e l'effettiva scrittura i dati non persi,

\part{Progettazione di basi di dati}

# Metodologie di progettazione

## Fasi di progettazione

Il ciclo di vita di un sistema informativo comprende diverse fasi: studio di fattibilità; raccolta e analisi del requisiti; progettazione; implementazione; validazione e collaudo; funzionamento. Ci si concentra adesso sulla fase di progettazione, con un approcio basato sui dati cioè in cui l'attenzione è posta sui dati e sulle loro proprietà, prevedendo prima la progettazione della base dei dati e poi la realizzazione delle applicazioni che la utilizzano. Si ricorda che un sistema informativo è formato da vari componenti, tra cui la base di dati, la cui importanza giustifica uno studio autonomo della progettazione dei dati.

La metodologia di progettazione per le basi di dati è divisa da tre fasi:

- Progettazione concettuale: date in input le specifiche sui dati della realtà di interesse produce in output uno schema concettuale basato su un modello concettuale dei dati. Questo permette di descrivere i dati senza tenere conto degli aspetti implementativi.
- Progettazione logica: dato in input lo schema concettuale produce uno schema logico basato su un modello logico. Lo schema logico si ottiene utilizzando anche le specifiche sulle operazioni per rendere queste efficienti. Permette cioè di tradurre lo schema concettuale nel modello dei dati usato dalla base di dati, che si ricorda essere indipendente dall'organizzazione fisica. Permette di usare tecniche formali di verifica della qualità.
- Progettazione fisica: dato in input lo schema logico produce lo schema fisica deid ati basato su un modello fisoco. Viene dunque completato lo schema logico con la specifica dei parametri fisici di memorizzazione dei dati.

La progettazione di una base di dati fornisce non solo lo schema fisico ma anche lo schema concettuale, molto utile per descrivere i dati ad alto livello e a scopi documentativi, e lo schema logico, che prescinde dagli aspetti implementativi ed è utile per definire le operazioni di interrogazione e aggiornamento dei dati.

## Modello entità relazione

Il modello entità relazione (modello E-R) è un modello concettuale dei dati. Fornisce una serie di costrutti utili a rappresentare la realtà di interesse, indipendentemente dall'organizzazione logica e fisica dei dati. La rappresentazione grafica dei costrutti permette di ottenere un diagramma che rappresenta lo schema E-R da noi definito.

Si vedono ora i costrutti del modello E-R.

![Rappresentazione grafica dei costrutti del modello E-R](img/modello_er.png){ width=300px }

Entità
: Un'entità rappresenta una classe di oggetti. Un'occorrenza di un'entità è un oggetto della classe che l'entità rappresenta. Nello schema ogni entità ha un nome univoco ed è rappresentata da un rettangolo con il nome dell'entità all'interno.

Relazioni
: Una relazione rappresenta un legame logico tra due o più entità. Un'occorrenza di una relazione è un'ennupla costituita dalle occorrenze delle entità coinvolte. Una conseguenza di questo fatto è che una relazione è una relazione matematica e dunque non vi possono comparire ennuple uguali. Vi possono essere relazioni ricorsive su una stessa entità, in questo caso se la relazione non è simmetrica è necessario indicare i ruoli dell'entità nella relazione. Nello schema ogni relazione ha un nome univoco ed è rappresentata da un rombo con il nome della relazione all'interno e da linee che connettono la relazione con le sue entità; nel caso di relazioni ricorsive il ruolo è definito con un nome sulle linee uscenti dall'entità verso la relazione. Si preferisce usare sostantivi invece che verbi nei nomi delle relazioni.

Attributi
: Un attributo rappresenta una proprietà elementare di un'entità o di una relazione di interesse ai fini dell'applicazione. Un attributo ha un nome univoco sull'entità o la relazione e gli associa un valore appartenente a un dominio, ovvero l'insieme dei valori ammissibili per l'attributo. Un attributo può essere composto da un gruppo di attributo, in questo caso si dice attributo composto, viceversa si dice attributo atomico.

Cardinalità delle relazioni
: La cardinalità delle relazioni, specificata per ogni entità che partecipa a una relazione, descrive il numero minimo e massimo di occorrenza di relazione a cui un'entità può partecipare. Si può assegnare qualunque intero non negativo per i valori di minimo e massimo, più il simbolo N, detto "molti", che indica un numero arbitrario maggiore o uguale a 1. Se la cardinalità minima è 0 si dice che la partecipazione è opzionale; se è 1 si dice che la partecipaione è obbligatoria. Nel caso di relazioni binarie si dice relazione uno a uno se la cardinalità massima di entrambe le entità è 1; relazioe uno a molti se la cardinalità massima di una relazione è 1 e l'altra N; relazione molti a molti se entrambe le entità hanno cardinalità massima N. Nello schema E-R le cardinalità si indicano tra parentesi `(<cardinalità minima>, <cardinalità massima>` poste sulla linea che collega l'entità alla relazione.

Cardinalità degli attributi
: La cardinalità di un attributo descrive il numero minimo e massimo di valori associati all'entità o relazione alla quale l'attributo è connesso. Se cardinalità minima e massima sono pari a 1 si omette. Se la cardinalità minima è pari a 0 allora l'attributo è detto opzionale e può assumere valore nullo; se la cardinalità massima è pari a 1 l'attributo è detto obbligatorio. Anche in questo caso il valore massimo può essere un numero arbitrario maggiore o uguale a 1 rappresentato dal simbolo `N`, in questo caso l'attributo si dice multivalore.

Identificatori delle entità
: Un identificatore per un'entità è un insieme di attributi ed entità che rappresentano univocamente un'occorrenza di un'entità. Ogni entità deve avere un identificatore. Se l'identificatore è formato soltanto da attributi dell'entità si dice interno; se l'identificatore contiene un'altra entità questo si dice esterno e l'entità identificata è detta eneitàt debole. Si osserva che: un identificatore può essere composto solo da attributi con cardinalità `(1, 1)`; un'identificazione esterna può coinvolgere una o più entità che devono partecipare a una relazione a cui l'entità identificata partecipa con cardinalità `(1, 1)`.

Cardinalità delle relazioni e degli attributi e identificatori delle entità rappresentano vincoli di integrità. Si vede ora un nuovo, ultimo, costrutto,

Generalizzazioni
: Le generalizzazioni rappresentano legami logici tra un'entità generale detta padre che comprende una o più entita dette figlie. Si dice che il padre generalizza le entità figlie e che queste sono specializzazioni del padre. Ogni occorrenza di un'entità figlia è anche occorrenza dell'entità padre; ogni proprietà dell'entità padre (attributi, relazioni, identificatori e generalizzazioni) è anche proprietà dell'entità figlie. Una generalizzazione si classifica come:

- O totale se ogni occorrenza dell'entità padre è un'occorrenza di almeno un'entità figlia o parziale altrimenti;
- o esclusiva se ogni occorrenza dell'entità padre è al più un'occorrenza di un'entità figlia o sovrapposta altrimenti.

Le generalizzazioni sovrapposte possono essere trasformare in generalizzazioni esclusive aggiungendo l'intersezione delle entità che si sovrappongono. Una generalizzazione si rappresenta mediante una freccia che congiunge le entità figlie con l'entità padre. Se la generalizzazione è totale la freccia è disegnata con tratto pieno, se è parziale la freccia è disegnata con tratto vuoto.

### Documentare lo schema E-R (TODO)

# Progettazione concettuale (TODO)

# Progettazione logica

La progettazione logica si divide in due fasi:

1. Ristrotturazione dello schema entità relazione: dato lo schema concettuale e il carico applicativo lo schema concettuale viene ristrotturato, si crea un nuovo schema concettuale dipendente dagli aspetti realizzativi che rende più semplice la traduzione.
2. Traduzione verso il modello logico: dato il modello logico scelto e lo schema concettuale si crea lo schema logico applicando strategie di ottimizzazione basate sul modello logico scelto.

## Ristrotturazione dello schema E-R

La ristrotturazione dello schema E-R si suddivide in quattro fasi ora descritte.

### Analisi delle ridondanze

In uno schema concettuale una ridondanza è la presenza di un dato che può essere derivato. Bisogna decidere se mantenere o eliminare le ridondanze presenti. Una ridondanza si può presentare in più modi:

- per ogni occorrenza come attributo derivabile da altri attributi della stessa entità o relazione;
- come attributo derivabile da attributi di altre entità o relazioni;
- caso particolare del precedente, come attributo derivabile contando le occorrenze di altre entità o relazioni;
- come relazione derivabile dalla composizione di altre relazioni in presenza di cicli.

Un dato derivato non è per forza un male, ma pu aiutare a ridurre il numero di accessi. Questi va però aggiornato. Per decidere se mantenere una ridondanza bisogna confrotnare il costo di esecuzione dell'operazione per derivare tale dato con l'uso di memoria e il costo di aggiornamento per mantenere il dato ridondante.

### Eliminazione delle generalizzazioni

I DBMS tradizionali non permettono di rappresentare una generalizzazione, dunque è necessario eliminarle sostituendole con altri costrutti dello schema E-R.

Si consideri il seguente schema E-R:

![Uno schema E-R con generalizzazione](img/schema_er_generalizzazioni.png){ width=300px }

I metodi possibili per eliminare la generalizzazione sono:

1. Accorpamento delle entità figlie nell'entità padre: si eliminano le entità figlie e si accorpano nel padre, che ne raccoglie attributi e partecipazioni ad associazioni. Inoltre il padre prende un nuovo attributo che identifica il tipo, cioè quale delle figlie è. Nel caso di generalizzazione parziale, il tipo può anche essere nullo. Anche gli attributi ereditati possono essere nulli qualora l'istanza del padre non appartenga alla figlia da cui ha ereditato. Nel caso una figlia abbia un'associazione questa deve avere cardinalità minima pari a 0 perchè il padre potrebbe non essere di quel tipo. Questa soluzione conviene quando le operazioni non fanno distinzione tra gli attributi delle entità padre e figlie.
2. Accorpamento dell'entità padre nelle entità figlie: l'entità padre viene eliminata e i suoi attributi, identificatori e relazioni vengono ereditati dalle entità figlie. Questa soluzione è possibile solo quando la generalizzazione è totale, altrimenti ci sarebbe occorrenze dell'entità padre che non sono occorrenze delle entità figlie e quindi non verrebbero rappresentate.
3. Sostituzione della generalizzazione con relazioni: la generalizzazione viene sostituita da associazioni uno a uno che legano il padre con le figlie. Bisogna aggiungere i vincoli: ogni occorrenza dell'entità padre non può partecipare contemporanemanete a più di una relazione con le entità figlie; se la generalizzazione è totale ogni occorrenza del padre deve partecipare a un'occorrenza della relazione con l'entità figlia. Questa soluzione conviene quando la generalizzazione non è totale e ci sono operazioni che si riferiscono soltanto a una delle figlie.

![Eliminazione delle generalizzazioni nello shchema E-R precedente](img/schema_er_eliminazione_generalizzazioni.png){ width=300px }

### Partizionamento/accorpamento di concetti

In base al tipo di operazioni richieste si accorpano/partizionano entità e relazioni. Il principio da applicare è: si riducono gli accessi partizionando attributi di uno stesso concetto che vengono acceduti da operazioni diverse; si accorpano attributi di concetti diversi che vengono aacceduti dalle stesse operazioni.

Partizionamento di entità
: Vi sono due modi di partizionare le entità, detti decomposizione. La decomposizione verticale di un'entità consiste nel suddividere l'entità operando sui suoi attributi, cioè creando una seconda entità debole con una relazione uno a uno con l'entità originale e che prende una parte dei suoi attributi. La decomposizione orizzontale opera sulle occorrenze delle entità, ovvero crea due entità separate con gli stessi attributi ma di tipo diverso (corrisponde cioè a una generalizzazione). Con il partizionamento verticale si creano relazioni piccole che con pochi accessi permettono di recuperare molti dati, dunque è utile se bisogna spesso accedere soltanto a un sottoinsieme degli attributi dell'entità.

![Esempio di decomposizione verticale](img/decomposizione_verticale.png){ width=300px }

Eliminazione di attributi multivalore
: Il modello relazionale non permette di rappresentare direttamente attributi multivalore. Data un'entità $E$ con attributo multivalore $R$ di cardinalità $(A, B)$ si crea una nuova entità $R$ collegata ad $E$ con una relazione di cardinalità $A-B$. Se $A = 0$ allora la partecipazione dell'entità $E$ alla relazione è opzionale.

Accorpamento di entità
:

### Scelta degli identificatori

## Traduzione nel modello logico

![Tabelle riassuntive traduzione nel modello logico](img/tabella_traduzione_logico.png){ width=300px }

# Normalizzazione

## Introduzione

Una _forma normale_ è una proprietà di uno schema di base di dati che ne certifica la qualità. La _normalizzazione_ è un procedimento che permette di trasformare schemi non normalizzati in una forma normale.

![Relazione con anomalie](img/relazione_anomalie.png){ width=300px }

Uno schema non in forma normale si presenta quando si usa un'unica relazione per rappresentare informazioni eterogenee. Nascono diversi inconvenienti:

- _ridondanze_: dati ripetuti in più tuple senza aggiungere informazioni significative;
- _anomalia in inserimento_: l'inserimento di una tupla non è possibile se si devono aggiungere informazioni relative a uno solo dei concetti espressi dalla relazione se non esiste un intero insiemi di concetti in grado di inserire la tupla completa (o almeno la sua chiave primaria, che non può essere nulla);
- _anomalia in cancellazione_: la cancellazione di una tupla, qualora non sia più valido solo uno dei concetti espressi dalla relazione, comporta l'eliminazione anche dei concetti che mantengono la loro validità;
- _anomalia in aggiornamento_: in caso di ridondanza l'aggiornamento deve essere ripetuto per ciascuna occorrenza dei dati.

## Dipendenze funzionali

Data una relazione $r$ su uno schema $R(X)$ e due sottoinsiemi di attributi $Y, Z$ di $X$, si dice che esiste una _dipendenza funzionale_ tra $Y$ e $Z$ e si scrive $Y \implies Z$ sse per ogni coppia di tuple $t_1, t_2$ t.c. $t_1[Y] = t_2[Y]$ allora $t_1[Z] = t_2[Z]$. Si dice anche $Y$ implica $Z$ o $Z$ dipende funzionalmente da $Y$. Si dice che la dipendenza funzionale $Y \implies Z$ è _non banale_ sse $Z$ non compare tra gli attributi di $Y$.

Una dipendenza funzionale è un vincolo di integrità associato allo schema e un'istanza è considerata valida sse soddisfa la dipendenza funzionale.

Nell'esempio della relazione con anomalie vi è una dipendenza funzionale $\text{`Impiegato`} \implies \text{`Stipendio`}$ in quanto il valore di `Impiegato` determina `Stipendio`.

Si osservano diverse proprietà delle dipendenze funzionali. (i) data una dipendenza funzionale $X \implies Z$ e $Z$ composta dagli attributi $A_1, \dots, A_k$ allora la dipendenza funzionale vale sse $X \implies A_1, \dots, X \implies A_k$. (ii) sia $r$ una relazione, sia $K$ una chiave di $r$, allora esiste una dipendenza funzionale tra $K$ e ogni altro attributo in $r$. Si verifica osservando che per definizione di chiave esiste una e una sola tupla con gli stessi valori su $K$ quindi per $K$ al primo membro la definizione di dipendenza funzionale vale sempre.

Vi sono diverse regole di inferenza:

- Regola riflessiva: $Y \subseteq X \vDash X \implies Y$
- Regola di arricchimento: $(X \implies Y) \vDash XZ \implies YZ$
- Regola transitiva: $(X \implies Y, Y \implies Z) \vDash X \implies Z$
- Regola di decomposizione: $X \implies YZ \vDash (X \implies Y, X \implies Z)$
- Regola di unione: $(X \implies Y, X \implies Z) \vDash X \implies YZ$
- Regola pseudotransitiva: $(X \implies Y, WY \implies Z) \vDash WX \implies Z$

## Forma normale di Boyce e Codd

Sia $r$ una relazione, sia $K$ una chiave di $r$. Ogni dipendenza funzionale nella forma $K \implies Y$ non causa anomalie o ridondanze in quanto non esiste nessuna coppia di tuple distinte con valori uguali su $K$. Anomalie e ridondanze sono cioè causate da dipendenze funzionali $X \implies Y$ che ammettono la presenza di tuple distinte con stessi valori in $X$. Si arriva così alla seguente definizione.

Una relazione $r$ si dice in _forma noramle di Boyce e Codd_ (BCNF) sse per ogni dipendenza funzionale non banale $X \implies Y$, $X$ è una superchiave per $r$.

Una relazione in forma normale di Boyce e Codd non presenta ridondanze e anomalie causate da dipendenze funzionali.

Se una relazione non rispetta la forma normale di Boyce e Codd è possibile applicare un processo di normalizzazione. Il processo si fonda su un criterio: se una relazione rappresenta più concetti indipendenti, allora va decomposta in relazioni più piccole, una per ogni concetto. Costruendo la relazioni in maniera tale che per ogni dipendenza non banale esiste una diversa relazione la cui chiave è il primo membro della dipendenza stessa si ottengono relazioni in forma normale di Boyce e Codd. Le decomposizioni devono portare a uno schema normale, e ogni decomposizione deve mantenere le proprietà di decomposizione senza perdita e conservazione delle dipendenze.

## Decomposizioni

### Decomposizione senza perdita

Sia $r$ una relazione su uno schema $R(X)$, siano $X_1, X_2$ due sottoinsiemi di $X$ t.c. $X_1 \cup X_2 = X$. Si dice che $r$ si _decompone senza perdita_ su $X_1$ e $X_2$ sse il join delle due proiezioni di $X_1$ e $X_2$ è uguale a $r$ stessa.

Si dice anche che $r$ garantisce il join senza perdita.

Si da ora una condizione sufficiente ma non necessaria che garantisce la decomposizione senza perdita.

Sia $r$ una relazione su uno schema $R(X)$, siano $X_1$ e $X_2$ sottoinsiemi di $X$ t.c. $X_1 \cup X_2 = X$, sia $X_0 = X_1 \ cap X_2$, allora $r$ si decompone senza perdita su $X_1$ e $X_2$ se soddisfa o la dipendenza funzionale $X_0 \implies X_1$ o la dipendenza funzionale $X_0 \implies X_2$.

### Conservazione delle dipendenze

Una decomposizione rispetta la conservazione delle dipendenze sse in ogni decomposizione ottenuta ciascuna dipendenza funzionale dello schema originale coinvolge attributi che compaiono tutti insieme in uno degli schemi decomposti.

## Altre forme normali

Esistono schemi che violano la forma normale di Boyce Codd per cui non esiste nessuna decomposizione che ne conserva le dipendenze. Si rilassa la definizione di forma normale di Boyce Codd e si definiscono altre tre forme normali.

### Terza forma normale

Una relazione $r$ si dice in _terza forma normale_ (3NF) sse per ogni dipendenza funzionale non banale $X \implies Y$, o $X$ è una superchiave di $r$ o $Y$ appartiene ad una chiave di $r$.

Una definizione equivalente è la seguente. Una relazione $r$ si dice in terza formale normale sse non esistono dipendenze transitive (ovvero dipendenze $X \implies Z$ t.c. esiste $X \implies Y$ e $Y \implies Z$) con chiave a primo membro. Questa definizione vale perchè se così fosse si otterrebbe una dipendenz

Si può dimostrare che ogni relazione può essere decomposta in 3NF garantendo  decomposizione senza perdita e conservazione delle dipendenze.

### Seconda forma normale

Una dipendenza funzionale $K \implies Y$ si dice _dipendenza parziale_ sse esiste $A \in K$ t.c. esiste un'altra dipendenza funzionale $(K - A) \implies Y$. Ovvero si possono togliere attributi al primo membro della dipendenza funzionale e comunque si ottiene un'altra dipendenza funzionale della relazione.

Una relazione $r$ si dice in seconda formale normale (2FN) sse non esistono dipendenze parziali tra la chiave e altri attributi.

### Prima forma normale

Una relazione si dice in prima formale normale (1FN) sse non contiene attributi atomici.

\part{Altro}

# Organizzazione fisica

Nelle basi di dati un'operazione SQL passa attraversi diversi moduli. Dall'alto al basso:

1. _gestore delle interrogazioni_: ottimizza le interrogazioni e le trasforma in una forma interna a basso livello;
2. _gestore dei metodi_: conoscen la struttura fisica dei file e trasforma le richieste in operazioni di lettura e scrittura in memoria secondaria;
3. _gestore dei buffer_: media le operazioni di lettura e scrittura del gestore dei metodi, si occupa di mantenere in memoria principale porzioni di basi di dati garantendo efficienza ma al tempo stesso affidabilità;
4. _gestore della memora secondaria_ riceve le richieste dal gestore del buffer ed esegue le effettive richieste di lettura e scrittura fisiche.

## Gestore del buffer

I DBMS hanno necessità di salvare i dati in memoria secondaria per due motivi: la memoria principale non è abbastanza grande; la memoria principale non è persistente, e una caratteristica delle basi di dati è essere persistenti.

Si ricordano diverse proprietà della memoria secondaria. La memoria secondaria non è utilizzabile direttamente, ma i dati vanno trasferiti, in blocco, in memoria centrale. Le uniche operazioni possibili sono scrittura e lettura di un blocco, quindi la lettura di un bit richiedere di leggere l'intero blocco. Il tempo di accesso a un blocco non è costante ma dipende dall'ordine in cui vengono effettuati gli accessi. Questo tempo dipende infatti dal tempo di posizionamento della testina, tempo di latenza (tempo di ricerca del blocco) e tempo di trasferimento. Ne segue che per letture massicce, se i blocchi sono adiacenti, il tempo di accesso è ridotto.

L'interazione tra il DBMS e la memoria secondaria passa per una zona di memoria centrale detta buffer. Il gestore del buffer gestisce questa interazione. Un buffer è diviso in pagine, ognuna di dimensione pari a un numero intero di blocchi. Il gestore del buffer carica e scarica le pagine da e per la memoria secondaria. Può ricevere richieste di lettura e di scrittura; in caso di lettura cerca la pagina nel buffer e se non presente la carica; in caso di scrittura la pagina viene modificata nel buffer e poi scritta in memoria secondaria in maniera asicrona. Questa modalità permette di ridurre i tempi di accesso a memoria, evitando di passare per la memoria secondaria ad ogni operazione.

Il gestore del buffer mantiene alcune informazioni: un direttorio descrive il contenuto di ogni pagina indicando il file fisico e il blocco a cui corrisponde; per ogni pagina vengono mantenute delle variabili di stato, ad esempio un bit che indica se la pagina è stata modificata e un contatore che indica il numero di transazioni che la stanno utilizzando. La scrittura in memoria secondaria deve avvenire in maniera tale da garantire l'affidabilità.

## Gestore delle pagine

## Strutture primarie

Una struttura primaria stabilisce il criterio con cui disporre le tuple in un file.

### Strutture sequenziali

Una struttura sequenziale divide il file in blocchi di memoria logicamente consecutivi e inserisce le tuple secondo un certo criterio.

Struttura disordinata
: Nella struttura disordinata (o _seriale_ o _heap_) i record vengono inseriti in seguendo l'ordine di inserimento. La ricerca è efficiente e semplice, ma si tenga conto che la verifica di vincoli di di chiave potrebbe richiedere di scorrere sequenzialmente tutti i record. Similmente la ricerca richiede una scansione sequenziale di tutti i record, che quindi richiede un numero di accessi a memoria lineare nel numero di blocchi del file. La cancellazione avviene marcando il record come eliminato. La modifica avviene o modificando in loco il record o, se non c'è spazio, marcando quello corrente come eliminato e inserendone uno nuovo alla fine del file. Ne segue che vi è grosso spreco di spazio e quindi a volte è necessario riorganizzare il file. La struttura disordinata è molto usata con strutture secondarie.

Struttura sequenziale ad array
: La struttura sequenziale ad array è possibile quando le tuple sono di dimensione fissa. A un file sono associati $n$ blocchi e $m$ posizioni all'interno della tupla, vi è quindi un array $n \times m$. A ciascuna tupla è associato un indice $i$ e questa viene posta nella $i$-esima riga dell'array. Effettuare una ricerca in base al valore dell'indice è facile perchè è facile calcolare la pagina in cui risiede la tupla.

Struttura sequenziale ordinata
: La struttura sequenziale ordinata i record vengono inseriti in ordine in funzione di una certa chiave. Si osserva che non è possibile effettuare una ricerca binaria in quanto bisognerebbe avere informazioni sui blocchi dei file per trovare di volta in volta il blocco mediano. Il vantaggio è nelle operazioni che richiedono l'ordinamento utilizzato, favorendo operazioni su intervalli e aggregazioni. Vi sono problemi in inserimento e in cancellazioni, richiedendo riorganizzazioni più difficili della struttura disordinata.

### Strutture hash

## Indici

Una _struttura secondaria_ è un file utilizzato per ricercare dati in una struttura primaria.

Un _indice_ è una struttura ad albero usata per favorire l'accesso ai dati in base al valore di uno o più campi, detti chiave.

Gli indici sono utilizzati sia per realizzare strutture primarie che strutture secondarie.

![Un indice primario](img/indice_primario.png){ width=300px }

![Un indice secondario](img/indice_secondario.png){ width=300px }

Sia $f$ un file con un campo chiave $k$. Un _indice secondario_ è un file in cui ciascun record è logicamente composto da un valore della chiave $k$ e l'indirizzo (o gli indirizzi) fisici dei record in $f$ che contengono l'indirizzo $k$, ed è ordinato secondo il campo chiave. Un _indice primario_ è un indice che contiene al suo interno i dati o è realizzato su un file ordinato con lo stesso campo chiave su cui è definito l'indice.

Un file può avere un solo indice primario e più indici secondari. Un file la cui struttura primaria è hash o sequenziale con un criterio di ordinamento basato su una chiave diversa da quella del campo dell'indice, non può avere un indice primario. Un indice primario punta a un solo record per ciascun blocco (quello iniziale o quello finale) ed è quindi detto _sparso_. Un indice secondario punta a tutti i record ed è quindi detto _denso_.

Gli indici sono più piccoli dei file a cui fanno riferimento e quindi le ricerche sono più efficienti in quanto bastano poche pagine nel buffer.

## Indici nei DBMS

La maggior parte dei DBMS prevedono una struttura primaria sequenziale disordinata su cui è definito un indice secondario. Spesso vi è un indice definito sulla chiave primaria. Si possono aggiungere altri indici col comando (non standard, ma diffuso)

```
create [unique] index NomeIndice on NomeTabella ( ListaAttributi )
```

che crea un indice di nome `NomeIndice` sulla tabella `NomeTabella` sugli attributi in `ListaAttributi`. La parola chiave `unique` specifica che `ListaAttributi` è una superchiave per la relazione `NomeTabella`. Si può eliminare un indice con

```
drop index NomeIndice
```

# Sicurezza delle basi di dati (AI)

## Politiche e modelli

### Introduzione

Il controllo della sicurezza in una base di dati ruota attorno a tre obiettivi fondamentali — **segretezza**, **integrità** e **disponibilità** — e mira a impedire letture non autorizzate, modifiche o cancellazioni illegittime e negazioni di servizio verso utenti legittimi. Fra le tecnologie abilitanti (autenticazione, crittografia e controllo dell’accesso) ci si concentra sul **controllo dell’accesso**, la componente del DBMS incaricata di valutare ogni richiesta prima che diventi effettiva.

### Tecniche di protezione

*L’autenticazione* verifica l’identità di chi si connette. *Il controllo dell’accesso* stabilisce, richiesta per richiesta, se l’operazione è consentita. *La crittografia* rende intellegibili i dati solo a chi possiede la chiave. In un DBMS queste tecniche si integrano: l’autenticazione fornisce un’identità, il controllo dell’accesso interpreta le politiche di sicurezza e la crittografia tutela i dati persistenti o in transito.

### Politiche di sicurezza

Le **politiche di sicurezza** derivano dall’ambiente organizzativo e si articolano in:

* **Politiche di amministrazione** – stabiliscono chi può concedere o revocare permessi.  
  *Centralizzate* (un unico DBA) o *decentralizzate* (più autorizzatori), con la variante *ownership* in cui il creatore di un oggetto ne gestisce i diritti.

* **Politiche di controllo dell’accesso** – prescrivono “chi fa cosa su che cosa”.  
  - *Need‑to‑Know* realizza il minimo privilegio: si autorizzano solo le operazioni indispensabili.  
  - *Maximized Sharing* privilegia la condivisione, limitando il meno possibile.  

  A livello di sistema, un **sistema chiuso** concede solo ciò che è esplicitamente autorizzato; un **sistema aperto** nega solo ciò che è vietato.

#### Granularità e criteri di decisione

Il riferimento minimo è una relazione o, al limite, singoli attributi. Il controllo può essere:

* **dipendente dal nome**,  
* **dal contenuto** (es. accesso consentito se lo stipendio non supera una soglia),  
* **dal contesto** (orario, luogo, dispositivo),  
* **dalla storia** (numero di accessi pregressi).

#### Politiche discrezionali e mandatorie

Le **politiche discrezionali (DAC)** memorizzano per ciascun soggetto gli oggetti e i permessi concessi: sono flessibili ma non impediscono il *flusso* d’informazioni una volta che la lettura è avvenuta.  
Le **politiche mandatorie (MAC)** classificano soggetti e oggetti in *livelli di sicurezza* e impongono assiomi (lettura/​scrittura) che bloccano trasferimenti “verso il basso”, contrastando attacchi come il *cavallo di Troia*; la rigidità riduce la circolazione di informazioni ma aumenta la protezione. Nei sistemi reali DAC e MAC coesistono: la componente mandatoria filtra le autorizzazioni, quella discrezionale valuta le singole richieste.

## Modelli per il controllo dell’accesso

### Il modello di System R

Il prototipo IBM **System R** implementa una politica discrezionale in un **sistema chiuso** con amministrazione *decentralizzata per ownership*. Chi crea una relazione riceve tutti i privilegi e può delegarli.

#### Comandi *GRANT* e *REVOKE*

```text
GRANT <privilegi>|ALL ON <oggetti> TO <utenti>|PUBLIC [WITH GRANT OPTION]
REVOKE <privilegi>|ALL ON <oggetti> FROM <utenti>|PUBLIC
```

* **Privilegi**: `SELECT`, `INSERT`, `UPDATE` (colonne specificabili), `DELETE`.  
* `WITH GRANT OPTION` rende il privilegio delegabile; senza, resta solamente esercitabile.  
* La revoca è **ricorsiva**: se rimuovo un diritto, spariscono anche quelli che dipendono esclusivamente da esso, mantenendo invece le concessioni provenienti da sorgenti indipendenti.

#### Cataloghi di sicurezza

I diritti sono memorizzati come tuple nei cataloghi **SYSAUTH** (privilegi su tabelle/​viste) e **SYSCOLAUTH** (privilegi di colonna). Ogni privilegio delegabile porta un *timestamp*; la catena di concessioni e revoche si modella come un grafo, che il DBMS percorre per determinare gli effetti di una revoca.

### Autorizzazioni su viste

Le **viste** sono relazioni derivate che mascherano o aggregano dati. Concedendo permessi sulla vista si ottiene un **controllo basato sul contenuto** senza esporre la tabella originaria:

* Se la vista è su una singola relazione, il creatore eredita i propri permessi su quella relazione, salvo quelli non sensati sulla vista.  
* Se la vista combina più relazioni, i permessi disponibili sono l’intersezione di quelli che il creatore possiede su ciascuna componente.  
* Un permesso sulla vista è delegabile solo se il creatore possiede la *grant option* corrispondente su **tutte** le relazioni sottostanti.

In questo modo si possono distribuire sottoschemi orizzontali (filtri sulle tuple), verticali (proiezioni di colonne) o perfino statistiche aggregate, senza replicare i dati originali.

\appendix

# Richiami di teoria degli insiemi

Prodotto cartesiano
: Dati $n > 0$ $D_1, D_2, \dots, D_n$ insiemi detti domini si definisce prodotto cartesiano di $D_1, D_2, \dots, D_n$ e si scrive $D_1 \times D_2 \times \dots \times D_n$ l'insieme di tutte le $n$-uple $(v_1, v_2, \dots, v_n)$ tali che $v_1 \in D_1, v_2 \in D_2, \dots, v_n \in D_n$. Si dice grado il numero delle $n$ componenti delle $n$-uple del prodotto cartesiano.

Relazione
: Si definisce relazione tra gli insiemi $D_1, D_2, \dots, D_n$ un sottoinsieme di $D_1 \times D_2 \times \dots \times D_n$. Il numero di elementi della relazione è detto cardinalità.