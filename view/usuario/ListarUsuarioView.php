<header>
    <div class="pricing-header p-3 pb-md-4 mx-auto">
        <h3 class="display-4 fw-normal">Usuarios</h3>
    </div>
</header>
<main>
    <div class="row g-3">
        <div class="col-12 mb-4">
            <button id="showModalBtn" class="btn btn-primary float-end">
                <span><i class="fa-solid fa-user-plus"></i></span> Agregar
            </button>
            <div id="modalContainer"></div>
        </div>
        <div class="col-12 mb-3 table-responsive">
            <table class="table align-middle table-hover display tablaUsuarios">
                <thead class="table-light table-borderless">
                <tr>
                    <th>NUIP</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Género</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>&nbsp;</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($usuarios as $u): ?>
                    <tr>
                        <td class="align-middle fw-bolder"><?=$u["usu_id"]?></td>
                        <td class="align-middle text-muted"><?=$u["nombre"]?></td>
                        <td class="align-middle text-muted"><?=$u["apellido"]?></td>
                        <td class="align-middle text-muted"><?=$u["usu_correo"]?></td>
                        <td class="align-middle text-muted"><?=$u["usu_telefono"]?></td>
                        <td class="align-middle text-muted"><?=$u["usu_direccion"]?></td>
                        <td class="align-middle text-muted"><?=$u["usu_genero"]?></td>
                        <td class="align-middle text-muted"><?=$u["rol_nombre"]?></td>
                        <td class="align-middle text-muted">
                            <span data-estado="<?=$u["est_nombre"]?>"><?=$u["est_nombre"]?></span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" title="Opciones">
                                    <span><i class="fa-solid fa-bars"></i></span>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <a class="dropdown-item" href="<?=getUrl('usuario','usuario','editarUsuario',array('id'=>$u["usu_id"]))?>"><span><i class="fa-solid fa-pen"></i>&nbsp;Actualizar</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item btnInhabilitar" href="#"
                                           data-id="<?=$u['usu_id']?>"
                                           data-bs-toggle="modal"
                                           data-bs-target="#exampleModal">
                                            <span><i class="fa-solid fa-user-slash"></i></span>&nbsp; Habilitar/Inhabilitar
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal de confirmación de inhabilitación -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ¿Desea cambiar el estado de este usuario?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="confirmarEliminar"
                        data-modulo="Usuario" data-controlador="Usuario" data-funcion="inhabilitarUsuario">
                    Confirmar
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
