<?php
$host="localhost";
$port="5432";
$dbname="carritov3";
$user="postgres";
$password="12345";

$conexion = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conexion) {
    die("Error de connexión: " . pg_last_error());
} else {
//         echo "<script>alertt('Conexión exitosa')</script>";
}