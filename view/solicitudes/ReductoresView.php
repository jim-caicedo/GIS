<!-- filepath: c:\ms4w\Apache\htdocs\GIS\view\solicitudes\ReductoresView.php -->
<div class="container mt-4">
    <h2>Gestión de Reductores</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($reductores)): ?>
                <?php foreach ($reductores as $reductor): ?>
                    <tr>
                        <td><?= $reductor['id'] ?></td>
                        <td><?= $reductor['descripcion'] ?></td>
                        <td><?= $reductor['fecha'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay reductores registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>