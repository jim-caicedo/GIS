<div class="container mt-4">
    <h2>Gestión de Reductores</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Dirección</th>
                <th>Estado</th>
                <th>Actualizar</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ultimosReductores)): ?>
                <?php foreach ($ultimosReductores as $reductor): ?>
                    <tr>
                        <td><?= $reductor['id'] ?></td>
                        <td><?= htmlspecialchars($reductor['descripcion']) ?></td>
                        <td><?= date('Y-m-d', strtotime($reductor['fecha'])) ?></td>
                        <td><?= htmlspecialchars($reductor['direccion']) ?></td>
                        <td>
                            <span class="badge 
                                <?php if ($reductor['estado'] == 'Pendiente') echo 'bg-warning'; ?>
                                <?php if ($reductor['estado'] == 'En revisión') echo 'bg-info'; ?>
                                <?php if ($reductor['estado'] == 'En proceso') echo 'bg-primary'; ?>
                                <?php if ($reductor['estado'] == 'Rechazada') echo 'bg-danger'; ?>
                                <?php if ($reductor['estado'] == 'Completada') echo 'bg-success'; ?>">
                                <?= htmlspecialchars($reductor['estado']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton<?= $reductor['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false" title="Actualizar Estado">
                                    <span><i class="fa-solid fa-bars"></i></span>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton<?= $reductor['id'] ?>">
                                    <li>
                                        <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $reductor['id'] ?>" data-estado="3">
                                            <span>Pendiente</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $reductor['id'] ?>" data-estado="4">
                                            <span>En revisión</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $reductor['id'] ?>" data-estado="5">
                                            <span>En proceso</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item mostrar-modal-rechazo" href="#" data-id="<?= $reductor['id'] ?>" data-estado="6">
                                            <span>Rechazada</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $reductor['id'] ?>" data-estado="7">
                                            <span>Completada</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No hay reductores registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal para motivo de rechazo -->
<div class="modal fade" id="modalRechazo" tabindex="-1" aria-labelledby="modalRechazoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRechazoLabel">Razón de rechazo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formRechazo">
                    <input type="hidden" id="solicitudId" name="solicitudId">
                    <input type="hidden" id="estadoId" name="estadoId">
                    <div class="mb-3">
                        <label for="razonRechazo" class="form-label">Motivo del rechazo</label>
                        <textarea class="form-control" id="razonRechazo" name="razonRechazo" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnEnviarRechazo">Enviar</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const estadoLinks = document.querySelectorAll('.confirmar-estado');
        const rechazoLinks = document.querySelectorAll('.mostrar-modal-rechazo');
        const modalRechazo = new bootstrap.Modal(document.getElementById('modalRechazo'));
        
        // Actualizar estado directamente para opciones normales
        estadoLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const estado = this.getAttribute('data-estado');

                // Enviar solicitud al servidor
                actualizarEstado(id, estado);
            });
        });
        
        // Mostrar modal para el rechazo
        rechazoLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const estado = this.getAttribute('data-estado');
                
                // Guardar los datos en el modal
                document.getElementById('solicitudId').value = id;
                document.getElementById('estadoId').value = estado;
                
                // Mostrar el modal
                modalRechazo.show();
            });
        });
        
        // Cuando se envía el formulario de rechazo
        document.getElementById('btnEnviarRechazo').addEventListener('click', function() {
            const id = document.getElementById('solicitudId').value;
            const estado = document.getElementById('estadoId').value;
            const razonRechazo = document.getElementById('razonRechazo').value;
            
            if (!razonRechazo.trim()) {
                alert('Por favor, ingrese un motivo de rechazo');
                return;
            }
            
            // Enviar solicitud al servidor con el motivo del rechazo
            fetch('<?= getUrl("solicitudes", "solicitudes", "actualizarEstadoReductorConRechazo") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}&estado=${estado}&razonRechazo=${encodeURIComponent(razonRechazo)}`
            })
            .then(response => {
                if (response.ok) {
                    // Recargar la página después de actualizar
                    location.reload();
                } else {
                    console.error('Error al actualizar el estado');
                }
            })
            .catch(error => console.error('Error:', error));
            
            // Cerrar el modal
            modalRechazo.hide();
        });
        
        // Función para actualizar estado sin rechazo
        function actualizarEstado(id, estado) {
            fetch('<?= getUrl("solicitudes", "solicitudes", "actualizarEstadoReductor") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}&estado=${estado}`
            })
            .then(response => {
                if (response.ok) {
                    // Recargar la página después de actualizar
                    location.reload();
                } else {
                    console.error('Error al actualizar el estado');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });
</script>