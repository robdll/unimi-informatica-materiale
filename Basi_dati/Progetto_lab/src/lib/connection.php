<?php

include_once 'config.php';

function open_connection_pg() {
    $connection_string = "host=".myhost." port=".myport." dbname=".mydb." user=".myuser." password=".mypsw;
    $connection = pg_connect($connection_string);
    pg_query($connection, "SET search_path TO fioco_cicli");
    return $connection;
}

function close_connection_pg($db) {
    return pg_close ($db);
}

?>