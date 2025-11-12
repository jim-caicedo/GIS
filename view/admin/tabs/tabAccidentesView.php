<?php if (!empty($ultimosAccidentes)): ?>
    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
        <tr>
        <tr>
            <th>ID</th>
            <th>Personas involucradas</th>
            <th>Fecha de incidente</th>
            <th>Tipo choque</th>
            <th>Detalle de lesión</th>
            <th>Dirección</th>
        </tr>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($ultimosAccidentes as $acc): ?>
            <tr>
                <td><?= $acc['idacc'] ?></td>
                <td><?= htmlspecialchars($acc['cant']) ?></td>
                <td><?= date('Y-m-d', strtotime($acc['reg_acc_fecha'])) ?></td>
                <td><?= htmlspecialchars($acc['les_tipo_lesion']) ?></td>
                <td><?= htmlspecialchars($acc['reg_acc_descripcion']) ?></td>
                <td><?= htmlspecialchars($acc['reg_acc_ubicacion']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-muted">No hay reportes recientes de accidentes.</p>
<?php endif; ?>
