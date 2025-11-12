<?php
require "conexion/conectar.php";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $longitud = $_GET["x"];
    $latitud = $_GET["y"];

    $sql = "INSERT INTO registro_accidentes (geom) 
        VALUES (ST_SetSRID(ST_GeomFromText('POINT($longitud $latitud)'), 4326))";
    $execute = pg_query($conexion, $sql);
    if ($execute) {
        echo "Punto insertado correctamente";
    } else {
        echo "Error al insertar: " . pg_last_error($conexion);
    }
}
pg_close($conexion);