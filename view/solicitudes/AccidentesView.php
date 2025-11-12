<!-- filepath: c:\ms4w\Apache\htdocs\GIS\view\solicitudes\AccidentesView.php -->
<div class="container mt-4">
    <h2>Gestión de Accidentes</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>DIreccion</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($accidentes)): ?>
                <?php foreach ($accidentes as $accidente): ?>
                    <tr>
                        <td><?= $accidente['id'] ?></td>
                        <td><?= $accidente['descripcion'] ?></td>
                        <td><?= $accidente['fecha'] ?></td>
                        <td><?= $accidente['direccion'] ?></td>
                       
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay accidentes registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>