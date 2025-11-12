<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Registro de usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <form action='<?=getUrl("usuario","usuario","registrarUsuario")?>' method="post" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-muted text-end campo-obligatorio">Los campos requeridos están marcados con un asterisco</p>
                            </div>
                            <!-- Primer Nombre -->
                            <div class="col-md-6">
                                <label class="form-label">Nombres</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control mayuscula soloLetras" placeholder="Primer nombre *" name="pri_nombre" maxlength="20" required>
                                    <div class="invalid-feedback">Ingrese su primer nombre.</div>
                                </div>
                            </div>

                            <!-- Segundo Nombre (opcional papu) -->
                            <div class="col-md-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="input-group input-group-sm mb-2">
                                    <input type="text" class="form-control mayuscula soloLetras" placeholder="Segundo nombre" maxlength="20" name="seg_nombre">
                                </div>
                            </div>

                            <!-- Primer Apellido -->
                            <div class="col-md-6">
                                <label class="form-label">Apellidos</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control mayuscula soloLetras" placeholder="Primer apellido *" name="pri_apellido" maxlength="20" required>
                                    <div class="invalid-feedback">Ingrese su primer apellido.</div>
                                </div>
                            </div>

                            <!-- Segundo Apellido (opcional como siempre) -->
                            <div class="col-md-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="input-group input-group-sm mb-2">
                                    <input type="text" class="form-control mayuscula soloLetras" placeholder="Segundo apellido" name="seg_apellido" maxlength="20">
                                </div>
                            </div>

                            <!-- Tipo de Documento -->
                            <div class="col-md-7">
                                <label class="form-label campo-obligatorio">Tipo de documento</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-passport"></i></span>
                                    <select name="tipo_documento" class="form-control" required>
                                        <option value="">Seleccione documento...</option>
                                        <?php foreach ($tipoDocumentos as $t): ?>
                                            <option value="<?=$t['doc_id']?>"><?=$t['doc_descripcion']?></option>
                                        <?php endforeach;?>
                                    </select>
                                    <div class="invalid-feedback">Seleccione el tipo de documento.</div>
                                </div>
                            </div>

                            <!-- NUIP -->
                            <div class="col-md-5">
                                <label class="form-label campo-obligatorio">NUIP</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-address-card"></i></span>
                                    <input type="text" class="form-control nuip" name="id" placeholder="# de documento" maxlength="12" required>
                                    <div class="invalid-feedback">Debe ingresar entre 6 y 12 dígitos numéricos.</div>
                                </div>
                            </div>

                            <!-- Contraseña -->
                            <div class="col-md-7">
                                <label class="form-label campo-obligatorio">Contraseña</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                    <input type="password" class="form-control validarClave" placeholder="Clave de ingreso" name="clave" maxlength="10" required>
                                    <div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres, una letra, un número y un carácter especial como: !@#$%^&*()_+=.,</div>
                                </div>
                            </div>

                            <!-- Correo -->
                            <div class="col-md-12">
                                <label class="form-label campo-obligatorio">Correo</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control validarCorreo" placeholder="Por ejemplo@gis.com" name="correo" maxlength="40" required>
                                    <div class="invalid-feedback">Ingrese un correo válido.</div>
                                </div>
                            </div>

                            <!-- Dirección -->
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

                            <!-- Teléfono -->
                            <div class="col-md-6">
                                <label class="form-label campo-obligatorio">Teléfono</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                    <input type="tel" class="form-control soloEnterosPositivos" placeholder="301 23456789" name="telefono" maxlength="14" required>
                                    <div class="invalid-feedback">Ingrese un número de teléfono válido.</div>
                                </div>
                            </div>

                            <!-- Género -->
                            <div class="col-md-6">
                                <label class="form-label campo-obligatorio">Género</label>
                                <div class="input-group input-group-sm mb-2 has-validation">
                                    <span class="input-group-text"><i class="fa-solid fa-venus-mars"></i></span>
                                    <select class="form-control" name="genero" required>
                                        <option value="">Seleccione...</option>
                                        <option value="F">Femenino</option>
                                        <option value="M">Masculino</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione un género.</div>
                                </div>
                            </div>

                            <!-- Botón para registrar -->
                            <div class="modal-footer">

                                    <input type="submit" value="Registrar" class="w-100 btn btn-primary btn-lg mb-2">

                            </div>
                        </div>
                    </form>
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
    })();
</script>