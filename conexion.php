<?php

$host = "localhost";
$usuario = "root";
$clave = "";
$db = "casino_db";

$conx = new mysqli($host, $usuario, $clave, $db);

if ($conx-> connect_error) {
    die("Error de conexion " . $conx->connect_error);
}


?>