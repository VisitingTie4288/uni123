<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "universidades_bd";

$conexion = new mysqli($servidor, $usuario, $contrasena, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
