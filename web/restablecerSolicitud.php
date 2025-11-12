<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="icon" href="../resources/img/SENA.ico">
    <link rel="stylesheet" href="../resources/fontawesome/css/all.min.css">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-4 fade-in">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="card-title text-center">Recuperar contraseña</h3>
            <form action="ajax.php?modulo=auth&controlador=auth&funcion=solicitarRecuperacion" method="POST">
                <div class="mb-3">
                    <label for="correo">Correo registrado</label>
                    <input type="email" name="correo" id="correo" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Restablecer contraseña</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>