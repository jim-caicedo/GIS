<?php
$correo = isset($_GET['correo']) ? $_GET['correo'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
    <link rel="icon" href="../resources/img/SENA.ico">
    <link rel="stylesheet" href="../resources/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../resources/css/estilo.css">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-4 fade-in">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="card-title text-center">Restablecer contraseña</h3>
            <form class="needs-validation" novalidate action="ajax.php?modulo=auth&controlador=auth&funcion=restablecerConToken" method="POST">
                <input type="hidden" name="correo" value="<?= htmlspecialchars($correo) ?>">

                <div class="mb-3">
                    <label for="token" class="form-label">Token</label>
                    <input type="text" name="token" id="token" class="form-control" required>
                    <div class="invalid-feedback">
                        Por favor ingresa el token de verificación.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="new-password" class="form-label">Nueva contraseña</label>
                    <input type="password" name="nueva" id="new-password" class="form-control validarClave" required>
                    <div class="invalid-feedback">
                        La contraseña debe tener al menos 6 caracteres, una letra, un número y un carácter especial como: !@#$%^&*()_+=.,
                    </div>
                </div>

                <div class="mb-3">
                    <label for="confirm-password" class="form-label">Confirmar contraseña</label>
                    <input type="password" name="confirmar" id="confirm-password" class="form-control" required>
                    <div class="invalid-feedback">
                        Las contraseñas no coinciden. Recuerda, debe tener al menos 6 caracteres, una letra, un número y un carácter especial como: !@#$%^&*()_+=.,
                    </div>
                </div>


                <button type="submit" class="btn btn-success w-100">Restablecer</button>
            </form>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/global.js"></script>
<script>
    // Bootstrap validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
</body>
</html>
