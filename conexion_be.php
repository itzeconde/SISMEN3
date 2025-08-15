<?php

$conexion = mysqli_connect("localhost", "root", "", "sismen.2");

if (!$conexion) {
    die("No se ha podido conectar a la base de datos: " . mysqli_connect_error());
}


?>
