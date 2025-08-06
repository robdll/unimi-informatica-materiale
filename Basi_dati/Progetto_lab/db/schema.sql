-- Active: 1744114486957@@127.0.0.1@5432@fioco_cicli@fioco_cicli
CREATE SCHEMA fioco_cicli;
--DROP SCHEMA fioco_cicli CASCADE;

--- Domini ---

CREATE DOMAIN prezzo AS numeric(9, 2) CHECK (VALUE >= 0);
CREATE DOMAIN sconto AS smallint CHECK (VALUE IN (0, 5, 15, 30));

--- FINE ---

--- Tabelle ---

CREATE TABLE Negozio (
	id bigint NOT NULL GENERATED ALWAYS AS IDENTITY,
	citta varchar(255) NOT NULL,
	via varchar(255) NOT NULL,
	civico varchar(6) NOT NULL,
	ora_apertura time NOT NULL,
	ora_chiusura time NOT NULL,
	chiuso_definitivamente boolean NOT NULL DEFAULT FALSE,
	PRIMARY KEY (id),
	UNIQUE (citta, via, civico),
	CHECK (ora_apertura < ora_chiusura)
);

CREATE TABLE Manager (
	negozio bigint NOT NULL,
	nome varchar(255) NOT NULL,
	cognome varchar(255) NOT NULL,
	password varchar(255) NOT NULL,
	PRIMARY KEY (negozio),
	FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE
);

CREATE TABLE Cliente (
	codice_fiscale char(16) NOT NULL,
	nome varchar(255) NOT NULL,
	cognome varchar(255),
	PRIMARY KEY (codice_fiscale)
);

