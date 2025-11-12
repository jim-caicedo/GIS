<div class="container mt-4">
    <h2 class="mb-4"><i class="fa-solid fa-gauge-high"></i> Panel del Administrador</h2>
    <div class="row g-4">
        <!-- Usuarios activos -->
        <div class="col-md-4">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-user-check"></i> Usuarios Activos</h5>
                    <p class="card-text display-6"><?= $usuariosActivos ?></p>
                </div>
            </div>
        </div>

        <!-- Usuarios inactivos -->
        <div class="col-md-4">
            <div class="card text-white bg-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-user-slash"></i> Usuarios Inactivos</h5>
                    <p class="card-text display-6"><?= $usuariosInactivos ?></p>
                </div>
            </div>
        </div>

        <!-- Daños reportados -->
        <div class="col-md-4">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-road-barrier"></i> Reportes de Daños</h5>
                    <p class="card-text display-6"><?= $danoTotal ?></p>
                </div>
            </div>
        </div>

        <!-- Señales reportadas -->
        <div class="col-md-4">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-signs-post"></i> Solicitudes de Señales</h5>
                    <p class="card-text display-6"><?= $senalesTotal ?></p>
                </div>
            </div>
        </div>

        <!-- Reductores solicitados -->
        <div class="col-md-4">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-road"></i> Solicitudes de Reductores</h5>
                    <p class="card-text display-6"><?= $reductoresTotal ?></p>
                </div>
            </div>
        </div>

        <!-- Accidentes reportados -->
        <div class="col-md-4">
            <div class="card text-white bg-danger h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-car-crash"></i> Reportes de Accidentes</h5>
                    <p class="card-text display-6"><?= $accidentesTotal ?></p>
                </div>
            </div>
        </div>

        <!-- Acceso rápido a módulos -->
        <div class="col-md-6">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-users-gear"></i> Gestión de Usuarios</h5>
                    <a href="<?= getUrl('usuario','usuario','listarUsuarios') ?>" class="btn btn-outline-secondary w-100 mt-3">Ir al módulo</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-chart-line"></i> Generar Reportes</h5>
                    <a href="<?= getUrl('reportes','reportes','generar') ?>" class="btn btn-outline-info w-100 mt-3">Ver reportes</a>
                </div>
            </div>
        </div>
    </div>
<!--    Últimos usuarios registrados-->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="mb-3"><i class="fa-solid fa-user-clock"></i> Últimos usuarios registrados</h5>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Género</th>
                        <th>Estado</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($ultimosUsuarios as $u): ?>
                        <tr>
                            <td><?= $u['usu_id'] ?></td>
                            <td><?= $u['usu_pri_nombre'] . ' ' . $u['usu_pri_apellido'] ?></td>
                            <td><?= $u['usu_correo'] ?></td>
                            <td><?= $u['usu_telefono'] ?></td>
                            <td><?= $u['usu_genero'] == 'M' ? 'Masculino' : 'Femenino' ?></td>
                            <td>
                                <span class="badge <?= $u['est_id'] == 1 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $u['est_id'] == 1 ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ultimosUsuarios)): ?>
                        <tr><td colspan="6" class="text-center">No hay registros recientes.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<!--    Últimas solicitudes registradas-->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="mb-3"><i class="fa-solid fa-layer-group"></i> Últimas solicitudes registradas</h5>
            <ul class="nav nav-tabs" id="solicitudesTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="danos-tab" data-bs-toggle="tab" data-bs-target="#danos" type="button" role="tab">Daños</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="senales-tab" data-bs-toggle="tab" data-bs-target="#senales" type="button" role="tab">Señales</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reductores-tab" data-bs-toggle="tab" data-bs-target="#reductores" type="button" role="tab">Reductores</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="accidentes-tab" data-bs-toggle="tab" data-bs-target="#accidentes" type="button" role="tab">Accidentes</button>
                </li>
            </ul>

            <div class="tab-content border border-top-0 p-3" id="solicitudesTabContent">
                <div class="tab-pane fade show active" id="danos" role="tabpanel">
                    <?php include '../view/admin/tabs/tabDanosView.php'; ?>
                </div>
                <div class="tab-pane fade" id="senales" role="tabpanel">
                    <?php include '../view/admin/tabs/tabSenalesView.php'; ?>
                </div>
                <div class="tab-pane fade" id="reductores" role="tabpanel">
                    <?php include '../view/admin/tabs/tabRedutoresView.php'; ?>
                </div>
                <div class="tab-pane fade" id="accidentes" role="tabpanel">
                    <?php include '../view/admin/tabs/tabAccidentesView.php'; ?>
                </div>
            </div>
        </div>
    </div>

<!--    iframe-->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="mb-3"><i class="fa-solid fa-map-location-dot"></i> Visor SIG – Comuna 13</h5>
            <div class="ratio ratio-16x9 border rounded shadow-sm">
                <iframe id="mapa"
                        src="../view/visor/visorAdmin/index.php"
                        title="Visor SIG Comuna 13"
                        style="border:0;"
                        allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
<!--    iframe-->
</div>