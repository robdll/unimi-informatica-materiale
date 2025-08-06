<?php
if (!isset($_COOKIE["user_login"])) {
    header("Location: /user_login.php");
}

include_once "lib/connection.php";
include_once "lib/db_calls.php";
$TITLE_PAGE = "Cliente Dashboard";

if (isset($_GET["azione"]) && $_GET["azione"] == "logout") {
    setcookie("user_login", "", time() - 3600, "/");
    header("Location: /");
}

$messaggio = "Scegliere un'operazione";

$sql = "SELECT fn_sconto_percentuale_disponibile($1)";
$param = [$_COOKIE["user_login"]];
$conn = open_connection_pg();
$result = pg_prepare($conn, "get_sconto", $sql);
$result = pg_execute($conn, "get_sconto", $param);
close_connection_pg($conn);
$row = pg_fetch_row($result);
$sconto_disponibile = $row[0];

if (isset($_POST["seleziona_negozio"])) {
    $negozio = $_POST["seleziona_negozio"]["id"];
    setcookie("negozio_corrente", $negozio);
    header("Location: " . $_SERVER["PHP_SELF"]);
}

if (isset($_POST["acquisto"])) {
    $prodotti_id = [];
    $prodotti_prezzo = [];
    $prodotti_quantita = [];
    $sconto_applicato = 0;
    $i = 0;

    if (isset($_POST["sconto_applicato"]) && $_POST["sconto_applicato"] == "on") {
        $sconto_applicato = $sconto_disponibile;
    }

    foreach ($_POST["acquisto"] as $prodotto_id => $dati) {
        $quantita = $dati["quantita"];
        $prezzo = $dati["prezzo_cad"];
        if ($quantita != 0) {
            $prodotti_id[$i] = $prodotto_id;
            $prodotti_prezzo[$i] = $prezzo;
            $prodotti_quantita[$i] = $quantita;
            $i = $i + 1;
        }
    }

    if ($i != 0) {
        $sql = "CALL fn_inserisci_fattura_con_prodotti($1, $2, $3, $4, $5, $6, $7)";
        $param = [
            $_COOKIE["user_login"],
            $_COOKIE["negozio_corrente"],
            date("Y-m-d"),
            $sconto_applicato,
            "{" . implode(", ", $prodotti_id) . "}",
            "{" . implode(", ", $prodotti_quantita) . "}",
            "{" . implode(", ", $prodotti_prezzo) . "}",
        ];
        $conn = open_connection_pg();
        $result = pg_prepare($conn, "insert_fattura", $sql);
        $result = pg_execute($conn, "insert_fattura", $param);
        close_connection_pg($conn);
        if (! $result) {
            $messaggio = "Errore nell'acquisto dei prodotti";
        } else {
            $messaggio = "Prodotti acquistati con successo";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <?php include "sez/head.php" ?>
</head>

<body>
    <header><?php include "sez/header.php" ?></header>
    <div class="container mt-3 mb-3">
        <div class="row">
            <h1 class="text-center">
                Benvenuto/a
                <?php
                $sql = "SELECT nome, cognome FROM cliente WHERE codice_fiscale = $1";
                $param = array($_COOKIE["user_login"]);
                $conn = open_connection_pg();
                $result = pg_prepare($conn, "get_user_info", $sql);
                $result = pg_execute($conn, "get_user_info", $param);
                close_connection_pg($conn);
                $row = pg_fetch_assoc($result);
                echo " " . $row["nome"] . " " . $row["cognome"];
                ?>
            </h1>
        </div>

        <div class="row text-center mb-4">
            <div class="col">
                <a href="?azione=logout" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <div class="row">
            <p class="text-center">
                Saldo tessera:
                <?php
                $sql = "SELECT saldo FROM tessera WHERE cliente = $1";
                $param = array($_COOKIE["user_login"]);
                $conn = open_connection_pg();
                $result = pg_prepare($conn, "get_user_info", $sql);
                $result = pg_execute($conn, "get_user_info", $param);
                close_connection_pg($conn);
                $row = pg_fetch_assoc($result);
                echo $row["saldo"];
                ?>
            </p>
        </div>

        <div class="row">
            <p class="text-center text-warning"><?= $messaggio ?></p>
        </div>

        <div class="row justify-content-center">
            <div class="col-6 border mb-5 p-3">
                <h3 class="text-center mb-3">Seleziona negozio</h3>
                <p class="text-center text-info">
                    Negozio corrente:
                    <?php if (!isset($_COOKIE["negozio_corrente"])): ?>
                        nessuno
                    <?php else: ?>
                        <?php
                        $sql = "SELECT citta, via, civico FROM negozio WHERE id = $1";
                        $param = array($_COOKIE["negozio_corrente"]);
                        $conn = open_connection_pg();
                        $result = pg_prepare($conn, "get_negozio", $sql);
                        $result = pg_execute($conn, "get_negozio", $param);
                        close_connection_pg($conn);
                        $row = pg_fetch_assoc($result);
                        echo $row["citta"] . ", " . $row["via"] . " " . $row["civico"];
                        ?>
                    <?php endif ?>
                </p>
                <form method="POST" action=<?= $_SERVER["PHP_SELF"] ?>>
                    <div class="mb-3">
                        <label class="form-label">Negozio</label>
                        <select class="form-select" name="seleziona_negozio[id]">
                            <?php
                            $sql = "SELECT id, citta, via, civico FROM negozio WHERE chiuso_definitivamente = false ORDER BY citta, via, civico";
                            $conn = open_connection_pg();
                            $result = pg_query($conn, $sql);
                            close_connection_pg($conn);
                            while ($row = pg_fetch_assoc($result)):
                            ?>
                                <option value=<?= $row["id"] ?>><?= $row["citta"] . ", " . $row["via"] . " " . $row["civico"] ?></option>
                            <?php endwhile ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Seleziona</button>
                </form>
            </div>
        </div>

        <?php if (isset($_COOKIE["negozio_corrente"])): ?>
            <form class="border mb-5 p-3" method="POST" action=<?= $_SERVER["PHP_SELF"] ?>>
                <h3 class="text-center mb-3">Acquista prodotti</h3>
                <div class="row" style="max-height:300px; overflow-y:auto;">
                    <div class="row fw-bold text-center mb-2">
                        <div class="col">Prodotto</div>
                        <div class="col">Descrizione</div>
                        <div class="col">Quantità disponibile</div>
                        <div class="col">Prezzo</div>
                        <div class="col">Acquisto</div>
                    </div>
                    <?php
                    $prods = get_store_products($_COOKIE["negozio_corrente"]);
                    while ($row = pg_fetch_assoc($prods)): ?>
                        <div class="row text-center mb-1">
                            <div class="col"><?= $row["nome"] ?></div>
                            <div class="col"><?= $row["descrizione"] ?></div>
                            <div class="col"><?= $row["quantita"] ?></div>
                            <div class="col"><?= $row["prezzo_cad"] ?></div>
                            <input class="col form-control" type="number" value=0 min=0 max=<?= $row["quantita"] ?> name=<?= "acquisto[" . $row["id"] . "][quantita]" ?>>
                            <input type="hidden" name=<?= "acquisto[" . $row["id"] . "][prezzo_cad]" ?> value=<?= $row["prezzo_cad"] ?>>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="row p-3">
                    <label class="form-check-label col-2">
                        Sconto(<?= $sconto_disponibile ?>%)
                    </label>
                    <input type="checkbox" class="form-check-inline col-2" name="sconto_applicato">
                    <button type="submit" class="col btn btn-primary">Acquista</button>
                </div>
            </form>
        <?php endif ?>
    </div>
    <footer><?php include "sez/footer.php" ?></footer>
</body>

</html>