<h2 class="mb-4 text-center">Ajustes de perfil</h2>

<!-- Card 1: Actualizar datos personales -->
<div class="card mb-3">
    <div class="card-header">
        <span><i class="fa-solid fa-user-pen"></i></span>
        <a class="btn btn-link" data-bs-toggle="collapse" href="#collapseDatos" role="button" aria-expanded="false" aria-controls="collapseDatos">
           Actualizar información personal
        </a>
    </div>
    <div class="collapse" id="collapseDatos">
        <div class="card-body">
            <form action="<?=getUrl('usuario','usuario','postEditarUsuario')?>" method="post" class="needs-validation" novalidate>
                <?php  foreach ($usuario as $u):?>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-muted text-end campo-obligatorio">Los campos requeridos están marcados con un asterisco</p>
                        </div>

                        <!-- Primer Nombre -->
                        <div class="col-md-6">
                            <label class="form-label">Nombres</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control mayuscula soloLetras" maxlength="20" placeholder="Primer nombre *" name="pri_nombre" value="<?=$u['usu_pri_nombre']?>" required>
                                <div class="invalid-feedback">Ingrese su primer nombre.</div>
                            </div>
                        </div>

                        <!-- Segundo Nombre (opcional papu) -->
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control mayuscula soloLetras" maxlength="20" placeholder="Segundo nombre" name="seg_nombre" value="<?=$u['usu_seg_nombre']?>">
                            </div>
                        </div>

                        <!-- Primer Apellido -->
                        <div class="col-md-6">
                            <label class="form-label">Apellidos</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control mayuscula soloLetras" maxlength="20" placeholder="Primer apellido *" name="pri_apellido" value="<?=$u['usu_pri_apellido']?>" required>
                                <div class="invalid-feedback">Ingrese su primer apellido.</div>
                            </div>
                        </div>

                        <!-- Segundo Apellido (opcional como siempre) -->
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control mayuscula soloLetras" maxlength="20" placeholder="Segundo apellido" name="seg_apellido" value="<?=$u['usu_seg_apellido']?>">
                            </div>
                        </div>

                        <!-- Tipo de Documento -->
                        <div class="col-md-7">
                            <label class="form-label campo-obligatorio">Tipo de documento</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-passport"></i></span>
                                <select name="tipo_documento" class="form-control" required>
                                    <?php foreach ($tipDoc as $td):?>
                                        <option value="<?=$td['doc_id']?>" <?=$td['doc_id']==$u['doc_id']?'selected':''?>> <?=$td['doc_descripcion']?> </option>
                                    <?php endforeach;?>
                                </select>
                                <div class="invalid-feedback">Seleccione el tipo de documento.</div>
                            </div>
                        </div>

                        <!-- NUIP -->
                        <div class="col-md-5">
                            <label class="form-label">NUIP</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-address-card"></i></span>
                                <input type="number" class="form-control soloEnterosPositivos" value="<?=$u['usu_id']?>" disabled>
                                <div class="invalid-feedback">Ingrese un número válido.</div>
                            </div>
                        </div>

                        <!-- Correo -->
                        <div class="col-md-12">
                            <label class="form-label campo-obligatorio">Correo</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" class="form-control validarCorreo" placeholder="Por ejemplo@gis.com" name="correo" value="<?=$u['usu_correo']?>" required>
                                <div class="invalid-feedback">Ingrese un correo válido.</div>
                            </div>
                        </div>

                        <!-- Dirección -->
                        <div class="col-md-12">
                            <label class="form-label campo-obligatorio">Dirección de residencia</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>

                                <!-- d1: Tipo de vía -->
                                <select class="form-control" name="d1" required>
                                    <option value="">Vía</option>
                                    <?php
                                    $vias = array("Calle", "Carrera", "Avenida", "Transversal", "Diagonal", "Circular");
                                    foreach ($vias as $via) {
                                        $selected = ($componentesDireccion['d1'] == $via) ? 'selected' : '';
                                        echo "<option value='$via' $selected>$via</option>";
                                    }
                                    ?>
                                </select>

                                <!-- d2: Número -->
                                <input class="form-control soloEnterosPositivos" type="text" maxlength="4" placeholder="00" name="d2" value="<?= $componentesDireccion['d2'] ?>" required>

                                <!-- d3: Letra (opcional) -->
                                <select class="form-control" name="d3">
                                    <?php
                                    foreach (range("a", "z") as $az) {
                                        $selected = ($componentesDireccion['d3'] == $az) ? 'selected' : '';
                                        echo "<option value=".$az." $selected>$az</option>";
                                    }
                                    ?>
                                    <option value="">Letra(opcional)</option>
                                </select>

                                <!-- d4: Tramo (opcional) -->
                                <select name="d4" class="form-control">
                                    <option value="">Tramo(opcional)</option>
                                <?php
                                    $tramo=array("Bis"=>"Bis","Este"=>"Este","Oeste"=>"Oeste","Norte"=>"Norte","Sur"=>"Sur");
                                    foreach ($tramo as $clave=>$valor) {
                                        $selected=($componentesDireccion['d4'] == $clave) ? 'selected' : '';
                                        echo "<option value='$clave'>$valor</option>";
                                    }
                                ?>
                                </select>

                                <label style="padding-top: 0.3em;">&nbsp;#&nbsp;</label>

                                <!-- d5: Número -->
                                <input class="form-control soloEnterosPositivos" type="text" maxlength="4" placeholder="00" name="d5" value="<?= $componentesDireccion['d5'] ?>" required>

                                <!-- d6: Letra (opcional) -->
                                <select class="form-control" name="d6">
                                    <option value="">Letra (opcional)</option>
                                    <?php
                                    foreach (range("a", "z") as $az) {
                                        $selected = ($componentesDireccion['d6'] == $az) ? 'selected' : '';
                                        echo "<option value='$az' $selected>$az</option>";
                                    }
                                    ?>
                                </select>

                                <label style="padding-top: 0.3em;">&nbsp;-&nbsp;</label>

                                <!-- d7: Número -->
                                <input class="form-control soloEnterosPositivos" type="text" maxlength="4" placeholder="00" name="d7" value="<?= $componentesDireccion['d7'] ?>" required>

                                <div class="invalid-feedback">Complete todos los campos obligatorios de la dirección.</div>
                            </div>

                        </div>
                        <!-- Dirección -->

                        <!-- Teléfono -->
                        <div class="col-md-6">
                            <label class="form-label campo-obligatorio">Teléfono</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                <input type="tel" class="form-control soloEnterosPositivos" placeholder="301 23456789" name="telefono" maxlength="12" value="<?=$u['usu_telefono']?>" required>
                                <div class="invalid-feedback">Ingrese un número de teléfono válido.</div>
                            </div>
                        </div>

                        <!-- Género -->
                        <div class="col-md-6">
                            <label class="form-label campo-obligatorio">Género</label>
                            <div class="input-group input-group-sm mb-2 has-validation">
                                <span class="input-group-text"><i class="fa-solid fa-venus-mars"></i></span>
                                <select class="form-control" name="genero" required>
                                    <?php
                                    $genero = array("Femenino"=>"F", "Masculino"=>"M");
                                    foreach ($genero as $label=>$valor) {
                                        $selected = ($u['usu_genero'] == $valor) ? 'selected' : '';
                                        echo "<option value='$valor' $selected>$label</option>";
                                    }
                                    ?>
                                </select>
                                <div class="invalid-feedback">Seleccione un género.</div>
                            </div>
                        </div>

                        <!-- Botón para registrar -->
                        <div class="col-12">
                            <input type="hidden" name="id" value="<?=$u['usu_id']?>">
                            <div class="d-flex justify-content-end">
                                <input type="submit" value="Guardar cambios" class="btn btn-primary btn-sm px-5 btn-pulse">
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </form>
        </div>
    </div>
