<!-- filepath: c:\ms4w\Apache\htdocs\GIS\view\solicitudes\SenalesView.php -->
<div class="container mt-4">
    <h2>Gestión de Señales</h2>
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
            <?php if (!empty($senales)): ?>
                <?php foreach ($senales as $senal): ?>
                    <tr>
                        <td><?= $senal['id'] ?></td>
                        <td><?= $senal['descripcion'] ?></td>
                        <td><?= $senal['fecha'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay señales registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>