<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Solicitud de Señal de Tránsito</h4>
    </div>
</header>
<main>
    <div class="container-fluid">
        <form action="<?= getUrl('reportesUsuario', 'reportesUsuario', 'registrarSolicitudSenal') ?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="row">
                <div class="col-md-12">
                    <p class="text-muted text-end campo-obligatorio">Los campos requeridos están marcados con un asterisco</p>
                </div>
                <!-- Dirección segmentada -->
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

                <!-- Tipo de señal -->
                <div class="col-md-3">
                    <label class="form-label campo-obligatorio">Horientación</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-traffic-light"></i></span>
                        <select id="horientacion" class="form-select" name="sen_id" required data-url="<?=getUrl('reportesUsuario','reportesUsuario','listarSenales',false,"ajax")?>">
                            <option value="">Seleccione...</option>
                            <?php
                                foreach ($senales as $s) {
                                    echo "<option value='".$s["sen_hor_id"]."'>".$s["sen_hor_descripcion"]."</option>";
                                }
                            ?>
                        </select>
                        <div class="invalid-feedback">Seleccione una horientación de señal.</div>
                    </div>
                </div>

                <!-- señales -->
                <div class="col-md-4">
                    <label class="form-label campo-obligatorio">Señal</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-ban"></i></span>
                        <select class="form-select" name="sen_id" id="senales" required>
                            <option value="">Señales...</option>
                        </select>
                        <div class="invalid-feedback">Seleccione una señal de tránsito.</div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="col-md-12">
                    <label class="form-label campo-obligatorio">Descripción del problema</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-comment"></i></span>
                        <textarea class="form-control" name="sol_descripcion" rows="4" placeholder="Explique la situación con la señal..." required></textarea>
                        <div class="invalid-feedback">Ingrese una descripción válida.</div>
                    </div>
                </div>

                <!-- Imagen -->
                <div class="col-md-12">
                    <label class="form-label">Imagen (opcional)</label>
                    <div class="input-group input-group-sm mb-2">
                        <input type="file" class="form-control" name="sol_sen_imagen" accept="image/*">
                    </div>
                </div>

                <!-- Cordenadas capturadas -->
                <div class="col-md-8">
                    <label class="form-label campo-obligatorio">Longitud y Latitud - Seleccione en el mapa lugar del incidente [+]</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-location-crosshairs"></i></span>
                        <input type="text" name="latitud" class="form-control" id="latitud" readonly>
                        <input type="text" name="longitud" class="form-control" id="longitud" readonly>
                        <div class="invalid-feedback">Seleccione en el mapa el punto del incidente.</div>
                    </div>
                </div>

                <!-- GIS -->
                <div class="col-md-12">
                    <label for="visorMapa" class="form-label">Ubicación para el reductor</label>
                    <?php $tabla = 'solicitud_senales'; ?>
                    <iframe src="../view/visor/senales/index.php?tabla=<?= $tabla ?>"
                                    id="mapa"
                                    width="100%"
                                    height="500"
                                    style="border:1px solid #ccc; border-radius: 4px">
                    </iframe>
                </div>

                <!-- Botón -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm px-5 float-end">
                        Solicitar Señal
                    </button>
                </div>
                <input type="hidden" name="id" value="<?=$_SESSION["usuario"]["id"]?>">
            </div>
        </form>
    </div>
</main>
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
    })();
</script>