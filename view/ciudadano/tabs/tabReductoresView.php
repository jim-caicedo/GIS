<?php if (!empty($estadoReductores)): ?>
    <table class="table table-sm table-bordered table-hover tablaUsuarios">
    <thead class="table-light">
    <tr>
        <th class="align-middle">ID</th>
        <th class="align-middle">Descripción brindada</th>
        <th class="align-middle">Fecha</th>
        <th class="align-middle">Dirección</th>
        <th class="align-middle">Ilustración</th>
        <th class="align-middle">Longitud</th>
        <th class="align-middle">Latitud</th>
        <th class="align-middle">Estado</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($estadoReductores as $r): ?>
        <tr>
            <td class="align-middle"><?= htmlspecialchars($r['sol_red_id']) ?></td>
            <td class="align-middle"><?= htmlspecialchars($r['sol_descripcion']) ?></td>
            <td class="align-middle"><?= date('d/m/y', strtotime($r['sol_red_fecha'])) ?></td>
            <td class="align-middle"><?= htmlspecialchars($r['sol_red_direccion']) ?></td>

            <td class="align-middle">
                <!--                validamos que tenga imagenes-->
                <?php if (!empty($r['sol_red_imagen'])): ?>
                    <a data-bs-toggle="modal" href="#modalImage<?=$r['sol_red_id']?>" role="button">
                        <div class="contenedor-imagen">
                            <img src="<?='../'.htmlspecialchars($r['sol_red_imagen'])?>" alt="Imagen miniatura" class="img-fluid" style="max-width: 150px;">
                        </div>
                    </a>
                <?php else: ?>
                    <span class="text-muted">Sin imagen</span>
                <?php endif; ?>
                <!-- Modal -->
                <div class="modal fade modal-lg" id="modalImage<?=$r['sol_red_id']?>" aria-hidden="true" aria-labelledby="modalImageLabel<?=$r['sol_red_id']?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalImageLabel<?=$r['sol_red_id']?>">Descripción: <?=htmlspecialchars($r['sol_descripcion'])?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body text-center">
                                <?php if (!empty($r['sol_red_imagen'])): ?>
                                    <img src="<?='../' . htmlspecialchars($r['sol_red_imagen'])?>" alt="Imagen de <?=htmlspecialchars($r['sol_descripcion'])?>" class="img-fluid" style="max-width: 70%;">
                                <?php else: ?>
                                    <p class="text-muted">No hay imagen disponible.</p>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
            <!-- Modal -->
            <td class="align-middle"><?=$r['longitud']?></td>
            <td class="align-middle"><?=$r['latitud']?></td>
            <td class="align-middle"><span data-estado="<?=$r['est_nombre']?>"><?= htmlspecialchars($r['est_nombre']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p class="text-muted">No hay reportes.</p>
<?php endif; ?>