CREATE TABLE Utente (
	cliente char(16) NOT NULL,
	email varchar(255) NOT NULL,
	password varchar(255) NOT NULL,
	UNIQUE (email),
	PRIMARY KEY (cliente),
	FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Tessera (
	cliente char(16) NOT NULL,
	negozio bigint NOT NULL,
	saldo integer NOT NULL DEFAULT 0,
	data_rilascio date NOT NULL,
	PRIMARY KEY (cliente),
	FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE CASCADE ON UPDATE CASCADE,
	FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	CHECK (saldo >= 0)
);

CREATE TABLE Prodotto (
	id bigint NOT NULL GENERATED ALWAYS AS IDENTITY,
	nome varchar(255) NOT NULL,
	descrizione text NOT NULL,
	PRIMARY KEY (id)
);

CREATE TABLE Magazzino_negozio (
	negozio bigint NOT NULL,
	prodotto bigint NOT NULL,
	quantita int NOT NULL DEFAULT 0,
	prezzo_cad prezzo NOT NULL,
	PRIMARY KEY (negozio, prodotto),
	FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE CASCADE ON UPDATE CASCADE,
	CHECK (quantita >= 0)
);

CREATE TABLE Fattura (
	id bigint NOT NULL GENERATED ALWAYS AS IDENTITY,
	cliente char(16) NOT NULL,
	negozio bigint NOT NULL,
	data date NOT NULL,
	sconto_percentuale sconto NOT NULL,
	PRIMARY KEY(id),
	FOREIGN KEY (cliente) REFERENCES Cliente(codice_fiscale) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE
);

CREATE TABLE Prodotto_fattura (
	fattura bigint NOT NULL,
	prodotto bigint NOT NULL,
	quantita int NOT NULL,
	prezzo_cad prezzo NOT NULL,
	PRIMARY KEY (fattura, prodotto),
	FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (fattura) REFERENCES Fattura(id) ON DELETE CASCADE ON UPDATE CASCADE,
	CHECK (quantita >= 0)
);

CREATE TABLE Fornitore (
	p_iva char(11) NOT NULL,
	nome varchar(255),
	citta varchar(255) NOT NULL,
	via varchar(255) NOT NULL,
	civico varchar(6) NOT NULL,
	PRIMARY KEY (p_iva)
);

CREATE TABLE Magazzino_fornitore (
	fornitore char(11) NOT NULL,
	prodotto bigint NOT NULL,
	quantita int NOT NULL,
	prezzo_cad prezzo NOT NULL,
	PRIMARY KEY (fornitore, prodotto),
	FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (fornitore) REFERENCES Fornitore(p_iva) ON DELETE CASCADE ON UPDATE CASCADE,
	CHECK (quantita >= 0)
);

CREATE TABLE Ordine(
	id bigint NOT NULL GENERATED ALWAYS AS IDENTITY,
	negozio bigint NOT NULL,
	fornitore char(11) NOT NULL,
	prodotto bigint NOT NULL,
	data_consegna date NOT NULL,
	quantita int NOT NULL,
	prezzo_cad prezzo NOT NULL,
	PRIMARY KEY(id),
	FOREIGN KEY (prodotto) REFERENCES Prodotto(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (negozio) REFERENCES Negozio(id) ON DELETE NO ACTION ON UPDATE CASCADE,
	FOREIGN KEY (fornitore) REFERENCES Fornitore(p_iva) ON DELETE NO ACTION ON UPDATE CASCADE,
	CHECK (quantita > 0)
);

--- FINE ---

--- Viste virtuali e materializzate ---

	--- Clienti con più di 300 punti [!Saldi punti] ---

CREATE VIEW clienti_300 AS
	SELECT cliente FROM Tessera WHERE saldo > 300;	

	--- FINE ---

	--- Totale per ogni fattura ---

CREATE VIEW Totale_fattura AS
	SELECT f.id AS fattura, (sum(pf.quantita * pf.prezzo_cad) * (1 - f.sconto_percentuale::numeric / 100))::prezzo AS totale
	FROM Fattura f
	JOIN Prodotto_fattura pf ON pf.fattura = f.id
	GROUP BY f.id, f.sconto_percentuale;

	--- FINE ---

	--- Tessere rilasciate da negozi chiusi [!Mantenimento storico tessere] ---

CREATE VIEW tessere_storiche AS
	SELECT T.cliente AS cliente, N.id AS negozio, T.data_rilascio AS data_rilascio
	FROM Tessera T
	JOIN Negozio N ON N.id = T.negozio
	WHERE N.chiuso_definitivamente = True;

	--- FINE ---

--- FINE ---

--- Trigger per controllo vincoli ---

	--- Un negozio ha un (e un solo) manager ---

CREATE FUNCTION tg_controlla_manager_negozio()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_controlla_manager_negozio';

	IF NOT EXISTS (SELECT 1 FROM Manager WHERE negozio = NEW.id)
	THEN
		RAISE EXCEPTION 'Non si può inserire un negozio senza un (e un solo) manager';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE CONSTRAINT TRIGGER controllo_manager_negozio AFTER INSERT ON Negozio DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE PROCEDURE tg_controlla_manager_negozio();
	
	--- FINE ---

	--- Un cliente ha una (e una sola) utenza ---

CREATE FUNCTION tg_controlla_utenza_cliente()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_controlla_utenza_cliente';

	IF NOT EXISTS (SELECT 1 FROM Utente WHERE cliente = NEW.codice_fiscale)
	THEN
		RAISE EXCEPTION 'Non si può inserire un cliente senza una utenza';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE CONSTRAINT TRIGGER controllo_utenza_cliente AFTER INSERT ON Cliente DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE PROCEDURE tg_controlla_utenza_cliente();
	
	--- FINE ---


	--- Una fattura deve contenere almeno un prodotto ---

CREATE FUNCTION tg_controlla_prodotto_fattura()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_controlla_prodotto_fattura';

	IF NOT EXISTS (SELECT 1 FROM Prodotto_fattura WHERE fattura = NEW.id)
	THEN
		RAISE EXCEPTION 'Una fattura deve avere almeno un prodotto';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE CONSTRAINT TRIGGER controllo_prodotto_fattura AFTER INSERT ON Fattura DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION tg_controlla_prodotto_fattura();

	--- FINE ---

	--- Lo sconto non può mai essere superiore a 100 euro [!Applicazione sconto sulla spesa] ---

CREATE FUNCTION tg_controlla_sconto_fattura()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_controlla_sconto_fattura';

	IF NEW.sconto_percentuale = 0
	THEN
		RETURN NEW;
	END IF;

	IF (SELECT totale * NEW.sconto_percentuale FROM totale_fattura WHERE fattura = NEW.id) / 100 > 100
	THEN
		RAISE EXCEPTION 'Lo sconto applicato è maggiore di 100';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;
CREATE CONSTRAINT TRIGGER controllo_sconto_fattura AFTER INSERT ON Fattura
	DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION tg_controlla_sconto_fattura();

	--- FINE ---

--- Trigger per mantenimento consistenza

	--- Un ordine presso un fornitore può essere inserito solo se vi è disponibilità ---

CREATE FUNCTION tg_controlla_disponibilita_fornitore()
RETURNS TRIGGER AS $$
DECLARE
	quantita_disponibile bigint;
BEGIN
	RAISE INFO 'tg_controlla_disponibilita_fornitore';

	SELECT quantita INTO quantita_disponibile FROM Magazzino_fornitore WHERE fornitore = NEW.fornitore AND prodotto = NEW.prodotto;
	
	IF quantita_disponibile IS NULL
	THEN
		RAISE EXCEPTION 'Il fornitore non ha il prodotto';
	END IF;

	IF quantita_disponibile < NEW.quantita
	THEN
		RAISE EXCEPTION 'Il fornitore non ha abbastanza quantità';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER controllo_disponibilita_fornitore BEFORE INSERT ON Ordine FOR EACH ROW EXECUTE PROCEDURE tg_controlla_disponibilita_fornitore();

	--- FINE ---


	--- Una prodotto in una fattura può essere inserito solo se il negozio ha disponibilita ---

CREATE FUNCTION tg_controlla_disponibilita_negozio()
RETURNS TRIGGER AS $$
DECLARE
	negozio_fattura bigint;
	quantita_disponibile int;
BEGIN
	RAISE INFO 'tg_controlla_disponibilita_negozio';

	SELECT negozio INTO negozio_fattura FROM fattura WHERE id = NEW.fattura;
	SELECT quantita INTO quantita_disponibile FROM Magazzino_negozio WHERE negozio = negozio_fattura AND prodotto = NEW.prodotto;
	
	IF quantita_disponibile IS NULL
	THEN
		RAISE EXCEPTION 'Il negozio non ha il prodotto';
	END IF;

	IF quantita_disponibile < NEW.quantita
	THEN
		RAISE EXCEPTION 'Il negozio non ha abbastanza quantità';
	END IF;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER controllo_disponibilita_negozio BEFORE INSERT ON Prodotto_fattura FOR EACH ROW EXECUTE PROCEDURE tg_controlla_disponibilita_negozio();


	--- FINE ---

	--- Aggiornamento saldo punti su tessera fedeltà [!Aggiornamento saldo punti su tessera fedeltà] ---

CREATE FUNCTION tg_aggiorna_saldo_punti()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_aggiorna_saldo_punti';
	UPDATE Tessera
	SET saldo = saldo + FLOOR(NEW.prezzo_cad * NEW.quantita)
	WHERE cliente = (SELECT cliente FROM fattura WHERE id = NEW.fattura);
	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER aggiornamento_saldo_punti AFTER INSERT ON Prodotto_fattura FOR EACH ROW EXECUTE PROCEDURE tg_aggiorna_saldo_punti();

	--- FINE ---

	--- Aggiornamento disponibilita prodotti dai fornitori [!Aggiornamento disponibilità prodotti dai fornitori] ---

CREATE FUNCTION tg_aggiorna_magazzino_fornitore()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_aggiorna_magazzino_fornitore';

	UPDATE magazzino_fornitore SET quantita = quantita - NEW.quantita WHERE fornitore = NEW.fornitore AND prodotto = NEW.prodotto;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER aggiornamento_magazzino_fornitore AFTER INSERT ON Ordine FOR EACH ROW EXECUTE FUNCTION tg_aggiorna_magazzino_fornitore();

	--- FINE ---

	--- Aggiornamento disponibilita prodotti dei negozi dopo rifornimento ---

CREATE FUNCTION tg_aggiorna_magazzino_negozio_rifornimento()
RETURNS TRIGGER AS $$
BEGIN
	RAISE INFO 'tg_aggiorna_magazzino_negozio_rifornimento';

	UPDATE Magazzino_negozio SET quantita = quantita + NEW.quantita WHERE negozio = NEW.negozio AND prodotto = NEW.prodotto;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER aggiornamento_magazzino_negozio_rifornimento AFTER INSERT ON Ordine FOR EACH ROW EXECUTE FUNCTION tg_aggiorna_magazzino_negozio_rifornimento();

	--- FINE ---

	--- Aggiornamento disponibilita prodotti dei negozi dopo fattura ---

CREATE FUNCTION tg_aggiorna_magazzino_negozio_fattura()
RETURNS TRIGGER AS $$
DECLARE
	negozio_fattura bigint;
BEGIN
	RAISE INFO 'tg_aggiorna_magazzino_negozio_fattura';

	SELECT negozio INTO negozio_fattura FROM fattura WHERE id = NEW.fattura;
	UPDATE Magazzino_negozio SET quantita = quantita - NEW.quantita WHERE negozio = negozio_fattura AND prodotto = NEW.prodotto;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER aggiornamento_magazzino_negozio_fattura AFTER INSERT ON Prodotto_fattura FOR EACH ROW EXECUTE FUNCTION tg_aggiorna_magazzino_negozio_fattura();

	--- FINE ---

	--- Aggiornamento punti tessera fedeltà dopo applicazione sconto [!Applicazione sconto sulla spesa] ---

CREATE FUNCTION tg_aggiorna_saldo_punti_sconto()
RETURNS TRIGGER AS $$
DECLARE
	punti_usati int;
BEGIN
	RAISE INFO 'tg_aggiorna_saldo_punti_sconto';

	IF NEW.sconto_percentuale = 0
	THEN
		RETURN NEW;
	ELSEIF NEW.sconto_percentuale = 5
	THEN
		punti_usati := 100;
	ELSEIF NEW.sconto_percentuale = 15
	THEN
		punti_usati := 200;
	ELSEIF NEW.sconto_percentuale = 30
	THEN
		punti_usati := 300;
	ELSE
		RAISE EXCEPTION 'Valore di sconto non atteso';
	END IF;

	UPDATE tessera SET saldo = saldo - punti_usati WHERE cliente = NEW.cliente;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER aggiornamento_saldo_punti_sconto AFTER INSERT ON Fattura FOR EACH ROW EXECUTE FUNCTION tg_aggiorna_saldo_punti_sconto();
	--- FINE ---

--- FINE ---

--- Funzioni utili ---

	--- Chiusura di un negozio ---
	
CREATE PROCEDURE fn_chiudi_definitivamente_negozio(bigint) AS $$
BEGIN
	UPDATE Negozio SET chiuso_definitivamente = TRUE WHERE id = $1;
END;
$$ LANGUAGE plpgsql;
	
	--- FINE ---

	--- Lista tesserati di un negozio [!Lista tesserati] ---

CREATE FUNCTION fn_lista_tesserati(bigint)
RETURNS SETOF char(15) AS $$
BEGIN
	RETURN QUERY
		SELECT cliente FROM Tessera WHERE negozio = $1;
	RETURN;
END;
$$ LANGUAGE plpgsql;

	--- FINE ---

	--- Storico ordini dato un fornitore [!Storico ordini a fornitori] ---

CREATE FUNCTION fn_storico_ordini_fornitori(char(11))
RETURNS SETOF bigint AS $$
BEGIN
	RETURN QUERY
		SELECT id FROM Ordine WHERE fornitore = $1;
	RETURN;
END;
$$ LANGUAGE plpgsql;

	--- FINE ---
	
	--- Inserimento negozio e manager ---

CREATE PROCEDURE fn_inserimento_negozio_manager(
	negozio_citta varchar(255),
	negozio_via varchar(255),
	negozio_civico varchar(6),
	negozio_ora_apertura time,
	negozio_ora_chiusura time,
	manager_nome varchar(255),
	manager_cognome varchar(255),
	manager_password varchar(255)
) AS $$
DECLARE
	negozio_id bigint;
BEGIN
	INSERT INTO Negozio(citta, via, civico, ora_apertura, ora_chiusura)
		VALUES (negozio_citta, negozio_via, negozio_civico, negozio_ora_apertura, negozio_ora_chiusura)
		RETURNING id INTO negozio_id;
	INSERT INTO Manager(negozio, nome, cognome, password)
		VALUES (negozio_id, manager_nome, manager_cognome, manager_password);
END;
$$ LANGUAGE plpgsql;

	--- FINE ---

	--- Inserimento cliente ed utenza

CREATE PROCEDURE fn_inserimento_cliente_utente(
	cliente_cf char(16),
	cliente_nome varchar(255),
	cliente_cognome varchar(255),
	utente_email varchar(255),
	utente_password varchar(255)
) AS $$
BEGIN
	INSERT INTO Cliente(codice_fiscale, nome, cognome)
		VALUES (cliente_cf, cliente_nome, cliente_cognome);
	INSERT INTO Utente(cliente, email, password)
		VALUES (cliente_cf, utente_email, utente_password);
END;
$$ LANGUAGE plpgsql;

	--- FINE ---

	--- Inserimento fattura con prodotti ---

CREATE PROCEDURE fn_inserisci_fattura_con_prodotti (
  fattura_cliente char(16),
  fattura_negozio bigint,
  fattura_data date,
  fattura_sconto_percentuale sconto,
  prodotto_id bigint[],
  prodotto_quantita int[],
  prodotto_prezzo_cad prezzo[]
)
LANGUAGE plpgsql
AS $$
DECLARE
  fattura_id bigint;
  numero_ordini int;
  i int;
BEGIN
	numero_ordini := array_length(prodotto_id, 1);
	IF (array_length(prodotto_quantita, 1) <> numero_ordini)
		OR (array_length(prodotto_prezzo_cad, 1) <> numero_ordini)
	THEN
		RAISE EXCEPTION 'Il numero di prodotti forniti non corrisponde col numero dei dati forniti';
	END IF;

	INSERT INTO Fattura(cliente, negozio, data, sconto_percentuale)
	VALUES (fattura_cliente, fattura_negozio, fattura_data, fattura_sconto_percentuale)
	RETURNING id INTO fattura_id;

	i := 1;
	WHILE i <= numero_ordini
	LOOP
		INSERT INTO Prodotto_fattura(fattura, prodotto, quantita, prezzo_cad)
			VALUES(fattura_id, prodotto_id[i], prodotto_quantita[i], prodotto_prezzo_cad[i]);
		i := i + 1;
	END LOOP;
END;	
$$;
	
	--- FINE ---

	--- Ordine prodotti da fornitore [!Ordine prodotti da fornitore] ---

CREATE PROCEDURE fn_negozio_ordina_prodotto(
	negozio_id bigint,
	prodotto_id bigint,
	quantita_richiesta int,
	data_consegna_input date)
AS $$
DECLARE
	fornitore_scelto char(11);
	prezzo_fornitore_scelto prezzo;
BEGIN
	SELECT fornitore, prezzo_cad INTO fornitore_scelto, prezzo_fornitore_scelto
	FROM Magazzino_fornitore
	WHERE prodotto = prodotto_id AND quantita >= quantita_richiesta
	ORDER BY prezzo_cad ASC
	LIMIT 1;

	IF fornitore_scelto IS NULL
	THEN
		RAISE EXCEPTION 'Nessun fornitore ha la quantità di prodotto richiesta';
	END IF;

	INSERT INTO Ordine(negozio, fornitore, prodotto, data_consegna, quantita, prezzo_cad)
		VALUES(negozio_id, fornitore_scelto, prodotto_id, data_consegna_input, quantita_richiesta, prezzo_fornitore_scelto);
END; 
$$ LANGUAGE plpgsql;

	--- FINE ---

	--- Sconto percentuale disponibile per il cliente [!Applicazione sconto sulla spesa] ---

CREATE FUNCTION fn_sconto_percentuale_disponibile(cliente_cf char(16))
RETURNS sconto AS $$
BEGIN
	IF NOT EXISTS (SELECT 1 FROM tessera WHERE cliente = cliente_cf)
	THEN
		RAISE EXCEPTION 'Non esiste nessuna tessera associata al cliente specificato';
	END IF;

	RETURN
		(SELECT CASE
			WHEN saldo < 100 THEN 0
			WHEN saldo < 200 THEN 5
			WHEN saldo < 300 THEN 15
			ELSE 30
		END
		FROM tessera
		WHERE cliente = cliente_cf);
END;
$$ LANGUAGE plpgsql;

	--- FINE ---

--- FINE ---