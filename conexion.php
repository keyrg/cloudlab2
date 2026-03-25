<?php

    function conexion(){

    $host = "host=dpg-dpg-d723d7juibrs738l8vj0-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_ysys";
    $user = "user=test_ysys_user";
    $password = "password=YDRxmSeU6LW6ZDaRCeUScWwvXvwRVnXZ";

    $db = pg_connect("$host $port $dbname $user $password sslmode=require");

    return $db;
}
?>