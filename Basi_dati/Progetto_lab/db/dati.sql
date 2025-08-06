CALL fn_inserimento_negozio_manager('Roma','Via del Corso','101','08:00:00','20:00:00','Giovanni','Rossi','pwd1');
CALL fn_inserimento_negozio_manager('Milano','Via Dante','5','09:00:00','21:00:00','Sara','Verdi','pwd2');
CALL fn_inserimento_negozio_manager('Napoli','Via Toledo','200','08:30:00','20:30:00','Marco','Esposito','pwd3');

INSERT INTO Prodotto (nome, descrizione) VALUES
('Bicicletta da città','Bicicletta comoda per uso urbano'),
('Mountain Bike','Bicicletta robusta per percorsi sterrati'),
('Road Bike','Bicicletta leggera per alte velocità su strada'),
('BMX','Bicicletta acrobatica'),
('Bicicletta Pieghevole','Bicicletta compatta e pieghevole'),
('Bicicletta Elettrica','Bicicletta a pedalata assistita'),
('Casco','Casco di sicurezza per ciclisti'),
('Lucchetto','Lucchetto ad alta sicurezza'),
('Kit Luci','Kit luci anteriori e posteriori'),
('Pompa','Pompa portatile per pneumatici');

INSERT INTO Fornitore (p_iva,nome,citta,via,civico) VALUES
('12345678901','BikeSupply SPA','Bergamo','Via Industriale','12'),
('98765432109','PowerParts SRL','Torino','Corso Nova','45'),
('55566677788','EcoRide SRL','Verona','Via Verona','7');

INSERT INTO Magazzino_fornitore (fornitore,prodotto,quantita,prezzo_cad) VALUES
('12345678901',1,500,200.00),('12345678901',2,500,350.00),('12345678901',3,400,400.00),
('12345678901',4,300,250.00),('12345678901',5,300,300.00),('12345678901',6,200,800.00),
('98765432109',7,1000,25.00),('98765432109',8,1000,40.00),('98765432109',9,1000,35.00),
('98765432109',10,800,30.00),
('55566677788',1,400,210.00),('55566677788',2,400,340.00),('55566677788',3,300,390.00),
('55566677788',6,150,780.00),('55566677788',7,800,23.00),('55566677788',8,800,38.00),
('55566677788',9,800,33.00),('55566677788',10,600,28.00);

INSERT INTO Magazzino_negozio (negozio,prodotto,prezzo_cad) VALUES
(1,1,260.00),(1,7,35.00),(1,8,55.00),(1,9,50.00),(1,10,40.00),
(2,2,450.00),(2,7,34.00),(2,8,50.00),(2,9,45.00),(2,10,38.00),
(3,3,500.00),(3,4,270.00),(3,5,320.00),(3,6,900.00),
(3,7,34.00),(3,8,48.00),(3,9,42.00),(3,10,35.00);

CALL fn_inserimento_cliente_utente('RSSMRA85M01F205X', 'Mario', 'Rossi', 'mario.rossi@email.it', 'pwdmario');
CALL fn_inserimento_cliente_utente('VRDPLA90R10H501A', 'Paola', 'Verdi', 'paola.verdi@email.it', 'pwdpaola');
CALL fn_inserimento_cliente_utente('BNCGLC92T12G674L', 'Giacomo', 'Bianchi', 'giacomo.bianchi@email.it', 'pwdgiacomo');
CALL fn_inserimento_cliente_utente('RSSLNZ88B41C351K', 'Lorenzo', 'Russo', 'lorenzo.russo@email.it', 'pwdlorenzo');
CALL fn_inserimento_cliente_utente('FRTFPS95D22E999S', 'Francesca', 'Ferrari', 'francesca.ferrari@email.it', 'pwdfrancesca');
CALL fn_inserimento_cliente_utente('GRSGNN80A01H501Y', 'Gianna', 'Grassi', 'gianna.grassi@email.it', 'pwdgianna');

INSERT INTO Tessera (cliente,negozio,saldo,data_rilascio) VALUES
('RSSMRA85M01F205X',1,120,'2024-06-01'),
('VRDPLA90R10H501A',1,50,'2024-06-15'),
('BNCGLC92T12G674L',1,250,'2024-07-10'),
('RSSLNZ88B41C351K',2,310,'2024-08-05'),
('FRTFPS95D22E999S',2,80,'2024-08-20'),
('GRSGNN80A01H501Y',3,0,'2024-09-01');

CALL fn_negozio_ordina_prodotto(1,1,30,'2025-06-18');
CALL fn_negozio_ordina_prodotto(1,7,150,'2025-06-18');
CALL fn_negozio_ordina_prodotto(1,8,150,'2025-06-18');
CALL fn_negozio_ordina_prodotto(1,9,150,'2025-06-18');
CALL fn_negozio_ordina_prodotto(1,10,100,'2025-06-18');
CALL fn_negozio_ordina_prodotto(2,2,20,'2025-06-18');
CALL fn_negozio_ordina_prodotto(2,7,120,'2025-06-18');
CALL fn_negozio_ordina_prodotto(2,8,120,'2025-06-18');
CALL fn_negozio_ordina_prodotto(2,9,120,'2025-06-18');
CALL fn_negozio_ordina_prodotto(2,10,100,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,3,15,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,4,20,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,5,10,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,6,10,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,7,100,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,8,100,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,9,100,'2025-06-18');
CALL fn_negozio_ordina_prodotto(3,10,80,'2025-06-18');

CALL fn_inserisci_fattura_con_prodotti(
  'RSSMRA85M01F205X',1,'2025-06-18',5::sconto,
  ARRAY[1,7],ARRAY[1,2],ARRAY[260.00::prezzo,35.00::prezzo]);

CALL fn_inserisci_fattura_con_prodotti(
  'BNCGLC92T12G674L',1,'2025-06-18',15::sconto,
  ARRAY[1,8,9],ARRAY[1,1,1],ARRAY[260.00::prezzo,55.00::prezzo,50.00::prezzo]);

CALL fn_inserisci_fattura_con_prodotti(
  'RSSLNZ88B41C351K',2,'2025-06-18',0::sconto,
  ARRAY[2,7,8,9,10],ARRAY[1,2,1,1,1],
  ARRAY[450.00::prezzo,34.00::prezzo,50.00::prezzo,45.00::prezzo,38.00::prezzo]);

CALL fn_inserisci_fattura_con_prodotti(
  'GRSGNN80A01H501Y',3,'2025-06-18',0::sconto,
  ARRAY[3,9],ARRAY[1,2],ARRAY[500.00::prezzo,42.00::prezzo]);

CALL fn_inserisci_fattura_con_prodotti(
  'VRDPLA90R10H501A',1,'2025-06-18',0::sconto,
  ARRAY[7,8],ARRAY[1,1],ARRAY[35.00::prezzo,55.00::prezzo]);

CALL fn_inserisci_fattura_con_prodotti(
  'FRTFPS95D22E999S',2,'2025-06-18',0::sconto,
  ARRAY[10],ARRAY[2],ARRAY[38.00::prezzo]);
