<!--<div class="container mt-4">-->
<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Reporte por fechas</h4>
        <p class="text-muted">Consulta las solicitudes registradas entre dos fechas.</p>
    </div>
</header>
<main>
    <form method="post" action="<?=getUrl('reportes','reportes','buscar')?>" class="needs-validation" novalidate>
        <div class="row g-4">

            <!-- Tipo de solicitud -->
            <div class="col-md-3">
                <label class="form-label">Solicitudes</label>
                <select name="solicitud" id="solicitudSelect" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <?php
                    $genero = array("Daños"=>"dano", "Reductores"=>"reductores", "Señales"=>"senales", "Accidentes"=>"registro_accidentes");
                    foreach ($genero as $label=>$valor) {
                        echo "<option value='$valor'>$label</option>";
                    }
                    ?>
                </select>
                <div class="invalid-feedback">Seleccione el tipo de solicitud.</div>
            </div>

            <!-- Desde -->
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="desde" class="form-control" id="fechaInicio" value="<?= $desde ?>" required>
            </div>

            <!-- Hasta -->
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="hasta" class="form-control" id="fechaFin" value="<?= $hasta ?>" required>
            </div>

            <!-- Estado -->
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" id="estadoSelect" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($estados as $e): ?>
                        <option value="<?= $e['est_id'] ?>"><?= $e['est_nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Seleccione el estado de la solicitud.</div>
            </div>

            <!-- Botón -->
            <div class="col-md-2 d-grid align-items-end">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
            <div class="invalid-feedback">Coomplete</div>
        </div>
    </form>
    <div id="contenedorResultados">
        <!-- Aquí se mostrará la tabla -->
    </div>
</main>
<!--</div>-->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const solicitud = document.getElementById('solicitudSelect');
        const estado = document.getElementById('estadoSelect');

        // validamos accidentes que no llevan estado
        function verificarSolicitud() {
            if (solicitud.value === 'registro_accidentes') {
                estado.disabled = true;
                estado.removeAttribute('required');
                estado.value = "";
                estado.classList.remove('is-invalid');
            } else {
                estado.disabled = false;
                estado.setAttribute('required', 'required');
            }
        }
        solicitud.addEventListener('change', verificarSolicitud);
        // Verificar si al cargar ya está seleccionado "Accidentes"
        verificarSolicitud();
    });
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
