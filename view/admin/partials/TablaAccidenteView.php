<div class="container mt-4">
<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h4 class="display-5 fw-normal">Reporte de Accidentes</h4>
    </div>
</header>
<main>
    <?php if (!empty($datos)): ?>
    <div class="row g-3">
        <div class="col-md-12 mb-3 table-responsive">
            <table class="table align-middle table-hover display tablaReporte">
                <thead class="table-light table-borderless">
                <tr>
                    <th class="align-middle">registro N°</th>
                    <th class="align-middle">Fecha de incidente</th>
                    <th class="align-middle">Dirección del siniestro</th>
                    <th class="align-middle">Lesionados</th>
                    <th class="align-middle">Descripción del testigo</th>
                    <th class="align-middle">Tipo choque</th>
                    <th class="align-middle">Tipo choque descripción</th>
                    <th class="align-middle">Testigo</th>
                    <th class="align-middle">NUIP quien reporta</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($datos as $d): ?>
                    <tr>
                        <td><?= $d["idacc"] ?></td>
                        <td><?= $d["reg_acc_fecha"] ?></td>
                        <td><?= $d["reg_acc_ubicacion"] ?></td>
                        <td>
                            <?php echo !empty($d["lesionados"]) ? $d["lesionados"] : 'Sin datos'; ?>
                        </td>
                        <td><?= $d["reg_acc_descripcion"] ?></td>
                        <td><?= $d["det_tip_cho_descripcion"] ?></td>
                        <td><?= $d["tip_cho_descripcion"] ?></td>
                        <td><?= $d["usu_pri_nombre"] . " " . $d["usu_pri_apellido"] ?></td>
                        <td><?= $d["idasu"] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else:?>
        <p class="text-muted">Sin reporte de accidentes</p>
    <?php endif; ?>
</main>
</div>
