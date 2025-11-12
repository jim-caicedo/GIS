<?php if (!empty($ultimosDanos)): ?>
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
            <?php foreach ($ultimosDanos as $dano): ?>
                <tr>
                    <td><?= $dano['sol_dan_id'] ?></td>
                    <td><?= htmlspecialchars($dano['sol_descripcion']) ?></td>
                    <td><?= date('Y-m-d', strtotime($dano['sol_dan_fecha'])) ?></td>
                    <td><?= $dano['sol_dan_direccion']?></td>
                    <td><span data-estado="<?=$dano['est_nombre']?>"><?=$dano['est_nombre']?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-muted">No hay reportes recientes de daños.</p>
<?php endif; ?>
