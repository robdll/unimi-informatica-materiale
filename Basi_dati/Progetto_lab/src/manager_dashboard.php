<?php
if (!isset($_COOKIE["manager_login"])) {
    header("Location: /manager_login.php");
}

include_once "lib/connection.php";
include_once "lib/db_calls.php";
$TITLE_PAGE = "Manager Dashboard";
$messaggio = "Scegliere un'operazione";

if (isset($_POST["inserimento_cliente"])) {
    $dati = $_POST["inserimento_cliente"];
    $sql = "CALL fn_inserimento_cliente_utente($1, $2, $3, $4, $5)";
    $param = array(
        $dati["cf"],
        $dati["nome"],
        $dati["cognome"],
        $dati["email"],
        $dati["password"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "ins_cliente", $sql);
    $result = pg_execute($conn, "ins_cliente", $param);
    if (!$result) {
        $messaggio = "Errore nell'inserimento del cliente";
    } else {
        $messaggio = "Cliente inserito con successo";
        if ($dati["tessera"] == "on") {
            $sql = "INSERT INTO Tessera(cliente, negozio, data_rilascio) VALUES($1, $2, $3)";
            $param = array(
                $dati["cf"],
                $_COOKIE["manager_login"],
                date("Y-m-d")
            );
            pg_prepare($conn, "ins_tessera", $sql);
            $result = pg_execute($conn, "ins_tessera", $param);
        }
    }
    close_connection_pg($conn);
}

if (isset($_POST["rilascio_tessera"])) {
    $cf = $_POST["rilascio_tessera"]["cf"];
    $sql = "INSERT INTO Tessera(cliente, negozio, data_rilascio) VALUES($1, $2, $3)";
    $param = array(
        $cf,
        $_COOKIE["manager_login"],
        date("Y-m-d")
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "ril_tessera", $sql);
    $result = pg_execute($conn, "ril_tessera", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Tessera inserita con successo" : "Errore nel rilascio della tessera";
}

if (isset($_POST["ordina_prodotto"])) {
    $dati = $_POST["ordina_prodotto"];
    $sql = "CALL fn_negozio_ordina_prodotto($1, $2, $3, $4)";
    $param = array(
        $_COOKIE["manager_login"],
        $dati["prodotto"],
        $dati["quantita"],
        $dati["data"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "ord_prodotto", $sql);
    $result = pg_execute($conn, "ord_prodotto", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Prodotto ordinato con successo" : "Non è stato possibile ordinare il prodotto";
}

if (isset($_POST["cambia_prezzo"])) {
    $dati = $_POST["cambia_prezzo"];
    $sql = "UPDATE Magazzino_negozio SET prezzo_cad = $1 WHERE negozio = $2 AND prodotto = $3";
    $param = array(
        $dati["prezzo_cad"],
        $_COOKIE["manager_login"],
        $dati["prodotto"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "chg_prezzo", $sql);
    $result = pg_execute($conn, "chg_prezzo", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Prezzo del prodotto cambiato con successo" : "Non è stato possibile cambiare il prezzo del prodotto";
}

if (isset($_POST["inserisci_prodotto"])) {
    $dati = $_POST["inserisci_prodotto"];
    $sql = "INSERT INTO Magazzino_negozio(negozio, prodotto, quantita, prezzo_cad) VALUES ($1, $2, 0, $3)";
    $param = array(
        $_COOKIE["manager_login"],
        $dati["id"],
        $dati["prezzo_cad"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "ins_prodotto", $sql);
    $result = pg_execute($conn, "ins_prodotto", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Prodotto inserito con successo" : "Non è stato possibile inserire il prodotto";
}

if (isset($_POST["seleziona_fornitore"])) {
    $fornitore = $_POST["seleziona_fornitore"]["p_iva"];
    setcookie("fornitore_login", $fornitore);
    header("Location: " . $_SERVER["PHP_SELF"] . "?azione=gestione_fornitori");
}

if (isset($_POST["rifornisci_magazzino_fornitore"])) {
    $dati = $_POST["rifornisci_magazzino_fornitore"];
    $sql = "UPDATE Magazzino_fornitore SET quantita = quantita + $1 WHERE fornitore = $2 AND prodotto = $3";
    $param = array($dati["quantita"], $_COOKIE["fornitore_login"], $dati["prodotto"]);
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "rif_magazzino", $sql);
    $result = pg_execute($conn, "rif_magazzino", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Magazzino rifornito con successo" : "Errore nel rifornire il magazzino";
}

if (isset($_POST["cambia_prezzo_magazzino"])) {
    $d = $_POST["cambia_prezzo_magazzino"];
    $sql = "UPDATE Magazzino_fornitore SET prezzo_cad = $1 WHERE fornitore = $2 AND prodotto = $3";
    $param = array(
        $d["prezzo_cad"],
        $_COOKIE["fornitore_login"],
        $d["prodotto"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "chg_prezzo_fornitore", $sql);
    $result = pg_execute($conn, "chg_prezzo_fornitore", $param);
    close_connection_pg($conn);
    $messaggio = $result ? "Prezzo del prodotto del fornitore cambiato con successo" : "Non è stato possibile cambiare il prezzo del prodotto del fornitore";
}

if (isset($_POST["nuovo_prodotto_fornitore"])) {
    $d = $_POST["nuovo_prodotto_fornitore"];
    $sql = "INSERT INTO Magazzino_fornitore(fornitore, prodotto, quantita, prezzo_cad) VALUES ($1, $2, 0, $3)";
    $param = array(
        $_COOKIE["fornitore_login"],
        $d["id"],
        $d["prezzo_cad"]
    );
    $conn = open_connection_pg();
    $result = pg_prepare($conn, "nuovo_prodotto_fornitore", $sql);
    $result = pg_execute($conn, "nuovo_prodotto_fornitore", $param);
    $messaggio = $result
        ? "Prodotto nel magazzino del fornitore inserito con successo"
        : "Non è stato possibile inserire il prodotto nel magazzino del fornitore";
    close_connection_pg($conn);
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <?php include 'sez/head.php'; ?>
</head>

<body>
    <header>
        <?php include 'sez/header.php'; ?>
    </header>

    <div class="container">
        <div class="row mb-2">
            <h1 class="text-center">
                Benvenuto/a
                <?php
                $sql = "SELECT nome, cognome FROM fioco_cicli.manager WHERE negozio = $1";
                $param = array($_COOKIE["manager_login"]);
                $conn = open_connection_pg();
                pg_prepare($conn, "get_mgr", $sql);
                $result = pg_execute($conn, "get_mgr", $param);
                if ($row = pg_fetch_assoc($result)) {
                    echo " " . $row["nome"] . " " . $row["cognome"];
                } else {
                    die("Login con manager non esistente");
                }
                close_connection_pg($conn);
                ?>
            </h1>
        </div>

        <div class="row">
            <p class="text-center text-secondary">
                Negozio:
                <?php
                $sql = "SELECT citta, via, civico FROM negozio WHERE id = $1";
                $param = array($_COOKIE["manager_login"]);
                $conn = open_connection_pg();
                pg_prepare($conn, "get_store_info", $sql);
                $result = pg_execute($conn, "get_store_info", $param);
                $row = pg_fetch_assoc($result);
                echo " " . $row["citta"] . ", " . $row["via"] . " " . $row["civico"];
                close_connection_pg($conn);
                ?>
            </p>
        </div>

        <div class="row mb-2">
            <p class="text-center text-warning"><?= $messaggio ?></p>
        </div>

        <div class="row text-center mb-4">
            <div class="col">
                <a href="?azione=gestione_clienti" class="btn btn-primary">Clienti</a>
            </div>
            <div class="col">
                <a href="?azione=gestione_prodotti" class="btn btn-primary">Prodotti</a>
            </div>
            <div class="col">
                <a href="?azione=gestione_fornitori" class="btn btn-primary">Fornitori</a>
            </div>
            <div class="col">
                <a href="?azione=logout" class="btn btn-danger">Chiudi negozio</a>
            </div>
            <div class="col">
                <a href="?azione=logout" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <?php if (isset($_GET["azione"])): ?>
            <?php $azione = $_GET["azione"] ?>
            <?php if ($azione == "gestione_clienti"): ?>
                <div class="row">
                    <h2 class="text-center text-secondary mb-4">Gestione clienti</h2>
                </div>
                <div class="row gap-2 mb-5">
                    <div class="col border p-3">
                        <h3 class="text-center mb-3">Inserisci cliente</h3>
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <div class="mb-3">
                                <label class="form-label">Codice fiscale</label>
                                <input type="text" maxlength="16" class="form-control" name="inserimento_cliente[cf]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nome</label>
                                <input type="text" class="form-control" name="inserimento_cliente[nome]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cognome</label>
                                <input type="text" class="form-control" name="inserimento_cliente[cognome]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="inserimento_cliente[email]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="inserimento_cliente[password]">
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="tessera" name="inserimento_cliente[tessera]">
                                <label class="form-check-label" for="tessera">Tessera</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Inserisci</button>
                        </form>
                    </div>
                    <div class="col border p-3">
                        <h3 class="text-center mb-3">Rilascia tessera</h3>
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <div class="mb-3">
                                <label class="form-label">Cliente</label>
                                <select class="form-select" name="rilascio_tessera[cf]">
                                    <option selected>Seleziona cliente</option>
                                    <?php
                                    $sql = "
                                SELECT codice_fiscale, nome, cognome
                                FROM cliente
                                EXCEPT
                                SELECT cliente, nome, cognome
                                FROM tessera
                                JOIN cliente ON tessera.cliente = cliente.codice_fiscale
                                ORDER BY nome, cognome, codice_fiscale
                            ";
                                    $param = array();
                                    $conn = open_connection_pg();
                                    $result = pg_query($conn, $sql);
                                    while ($r = pg_fetch_assoc($result)): ?>
                                        <option value="<?= $r["codice_fiscale"] ?>">
                                            <?= $r["nome"] . " " . $r["cognome"] . ", " . $r["codice_fiscale"] ?>
                                        </option>
                                    <?php endwhile;
                                    close_connection_pg($conn);
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Rilascia</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($azione == "gestione_prodotti"): ?>
                <div class="row">
                    <h2 class="text-center text-secondary mb-4">Gestione prodotti</h2>
                </div>
                <div class="row border mb-5 p-3" style="max-height:300px; overflow-y:auto;">
                    <h3 class="text-center mb-3">Magazzino negozio</h3>
                    <div class="row fw-bold text-center mb-2">
                        <div class="col">Prodotto</div>
                        <div class="col">Quantità</div>
                        <div class="col">Prezzo</div>
                    </div>
                    <?php
                    $prods = get_store_products($_COOKIE["manager_login"]);
                    while ($row = pg_fetch_assoc($prods)): ?>
                        <div class="row text-center mb-1">
                            <div class="col"><?= $row["nome"] ?></div>
                            <div class="col"><?= $row["quantita"] ?></div>
                            <div class="col"><?= $row["prezzo_cad"] ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="row mb-5 gap-2">
                    <div class="border col mb-4 p-3">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <h3 class="text-center mb-3">Ordina prodotto</h3>
                            <div class="mb-3">
                                <label class="form-label">Prodotto</label>
                                <select class="form-select" name="ordina_prodotto[prodotto]">
                                    <?php
                                    $ps = get_store_products($_COOKIE["manager_login"]);
                                    while ($r = pg_fetch_assoc($ps)): ?>
                                        <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantità</label>
                                <input type="number" class="form-control" name="ordina_prodotto[quantita]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Data consegna</label>
                                <input type="date" class="form-control" name="ordina_prodotto[data]">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Ordina</button>
                        </form>
                    </div>
                    <div class="border col mb-4 p-3">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <h3 class="text-center mb-3">Cambia prezzo</h3>
                            <div class="mb-3">
                                <label class="form-label">Prodotto</label>
                                <select class="form-select" name="cambia_prezzo[prodotto]">
                                    <?php
                                    $ps = get_store_products($_COOKIE["manager_login"]);
                                    while ($r = pg_fetch_assoc($ps)): ?>
                                        <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nuovo prezzo</label>
                                <input type="number" class="form-control" name="cambia_prezzo[prezzo_cad]">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Cambia</button>
                        </form>
                    </div>
                    <div class="border col mb-4 p-3">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <h3 class="text-center mb-3">Nuovo prodotto</h3>
                            <div class="mb-3">
                                <label class="form-label">Prodotto</label>
                                <select class="form-control" name="inserisci_prodotto[id]">
                                    <?php
                                    $sql = "
                                SELECT id, nome
                                FROM prodotto p
                                EXCEPT
                                SELECT p.id, p.nome
                                FROM prodotto p
                                JOIN magazzino_negozio m ON m.prodotto = p.id
                                WHERE m.negozio = $1
                                ORDER BY nome
                            ";
                                    $param = array($_COOKIE["manager_login"]);
                                    $conn = open_connection_pg();
                                    pg_prepare($conn, "not_prods", $sql);
                                    $result = pg_execute($conn, "not_prods", $param);
                                    while ($r = pg_fetch_assoc($result)): ?>
                                        <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                    <?php endwhile;
                                    close_connection_pg($conn);
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Prezzo unitario</label>
                                <input type="number" class="form-control" name="inserisci_prodotto[prezzo_cad]">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Inserisci</button>
                        </form>
                    </div>
                </div>

                <div class="row border mb-5 p-3" style="max-height:300px; overflow-y:auto;">
                    <h3 class="text-center mb-3">Storico ordini</h3>
                    <div class="row fw-bold text-center mb-2">
                        <div class="col">Prodotto</div>
                        <div class="col">Quantità</div>
                        <div class="col">Prezzo</div>
                        <div class="col">Data consegna</div>
                    </div>
                    <?php
                    $sql = "
                SELECT p.nome, o.quantita, o.prezzo_cad, o.data_consegna
                FROM ordine o
                JOIN prodotto p ON p.id = o.prodotto
                WHERE o.negozio = $1
                ORDER BY o.data_consegna DESC
            ";
                    $param = array($_COOKIE["manager_login"]);
                    $conn = open_connection_pg();
                    pg_prepare($conn, "ord_sto", $sql);
                    $result = pg_execute($conn, "ord_sto", $param);
                    while ($r = pg_fetch_assoc($result)): ?>
                        <div class="row text-center mb-1">
                            <div class="col"><?= $r["nome"] ?></div>
                            <div class="col"><?= $r["quantita"] ?></div>
                            <div class="col"><?= $r["prezzo_cad"] ?></div>
                            <div class="col"><?= $r["data_consegna"] ?></div>
                        </div>
                    <?php endwhile;
                    close_connection_pg($conn);
                    ?>
                </div>
            <?php endif; ?>

            <?php if ($azione == "gestione_fornitori"): ?>
                <div class="row">
                    <h2 class="text-center text-secondary mb-4">Gestione fornitori</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-6 border mb-5 p-3" style="max-height:300px; overflow-y:auto;">
                        <h3 class="text-center mb-3">Seleziona fornitore</h3>
                        <p class="text-center text-info">
                            Fornitore corrente:
                            <?php if (!isset($_COOKIE["fornitore_login"])): ?>
                                nessuno
                            <?php else: ?>
                                <?php
                                $sql = "SELECT nome, citta, via, civico FROM fornitore WHERE p_iva = $1";
                                $param = array($_COOKIE["fornitore_login"]);
                                $conn = open_connection_pg();
                                $result = pg_prepare($conn, "get_fornitore", $sql);
                                $result = pg_execute($conn, "get_fornitore", $param);
                                close_connection_pg($conn);
                                $row = pg_fetch_assoc($result);
                                echo $row["citta"] . ", " . $row["via"] . " " . $row["civico"] . ", " . $_COOKIE["fornitore_login"];
                                ?>
                            <?php endif ?>
                        </p>
                        <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                            <div class="mb-3">
                                <label class="form-label">Fornitore</label>
                                <select class="form-select" name="seleziona_fornitore[p_iva]">
                                    <?php
                                    $sql = "SELECT citta, via, civico, p_iva FROM fornitore";
                                    $conn = open_connection_pg();
                                    $result = pg_query($conn, $sql);
                                    close_connection_pg($conn);
                                    while ($row = pg_fetch_assoc($result)):
                                    ?>
                                        <option value=<?= $row["p_iva"] ?>><?= $row["citta"] . ", " . $row["via"] . " " . $row["civico"] . ", " . $row["p_iva"] ?></option>
                                    <?php endwhile ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Seleziona</button>
                        </form>
                    </div>
                </div>
                <?php if (isset($_COOKIE["fornitore_login"])): ?>
                    <div class="row border mb-5 p-3" style="max-height:300px; overflow-y:auto;">
                        <h3 class="text-center mb-3">Magazzino fornitore</h3>
                        <div class="row fw-bold text-center mb-2">
                            <div class="col">Prodotto</div>
                            <div class="col">Quantità</div>
                            <div class="col">Prezzo</div>
                        </div>
                        <?php
                        $prods = get_fornitore_products($_COOKIE["fornitore_login"]);
                        while ($row = pg_fetch_assoc($prods)): ?>
                            <div class="row text-center mb-1">
                                <div class="col"><?= $row["nome"] ?></div>
                                <div class="col"><?= $row["quantita"] ?></div>
                                <div class="col"><?= $row["prezzo_cad"] ?></div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="row mb-5 gap-2">
                        <div class="border col mb-4 p-3">
                            <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                                <h3 class="text-center mb-3">Rifornisci magazzino</h3>
                                <div class="mb-3">
                                    <label class="form-label">Prodotto</label>
                                    <select class="form-select" name="rifornisci_magazzino_fornitore[prodotto]">
                                        <?php
                                        $ps = get_fornitore_products($_COOKIE["fornitore_login"]);
                                        while ($r = pg_fetch_assoc($ps)): ?>
                                            <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Quantità</label>
                                    <input type="number" class="form-control" name="rifornisci_magazzino_fornitore[quantita]">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Ordina</button>
                            </form>
                        </div>
                        <div class="border col mb-4 p-3">
                            <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                                <h3 class="text-center mb-3">Cambia prezzo</h3>
                                <div class="mb-3">
                                    <label class="form-label">Prodotto</label>
                                    <select class="form-select" name="cambia_prezzo_magazzino[prodotto]">
                                        <?php
                                        $ps = get_fornitore_products($_COOKIE["fornitore_login"]);
                                        while ($r = pg_fetch_assoc($ps)): ?>
                                            <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nuovo prezzo</label>
                                    <input type="number" class="form-control" name="cambia_prezzo_magazzino[prezzo_cad]">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Cambia</button>
                            </form>
                        </div>
                        <div class="border col mb-4 p-3">
                            <form method="POST" action="<?= $_SERVER['PHP_SELF']."?azione=".$_GET["azione"] ?>">
                                <h3 class="text-center mb-3">Nuovo prodotto</h3>
                                <div class="mb-3">
                                    <label class="form-label">Prodotto</label>
                                    <select class="form-select" name="nuovo_prodotto_fornitore[id]">
                                        <?php
                                        $sql = "
                                SELECT id, nome
                                FROM prodotto p
                                EXCEPT
                                SELECT p.id, p.nome
                                FROM prodotto p
                                JOIN magazzino_fornitore m ON m.prodotto = p.id
                                WHERE m.fornitore = $1
                                ORDER BY nome
                            ";
                                        $param = array($_COOKIE["fornitore_login"]);
                                        $conn = open_connection_pg();
                                        pg_prepare($conn, "not_prods", $sql);
                                        $result = pg_execute($conn, "not_prods", $param);
                                        while ($r = pg_fetch_assoc($result)): ?>
                                            <option value="<?= $r["id"] ?>"><?= $r["nome"] ?></option>
                                        <?php endwhile;
                                        close_connection_pg($conn);
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Prezzo unitario</label>
                                    <input type="number" class="form-control" name="nuovo_prodotto_fornitore[prezzo_cad]">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Inserisci</button>
                            </form>
                        </div>
                    </div>
                <?php endif ?>
            <?php endif ?>

            <?php if ($azione == "logout"): ?>
                <?php
                setcookie("manager_login", "", time() - 3600, "/");
                header("Location: /");
                ?>
            <?php endif; ?>

            <?php if ($azione == "chiudi_negozio"): ?>
                <?php
                $sql = "UPDATE negozio SET chiuso_definitivamente = true WHERE id = $1";
                $param = array($_COOKIE["manager_login"]);
                $conn = open_connection_pg();
                $result = pg_prepare($conn, "close_store", $sql);
                $result = pg_execute($conn, "close_store", $param);
                close_connection_pg($conn);
                header("Location: /");
                ?>
            <?php endif; ?>
        <?php endif ?>
    </div>

    <footer>
        <?php include 'sez/footer.php'; ?>
    </footer>
</body>

</html>