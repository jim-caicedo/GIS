<?php if (!empty($estadoPqrs)): ?>
<table class="table table-sm table-bordered table-hover tablaUsuarios">
    <thead class="table-light">
    <tr>
        <th>ID</th>
        <th>Descripción brindada</th>
        <th>Tipo</th>
        <th>Fecha</th>
        <th>Estado</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($estadoPqrs as $e): ?>
        <tr>
            <td class="align-middle"><?= htmlspecialchars($e['pqrs_id']) ?></td>
            <td class="align-middle"><?= htmlspecialchars($e['pqrs_descripcion']) ?></td>
            <td class="align-middle"><?= htmlspecialchars($e['tip_pqrs_descripcion']) ?></td>
            <td class="align-middle"><?=date('d/m/y', strtotime($e['fecha']))?></td>
            <td class="align-middle"><span data-estado="<?=$e['est_nombre']?>"><?= htmlspecialchars($e['est_nombre']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p class="text-muted">No hay PQRS.</p>
<?php endif; ?>