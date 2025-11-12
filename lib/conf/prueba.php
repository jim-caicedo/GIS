<?php
$conn = pg_connect("host=localhost dbname=carritov3 user=postgres password=root port=3307");
if (!$conn) {
    echo "Error de conexión.\n";
} else {
    echo "¡Conexión exitosa!\n";
}
?>