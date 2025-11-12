<h2 class="mt-4">Solicitudes de Señales</h2>
<?php if (!empty($ultimasSenales)): ?>
    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Categoría</th>
            <th>Orientación señal</th>
            <th>Descripción señal</th>
            <th>Dirección</th>
            <th>Estado</th>
            <th>Actualizar</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($ultimasSenales as $senal): ?>
            <tr>
                <td class="align-middle fw-bolder"><?= $senal['id'] ?></td>
                <td class="align-middle text-muted"><?= htmlspecialchars($senal['sol_descripcion']) ?></td>
                <td class="align-middle text-muted"><?= date('Y-m-d', strtotime($senal['sol_sen_fecha'])) ?></td>
                <td class="align-middle text-muted"><?= htmlspecialchars($senal['sen_cat_descripcion']) ?></td>
                <td class="align-middle text-muted"><?= htmlspecialchars($senal['sen_hor_descripcion']) ?></td>
                <td class="align-middle text-muted"><?= htmlspecialchars($senal['sen_descripcion']) ?></td>
                <td class="align-middle text-muted"><?= htmlspecialchars($senal['sol_sen_direccion']) ?></td>
                <td class="align-middle text-muted">
                    <span data-estado="<?= htmlspecialchars($senal['est_nombre']) ?>"><?= htmlspecialchars($senal['est_nombre']) ?></span>
                </td>
                <td class="align-middle">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton<?= $senal['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false" title="Actualizar Estado">
                            <span><i class="fa-solid fa-bars"></i></span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton<?= $senal['id'] ?>">
                            <li>
                                <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $senal['id'] ?>" data-estado="3">
                                    <span>Pendiente</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $senal['id'] ?>" data-estado="4">
                                    <span>En revisión</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $senal['id'] ?>" data-estado="5">
                                    <span>En proceso</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item mostrar-modal-rechazo" href="#" data-id="<?= $senal['id'] ?>" data-estado="6">
                                    <span>Rechazada</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item confirmar-estado" href="#" data-id="<?= $senal['id'] ?>" data-estado="7">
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
                <td colspan="9" class="text-center">No hay solicitudes recientes de señales.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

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
            fetch('<?= getUrl("solicitudes", "solicitudes", "actualizarEstadoSenalConRechazo") ?>', {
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
            fetch('<?= getUrl("solicitudes", "solicitudes", "actualizarEstadoSenal") ?>', {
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


