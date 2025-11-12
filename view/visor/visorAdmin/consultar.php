<?php
//header("Content-Type: text/plain; charset=UTF-8");

if (isset($_GET["x"]) && isset($_GET["y"])) {
    $x = $_GET["x"];
    $y = $_GET["y"];

    // Conexión a la base de datos
    $conexion = pg_connect("host=localhost port=5432 dbname=carritov3 user=postgres password=12345");
    if (!$conexion) {
        echo "Error al conectar con la base de datos.";
        exit;
    }
    // Consulta espacial: buscar punto más cercano dentro de un buffer de 10 metros
    $sql = "
        SELECT reg_acc_id, reg_acc_descripcion, ST_AsText(geom) as coordenadas
        FROM registro_accidentes
        WHERE ST_DWithin(
            geom,
            ST_SetSRID(ST_MakePoint($x, $y), 4326),
            0.0002  -- Aproximadamente 20 metros
        )
        ORDER BY ST_Distance(geom, ST_SetSRID(ST_MakePoint($x, $y), 4326))
        LIMIT 1;
    ";

    $resultado = pg_query($conexion, $sql);

    if (pg_num_rows($resultado) > 0) {
        $fila = pg_fetch_assoc($resultado);
        echo "📍 Lugar encontrado:\n";
        echo "ID: " . $fila["reg_acc_id"] . "\n";
        echo "Nombre: " . $fila["reg_acc_descripcion"] . "\n";
        echo "Coordenadas: " . $fila["coordenadas"];
    } else {
        echo "❌ No se encontró ningún punto cercano.";
    }

    pg_close($conexion);
} else {
    echo "Coordenadas no especificadas.";
}
