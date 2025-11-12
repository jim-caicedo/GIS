<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Reporte de Accidente</h4>
    </div>
</header>
<main>
    <div class="container-fluid">
        <form action="<?=getUrl('reportesUsuario', 'reportesUsuario','registrarReporteAccidente')?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-12">
                    <p class="text-muted text-end campo-obligatorio">Los campos requeridos están marcados con un asterisco</p>
                </div>

                <!-- Ubicación segmentada-->
                <div class="col-md-12">
                    <label class="form-label campo-obligatorio">Dirección de residencia</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                        <select class="form-control" name="d1" required>
                            <option value="">Vía</option>
                            <option value="Calle">Calle</option>
                            <option value="Carrera">Carrera</option>
                            <option value="Avenida">Avenida</option>
                            <option value="Transversal">Transversal</option>
                            <option value="Diagonal">Diagonal</option>
                            <option value="Circular">Circular</option>
                        </select>
                        <input class="form-control soloEnterosPositivos" type="number" min="1" max="300" placeholder="00" name="d2" required>
                        <select class="form-control" name="d3">
                            <option value="">Letra (opcional)</option>
                            <?php foreach(range('a','z') as $az) echo "<option value='$az'>$az</option>"; ?>
                        </select>
                        <select name="d4" class="form-control">
                            <option value="">Tramo (Opcional)</option>
                            <?php
                            $tramo=array("Bis"=>"Bis","Este"=>"Este","Oeste"=>"Oeste","Norte"=>"Norte","Sur"=>"Sur");
                            foreach ($tramo as $clave=>$valor) {
                                echo "<option value='$clave'>$valor</option>";
                            }
                            ?>
                        </select>
                        <label style="padding-top: 0.3em;">&nbsp;#&nbsp;</label>
                        <input class="form-control soloEnterosPositivos" type="number" min="1" max="300" placeholder="00" name="d5" required>
                        <select class="form-control" name="d6">
                            <option value="">Letra (opcional)</option>
                            <?php foreach(range('a','z') as $az) echo "<option value='$az'>$az</option>"; ?>
                        </select>
                        <label style="padding-top: 0.3em;">&nbsp;-&nbsp;</label>
                        <input class="form-control soloEnterosPositivos" type="number" min="1" max="300" placeholder="00" name="d7" required>
                        <div class="invalid-feedback">Complete todos los campos obligatorios de la dirección.</div>
                    </div>
                </div>

                <!-- Fecha -->
                <!-- <div class="col-md-6">
                    <label class="form-label campo-obligatorio">Fecha y hora</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                        <input type="datetime-local" class="form-control" name="reg_acc_fecha" required>
                        <div class="invalid-feedback">Ingrese la fecha y hora del accidente.</div>
                    </div>
                </div> -->
                <!-- Fecha y hora -->
                <input type="hidden" name="reg_acc_fecha" id="reg_acc_fecha">

                <!-- Lesionados -->
                <div class="col-md-6">
                    <label class="form-label">¿Hubo lesionados?</label>
                    <div class="input-group input-group-sm has-validation mb-2">
                        <span class="input-group-text"><i class="fa-solid fa-user-injured"></i></span>
                        <select name="reg_acc_lesionados" id="reg_acc_lesionados" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="true">Sí</option>
                            <option value="false">No</option>
                        </select>
                        <span id="contadorLesionados" class="badge bg-primary ms-2" style="display: none;">0</span>
                        <div class="invalid-feedback">Indique si hubo lesionados.</div>
                    </div>
                </div>

                <!-- Tipo de choque -->
                <div class="mb-3 has-validation">
                        <label for="detalleChoque" class="form-label campo-obligatorio">Tipo de choque</label>
                        <select name="detalles_choque" id="detalleChoque"
                                class="selectpicker"
                                data-live-search="true"
                                data-style="btn-light"
                                data-width="100%"
                                title="Seleccione...">
                            <option value="" selected disabled hidden>Seleccione...</option>
                            <?php
                            foreach ($agrupado as $nombreTipo => $detalles) {
                                echo '<optgroup label="' . htmlspecialchars($nombreTipo) . '">';
                                foreach ($detalles as $detalle) {
                                    echo '<option value="' . $detalle['det_tip_cho_id'] . '">' . htmlspecialchars($detalle['det_tip_cho_descripcion']) . '</option>';
                                }
                                echo '</optgroup>';
                            }
                            ?>
                        </select>
                        <div class="invalid-feedback">Seleccione un tipo de choque válido.</div>
                    </div>

                <!-- Imagen -->
                <div class="col-md-8">
                    <label class="form-label">Imagen (opcional)</label>
                    <div class="input-group input-group-sm mb-2">
                        <input type="file" class="form-control" name="reg_acc_imagen" accept="image/*">
                    </div>
                </div>

                <!-- Descripción -->
                <div class="col-md-12">
                    <label class="form-label campo-obligatorio">Descripción del accidente</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-pen"></i></span>
                        <textarea class="form-control alfanumerico" name="reg_acc_descripcion" placeholder="Describa lo ocurrido..." required></textarea>
                        <div class="invalid-feedback">Ingrese una descripción válida.</div>
                    </div>
                </div>

                <!-- Cordenadas capturadas -->
                <div class="col-md-8">
                    <label class="form-label campo-obligatorio">Longitud y Latitud - Seleccione en el mapa lugar del incidente [+]</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-location-crosshairs"></i></span>
                        <input type="text" name="latitud" class="form-control" id="latitud" required readonly>
                        <input type="text" name="longitud" class="form-control" id="longitud" required readonly>
                        <div class="invalid-feedback">Seleccione en el mapa el punto del incidente.</div>
                    </div>
                </div>

                <!-- GIS -->
                <div class="col-md-12">
                    <label for="visorMapa" class="form-label">Ubicación del accidente</label>
                    <?php $tabla = 'registro_accidentes'; ?>
                    <iframe src="../view/visor/accidentes/index.php?tabla=<?= $tabla ?>"
                            id="mapa"
                            width="100%"
                            height="500"
                            style="border:1px solid #ccc; border-radius: 4px">
                    </iframe>
                </div>

                <!-- Botón -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm px-5 float-end btn-pulse">
                        Reportar Accidente
                    </button>
                </div>
            </div>
            <input type="hidden" name="id" value="<?=$_SESSION["usuario"]["id"]?>">
        </form>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="modalLesionados" tabindex="-1" aria-labelledby="modalLesionadosLabel" aria-hidden="true"    >
    <div class="modal-dialog modal-lg"> <!-- Más pequeño que XL -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar lesionados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div id="contenedorLesionados">

                    <!-- Bloque inicial compacto -->
                    <div class="row align-items-end border rounded p-2 mb-2 grupo-lesionado position-relative bg-light">
                        <div class="col-md-4">
                            <label class="form-label mb-1">Nombres *</label>
                            <input type="text" name="temp_les_nombres[]" class="form-control form-control-sm alfanumerico" maxlength="25" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1 alfanumerico">Apellidos *</label>
                            <input type="text" name="temp_les_apellidos[]" class="form-control form-control-sm alfanumerico" maxlength="25" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1">Tipo *</label>
                            <select name="temp__les_tipo_lesion[]" class="form-select form-select-sm" required>
                                <option value="">Tipo</option>
                                <option value="peatón">Peatón</option>
                                <option value="conductor">Conductor</option>
                                <option value="pasajero">Pasajero</option>
                                <option value="ocupante">Ocupante</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex justify-content-end">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-lesionado mt-3" title="Eliminar lesionado">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="text-end">
                    <button type="button" id="btnAgregarLesionado" class="btn btn-outline-primary btn-sm mt-2">
                        + Agregar otro lesionado
                    </button>
                </div>
                <div class="text-end mt-3">
                    <button type="button" id="btnGuardarLesionados" class="btn btn-primary btn-sm">
                        Guardar lesionados
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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

        // Validación personalizada para selectpicker (tipo de choque)
        document.querySelector('form').addEventListener('submit', function (e) {
            const select = document.getElementById('detalleChoque');
            const valorSeleccionado = $(select).val();

            if (!valorSeleccionado || valorSeleccionado === "") {
                e.preventDefault();
                select.closest('.bootstrap-select').classList.add('is-invalid');
            } else {
                select.closest('.bootstrap-select').classList.remove('is-invalid');
            }
        });

        // Agregar lesionado (AJUSTADO PARA NUEVOS NOMBRES)
        document.getElementById('btnAgregarLesionado').addEventListener('click', function () {
            const contenedor = document.getElementById('contenedorLesionados');
            const primerGrupo = contenedor.querySelector('.grupo-lesionado');
            const nuevoGrupo = primerGrupo.cloneNode(true);

            // Ajusta esta parte clave (usando nuevos nombres "temp_*")
            nuevoGrupo.querySelectorAll('input[name="temp_les_nombres[]"], input[name="temp_les_apellidos[]"], select[name="temp__les_tipo_lesion[]"]').forEach(el => el.value = '');
            contenedor.appendChild(nuevoGrupo);
        });

        // Eliminar lesionado (se mantiene igual)
        document.getElementById('contenedorLesionados').addEventListener('click', function (e) {
            if (e.target.closest('.btn-eliminar-lesionado')) {
                const grupo = e.target.closest('.grupo-lesionado');
                const todos = document.querySelectorAll('.grupo-lesionado');
                if (todos.length > 1) {
                    grupo.remove();
                } else {
                    alert("Debe haber al menos un lesionado.");
                }
            }
        });

        // Mostrar modal si selecciona "Sí"
        const selectorLesionados = document.getElementById('reg_acc_lesionados');
        const modalEl = document.getElementById('modalLesionados');
        selectorLesionados.addEventListener('change', function () {
            if (this.value === 'true') {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        });

        // Cierre modal manual (botón ❌)
        document.querySelector('#modalLesionados .btn-close').addEventListener('click', function () {
            forzarCierreModal(modalEl);
        });

        // Función de cierre de modal segura
        // function forzarCierreModal(modalEl) {
        //     const modal = bootstrap.Modal.getInstance(modalEl);
        //     if (modal) modal.hide();
        //
        //     setTimeout(() => {
        //         document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        //         document.body.classList.remove('modal-open');
        //         document.body.style.overflow = 'auto';
        //         document.body.style.paddingRight = '';
        //     }, 300);
        // }
        function forzarCierreModal(modalEl) {
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            // Esperamos a que Bootstrap intente cerrar el modal
            setTimeout(() => {
                // Eliminamos manualmente el backdrop si aún está presente
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

                // Restauramos scroll y padding del body
                document.body.classList.remove('modal-open');
                document.body.style.overflow = 'auto';
                document.body.style.paddingRight = '0px'; // Forzamos padding normal

                // Aseguramos que el scrollbar vuelva si hay overflow
                if (document.body.scrollHeight > window.innerHeight) {
                    document.body.style.overflowY = 'scroll';
                }
            }, 300); // Coincide con animación del modal
        }



        // Guardar lesionados desde modal (AJUSTADO PARA NUEVOS NOMBRES)
        document.getElementById('btnGuardarLesionados').addEventListener('click', function () {
            const contenedor = document.getElementById('contenedorLesionados');
            const grupos = contenedor.querySelectorAll('.grupo-lesionado');

            const selector = document.getElementById('reg_acc_lesionados');
            const badge = document.getElementById('contadorLesionados');
            const form = document.querySelector('form');

            let lesionadosValidos = 0;

            // Limpiar inputs ocultos anteriores si existen
            document.querySelectorAll('input[name="les_nombres[]"], input[name="les_apellidos[]"], input[name="les_tipo_lesion[]"]').forEach(el => el.remove());

            grupos.forEach(grupo => {
                const nombre = grupo.querySelector('input[name="temp_les_nombres[]"]').value.trim();
                const apellido = grupo.querySelector('input[name="temp_les_apellidos[]"]').value.trim();
                const tipo = grupo.querySelector('select[name="temp__les_tipo_lesion[]"]').value;

                if (nombre && apellido && tipo) {
                    lesionadosValidos++;

                    const inputNombre = document.createElement('input');
                    inputNombre.type = 'hidden';
                    inputNombre.name = 'les_nombres[]';
                    inputNombre.value = nombre;

                    const inputApellido = document.createElement('input');
                    inputApellido.type = 'hidden';
                    inputApellido.name = 'les_apellidos[]';
                    inputApellido.value = apellido;

                    const inputTipo = document.createElement('input');
                    inputTipo.type = 'hidden';
                    inputTipo.name = 'les_tipo_lesion[]';
                    inputTipo.value = tipo;

                    form.appendChild(inputNombre);
                    form.appendChild(inputApellido);
                    form.appendChild(inputTipo);
                }
            });

            if (lesionadosValidos > 0) {
                selector.value = "true";
                badge.innerText = lesionadosValidos;
                badge.style.display = "inline-block";
            } else {
                selector.value = "false";
                badge.innerText = "0";
                badge.style.display = "none";
                alert("No se ingresó ningún lesionado válido. Se establecerá en 'No'.");
            }

            forzarCierreModal(modalEl);
        });

    })();

</script>

<!-- <script>
    window.onload = function() {
        var fechaActual = new Date().toISOString().slice(0, 19).replace("T", " ");
        document.getElementById("reg_acc_fecha").value = fechaActual;
    };
</script> -->

<script>
    window.onload = function() {
        const now = new Date();
        const pad = num => num.toString().padStart(2, '0');

        const fechaLocal = now.getFullYear() + '-' +
                          pad(now.getMonth() + 1) + '-' +
                          pad(now.getDate()) + ' ' +
                          pad(now.getHours()) + ':' +
                          pad(now.getMinutes()) + ':' +
                          pad(now.getSeconds());

        document.getElementById("reg_acc_fecha").value = fechaLocal;
    };
</script>
