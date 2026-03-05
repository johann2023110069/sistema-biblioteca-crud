<?php

$conexion = mysqli_connect("localhost", "root", "", "biblioteca");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>