<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="icon" href="../resources/img/SENA.ico">
    <link rel="stylesheet" href="../resources/fontawesome/css/all.min.css">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .fade-in {
            opacity: 0;
            animation: fadeOnly 1s ease-out forwards;
        }

        @keyframes fadeOnly {
            to { opacity: 5; }
        }

    </style>

</head>
<body class="bg-light">
<div class="container mt-5 col-md-4 fade-in">
    <img src="../resources/img/sig.svg" alt="Logo" width="100vw" class="mb-3 mx-auto d-block">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="card-title text-center">Iniciar sesión</h3>
            <form action="ajax.php?modulo=auth&controlador=auth&funcion=validarAcceso" method="POST">

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <div class="form-floating">
                        <input type="number" name="usuario" class="form-control soloEnterosPositivos" id="floatingInputGroup1" placeholder="Username" required>
                        <label for="floatingInputGroup1">NUIP</label>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <div class="form-floating">
                        <input type="password" name="clave" class="form-control" id="floatingInputGroup2" placeholder="Contraseña" required>
                        <label for="floatingInputGroup2">Contraseña</label>
                    </div>
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary">Ingresar</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center bg-light">
            <div class="grid">
                <small class="text-muted">¿Eres nuevo? <a href="registrar.php">Crear cuenta</a></small>
            </div>
            <small class="text-muted"><a href="restablecerSolicitud.php">Olvide la contraseña</a></small>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.js"></script>
<script src="js/global.js"></script>
</body>
</html>
