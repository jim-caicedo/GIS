<!-- filepath: c:\ms4w\Apache\htdocs\GIS\view\solicitudes\DanosView.php -->
<div class="container mt-4">
    <h2>Gestión de Daños</h2>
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
            <?php if (!empty($danos)): ?>
                <?php foreach ($danos as $dano): ?>
                    <tr>
                        <td><?= $dano['id'] ?></td>
                        <td><?= $dano['descripcion'] ?></td>
                        <td><?= $dano['fecha'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay daños registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>