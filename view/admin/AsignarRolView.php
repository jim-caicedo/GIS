<div class="pricing-header p-3 pb-md-4 mx-auto">
    <h4 class="display-5 fw-normal">Asignar rol</h4>
    <p class="text-muted">Conceder a un usuario determinado permisos o capacidades para realizar acciones específicas dentro del sistema.</p>
</div>

<main>
    <div class="row">
        <form action="<?=getUrl('admin','admin','postAsignarRol');?>" method="post" class="d-flex align-items-end justify-content-start flex-wrap gap-3">

            <!-- Buscar Usuario -->
            <div class="col-auto">
                <label for="buscarUsuario" class="form-label">Buscar Usuario</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user-shield"></i></span>
                    <input class="form-control" name="id" list="listaUsuarios" id="buscarUsuario" placeholder="Escriba para buscar..." required>
                </div>
                <datalist id="listaUsuarios">
                    <?php foreach ($usuarios as $u): ?>
                    <option value="<?= htmlspecialchars($u['usu_id'] . ' ' . $u['usuarios']) ?>">
                        <?php endforeach; ?>
                </datalist>
            </div>

            <!-- Roles -->
            <div class="col-auto">
                <label for="buscarRol" class="form-label">Roles</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-elevator"></i></span>
                    <select name="rol" id="buscarRol" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= htmlspecialchars($r['rol_id']) ?>">
                                <?= htmlspecialchars($r['rol_nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Botón -->
            <div class="col-auto">
                <label class="form-label">&nbsp;</label> <!-- Espacio para alinear el botón -->
                <div class="input-group">
                    <input type="submit" value="Cambiar rol" class="btn btn-primary">
                </div>
            </div>

        </form>
    </div>
</main>
