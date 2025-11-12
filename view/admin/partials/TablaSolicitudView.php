<div class="container mt-4">
<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Reporte de Solicitud</h4>
    </div>
</header>
<main>
    <?php if (!empty($datos)): ?>
    <div class="row g-3">
        <div class="col-12 mb-3 table-responsive">
            <table class="table align-middle table-hover display tablaReporte">
                <thead class="table-light table-borderless">
                <tr>
                    <th class="align-middle"># registro de solicitud</th>
                    <th class="align-middle">Descripción</th>
                    <th class="align-middle">Fecha de incidente</th>
                    <th class="align-middle">Dirección</th>
                    <th class="align-middle">Estado</th>
                    <th class="align-middle">solicitante</th>
                    <th class="align-middle">NUIP usuario</th>
                    <th class="align-middle">Teléfono</th>
                    <th class="align-middle">Correo</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($datos as $d): ?>
                    <tr>
                        <td><?= $d["id"] ?></td>
                        <td><?= $d["sol_descripcion"] ?></td>
                        <td><?= $d["fecha"] ?></td>
                        <td><?= $d["direccion"] ?></td>
                        <td><?= $d["estado"] ?></td>
                        <td><?= $d["solicitante"] ?></td>
                        <td><?= $d["idusuario"] ?></td>
                        <td><?= $d["usu_telefono"] ?></td>
                        <td><?= $d["usu_correo"] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else:?>
    <p class="text-muted">Sin reporte alguno</p>
    <?php endif; ?>
</main>
</div>