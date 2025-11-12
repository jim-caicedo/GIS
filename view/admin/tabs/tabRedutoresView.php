<?php if (!empty($ultimosReductores)): ?>
    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Dirección</th>
            <th>Estado</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($ultimosReductores as $red): ?>
            <tr>
                <td><?= $red['sol_red_id'] ?></td>
                <td><?= htmlspecialchars($red['sol_descripcion']) ?></td>
                <td><?= date('Y-m-d', strtotime($red['sol_red_fecha'])) ?></td>
                <td><?= $red['sol_red_direccion']?></td>
                <td><span data-estado="<?=$red['est_nombre']?>"><?=$red['est_nombre']?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-muted">No hay solicitudes recientes de reductores.</p>
<?php endif; ?>
