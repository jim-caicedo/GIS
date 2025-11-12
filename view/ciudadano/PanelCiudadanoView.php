<!-- /view/ciudadano/PanelCiudadanoView.php -->
<h3 class="mb-4">
    <?php
        echo ($_SESSION['usuario']['genero'])=="F"?"Bienvenida, ":"Bienvenido, ";
        echo $_SESSION['usuario']['nombre']." ".$_SESSION['usuario']['apellido'];
    ?>
</h3>
<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-danger shadow-sm h-100">
            <div class="card-body text-center">
                <i class="fa-solid fa-car-burst fa-2x text-danger mb-2"></i>
                <h5 class="card-title">Reportar Accidente</h5>
                <a href="<?= getUrl('reportesUsuario', 'reportesUsuario', 'crearReporteAccidente') ?>" class="btn btn-outline-danger btn-sm">Acceder</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-success shadow-sm h-100" title="Reportar">
            <div class="card-body text-center">
                <i class="fa-solid fa-road fa-2x text-success mb-2"></i>
                <h5 class="card-title">Reductores Viales</h5>
                <a href="<?= getUrl('reportesUsuario', 'reportesUsuario', 'crearSolicitudReductor') ?>" class="btn btn-outline-success btn-sm">Acceder</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-warning shadow-sm h-100">
            <div class="card-body text-center">
                <i class="fa-solid fa-triangle-exclamation fa-2x text-warning mb-2"></i>
                <h5 class="card-title">Señalización Vial</h5>
                <a href="<?= getUrl('reportesUsuario', 'reportesUsuario', 'crearSolicitudSenal') ?>" class="btn btn-outline-warning btn-sm">Acceder</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-dark shadow-sm h-100">
            <div class="card-body text-center">
                <i class="fa-solid fa-folder-open fa-2x mb-2"></i>
                <h5 class="card-title">Mis Solicitudes</h5>
                <a href="<?=getUrl('ciudadano','ciudadano','misSolicitudes')?>" class="btn btn-outline-dark btn-sm">Acceder</a>
            </div>
        </div>
    </div>

<!--        <div class="col-md-3">-->
<!--            <div class="card border-secondary shadow-sm h-100">-->
<!--                <div class="card-body text-center">-->
<!--                    <i class="fa-solid fa-clipboard-check fa-2x text-secondary mb-2"></i>-->
<!--                    <h5 class="card-title">Estados de Solicitudes </h5>-->
<!--                    <a href="--><?php //=getUrl('ciudadano','ciudadano','misSolicitudes')?><!--" class="btn btn-outline-secondary btn-sm">Consultar</a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->

    <div class="col-md-3">
        <div class="card border-primary shadow-sm h-100">
            <div class="card-body text-center">
                <i class="fa-solid fa-envelope-open-text fa-2x text-primary mb-2"></i>
                <h5 class="card-title">PQRs</h5>
                <a href="<?= getUrl('reportesUsuario', 'reportesUsuario', 'crearPqrs') ?>" class="btn btn-outline-primary btn-sm">Enviar</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-dark shadow-sm h-100">
            <div class="card-body text-center">
                <i class="fa-solid fa-user-gear fa-2x text-dark mb-2"></i>
                <h5 class="card-title">Mi perfil</h5>
                <a href="<?= getUrl('usuario','usuario','editarUsuario',array('id'=>$_SESSION['usuario']["id"])) ?>" class="btn btn-outline-dark btn-sm">Editar</a>
            </div>
        </div>
    </div>
</div>

