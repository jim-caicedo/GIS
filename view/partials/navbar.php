<?php
$rol = (isset($_SESSION['usuario']) && isset($_SESSION['usuario']['rol'])) ? $_SESSION['usuario']['rol'] : null;
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">SIG-Cali</a>

        <!-- Botón responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenido colapsable -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Rol Ciudadano pocho -->
                <?php if($rol == 2): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('ciudadano','ciudadano','panel')?>">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getUrl('reportesUsuario','ReportesUsuario','crearPqrs'); ?>">PQRS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearReporteAccidente'); ?>">Reporte de accidentes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearSolicitudReductor'); ?>">Reductores viales</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearSolicitudSenal'); ?>">Señales viales</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('ciudadano','ciudadano','misSolicitudes')?>">Mis solicitudes</a>
                    </li>
                <?php endif; ?>

                <!-- Rol Ciudadano -->

                <!-- Rol Funcionario -->
                <?php if($rol == 3): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('funcionario','funcionario','panel')?>">Panel Funcionario</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="gestionarSolicitudesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Gestionar Solicitudes
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="gestionarSolicitudesDropdown">
                            <li><a class="dropdown-item" href="<?=getUrl('solicitudes', 'solicitudes', 'listarDanos')?>">Daños</a></li>
                            <li><a class="dropdown-item" href="<?=getUrl('solicitudes', 'solicitudes', 'listarSenales')?>">Señales</a></li>
                            <li><a class="dropdown-item" href="<?=getUrl('solicitudes', 'solicitudes', 'listarReductores')?>">Reductores</a></li>
                            <li><a class="dropdown-item" href="<?=getUrl('solicitudes', 'solicitudes', 'listarAccidentes')?>">Accidentes</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reporteCiudadanoDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Realizar reporte ciudadano
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reporteCiudadanoDropdown">
                            <li><a class="dropdown-item" href="<?php echo getUrl('reportesUsuario','ReportesUsuario','crearPqrs'); ?>">PQRS</a></li>
                            <li><a class="dropdown-item" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearReporteAccidente'); ?>">Reporte de accidentes</a></li>
                            <li><a class="dropdown-item" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearSolicitudReductor'); ?>">Reductores viales</a></li>
                            <li><a class="dropdown-item" href="<?php echo getUrl('ReportesUsuario','ReportesUsuario','crearSolicitudSenal'); ?>">Señales viales</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('reportes','reportes','generar')?>">Reportes</a>
                    </li>
                <?php endif; ?>
                <!-- Rol Funcionario -->

                <!-- Rol Administrador -->
                <?php if($rol == 1): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('admin','admin','panel')?>">Administración</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=getUrl('reportes','reportes','generar')?>">Reportes</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Usuarios
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="<?=getUrl('usuario','usuario','listarUsuarios')?>">Listar usuarios</a></li>
                            <li><a class="dropdown-item" href="<?=getUrl('admin','admin','asignarRol')?>">Ajustar roles</a></li>
                        </ul>
                    </li>


                <?php endif; ?>
            </ul>

            <!-- Usuario activo y logout -->
            <span class="navbar-text me-3">
                <?php
                if (isset($_SESSION['usuario'])) {
                    if ($_SESSION['usuario']['genero'] == "F") {
                        echo "<img src='../resources/img/female-solid.svg' width='7vw' style='display: inline; vertical-align: middle;'>";
                    } else {
                        echo "<img src='../resources/img/male-solid.svg' width='7vw' style='display: inline; vertical-align: middle;'>";

                    }
                    echo " <strong>".$_SESSION['usuario']['nombre']."</strong>";
                }
                ?>

            </span>
            <a href="<?=getUrl('auth','auth','cerrarSesion')?>" class="btn btn-outline-danger btn-sm" title="Cerrar sesión">Cerrar sesión</a>
        </div>
    </div>
</nav>
