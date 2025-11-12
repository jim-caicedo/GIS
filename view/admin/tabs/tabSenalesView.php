<?php if (!empty($ultimasSenales)): ?>
    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Categoría</th>
            <th>Horientación señal</th>
            <th>Descripción señal</th>
            <th>Dirección</th>
            <th>Estado</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($ultimasSenales as $senal): ?>
            <tr>
                <td><?= $senal['id'] ?></td>
                <td><?= htmlspecialchars($senal['sol_descripcion']) ?></td>
                <td><?=date('Y-m-d', strtotime($senal['sol_sen_fecha']))?></td>
                <td><?=$senal['sen_cat_descripcion']?></td>
                <td><?=$senal['sen_hor_descripcion']?></td>
                <td><?=$senal['sen_descripcion']?></td>
                <td><?=$senal['sol_sen_direccion']?></td>
                <td><span data-estado="<?=$senal['est_nombre']?>"><?=$senal['est_nombre']?></span</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-muted">No hay solicitudes recientes de señales.</p>
<?php endif; ?>