</div>

<!-- Card 2: Cambiar contraseña papu -->
<div class="card mb-3">
    <div class="card-header">
        <i class="fa-solid fa-lock"></i>
        <a class="btn btn-link" data-bs-toggle="collapse" href="#collapseClave" role="button" aria-expanded="false" aria-controls="collapseClave">
            Cambiar contraseña
        </a>
    </div>
    <div class="collapse" id="collapseClave">
        <div class="card-body">
            <form action="<?=getUrl('usuario','usuario','editarClave')?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Contraseña actual</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-lock-open"></i></span>
                        <input type="password" class="form-control" id="current-password" placeholder="Contraseña actual" name="actual_clave" required>
                        <div class="invalid-feedback">Ingrese su contraseña actual.</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña nueva</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control validarClave" id="new-password" placeholder="Nueva contraseña" name="nueva_clave" required>
                        <div class="invalid-feedback">Ingrese una nueva contraseña. Recuerde que debe tener al menos 6 caracteres, una letra, un número y un carácter especial como: !@#$%^&*()_+=.,</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar nueva contraseña</label>
                    <div class="input-group input-group-sm mb-2 has-validation">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" id="confirm-password" placeholder="Confirmar contraseña" name="confirmar_clave" required>
                        <div class="invalid-feedback">Las contraseñas no coinciden.</div>
                    </div>
                </div>
                <input type="hidden" value="<?= $usuario[0]['usu_id'];?>" name="id">
                <button type="submit" class="btn btn-warning">Cambiar contraseña</button>
            </form>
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