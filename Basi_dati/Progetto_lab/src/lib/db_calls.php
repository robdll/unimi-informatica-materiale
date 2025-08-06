<?php

function login_manager($negozio_id, $psw) {
    $logged = null;
    $db = open_connection_pg();
    $sql = "SELECT EXISTS(SELECT 1 FROM fioco_cicli.Manager WHERE negozio = $1 AND password = $2)";
    $params = array(
    	$negozio_id,
    	$psw
    );
    $result = pg_prepare($db, "check_manager", $sql);
    $result = pg_execute($db, "check_manager", $params);
    if(pg_fetch_result($result, 0, 0) == 't'){
    	$logged = $negozio_id;
    }
    close_connection_pg($db);
    return $logged;
}

function login_user($utente_email, $psw) {
    $logged = null;
    $db = open_connection_pg();
    $sql = "SELECT cliente FROM utente WHERE email = $1 AND password = $2";
    $params = array(
    	$utente_email,
    	$psw
    );   
    $result = pg_prepare($db, "check_user", $sql);
    $result = pg_execute($db, "check_user", $params);
    close_connection_pg($db);
    if($row = pg_fetch_assoc($result)){
    	$logged = $row['cliente'];
    }
    return $logged;
}

function get_store_products($store) {
    $conn = open_connection_pg();
    $sql = "
        SELECT *
        FROM prodotto p
        JOIN magazzino_negozio m ON m.prodotto = p.id
        WHERE m.negozio = $1
        ORDER BY p.nome
        ";
    $param = array($store);
    $result = pg_prepare($conn, "get_products", $sql);
    $result = pg_execute($conn, "get_products", $param);
    close_connection_pg($conn);
    return $result;
}

function get_fornitore_products($fornitore) {
    $conn = open_connection_pg();
    $sql = "
        SELECT p.id AS id, p.nome AS nome, m.quantita AS quantita, m.prezzo_cad AS prezzo_cad
        FROM prodotto p
        JOIN magazzino_fornitore m ON m.prodotto = p.id
        WHERE m.fornitore = $1
        ORDER BY p.nome
        ";
    $param = array($fornitore);
    $result = pg_prepare($conn, "get_products", $sql);
    $result = pg_execute($conn, "get_products", $param);
    close_connection_pg($conn);
    return $result;
}

?>