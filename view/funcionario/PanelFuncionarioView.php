<div class="container mt-4">
    <h2 class="mb-4"><i class="fa-solid fa-gauge-high"></i> Panel del Funcionario</h2>
    <div class="row g-4">

      

        <!-- Señales reportadas -->
        <div class="col-md-4">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-signs-post"></i> Solicitudes de Señales</h5>
                    <p class="card-text display-6"><?= $totalSenales ?></p>
                </div>
            </div>
        </div>

        <!-- Reductores solicitados -->
        <div class="col-md-4">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-road"></i> Solicitudes de Reductores</h5>
                    <p class="card-text display-6"><?= $totalReductores ?></p>
                </div>
            </div>
        </div>

        <!-- Accidentes reportados -->
        <div class="col-md-4">
            <div class="card text-white bg-danger h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-car-crash"></i> Reportes de Accidentes</h5>
                    <p class="card-text display-6"><?= $totalAccidentes ?></p>
                </div>
            </div>
        </div>

        <!-- Acceso rápido a módulos -->
        <div class="col-md-6">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-users-gear"></i> Gestión de solicitudes </h5>
                    <div class="btn-group w-100 mt-3" role="group">
                        <a href="<?= getUrl('solicitudes', 'solicitudes', 'listarDanos') ?>" class="btn btn-outline-secondary">Daños</a>
                        <a href="<?= getUrl('solicitudes', 'solicitudes', 'listarSenales') ?>" class="btn btn-outline-secondary">Señales</a>
                        <a href="<?= getUrl('solicitudes', 'solicitudes', 'listarReductores') ?>" class="btn btn-outline-secondary">Reductores</a>
                        <a href="<?= getUrl('solicitudes', 'solicitudes', 'listarAccidentes') ?>" class="btn btn-outline-secondary">Accidentes</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-chart-line"></i> Generar Reportes</h5>
                    <a href="<?= getUrl('reportes','reportes','generar') ?>" class="btn btn-outline-info w-100 mt-3">Ver reportes</a>
                </div>
            </div>
        </div>
    </div>
    
    <!--    iframe-->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="mb-3"><i class="fa-solid fa-map-location-dot"></i> Visor SIG – Comuna 13</h5>
            <div class="ratio ratio-16x9 border rounded shadow-sm">
                <iframe id="mapa"
                        src="../view/visor/visorAdmin/index.php"
                        title="Visor SIG Comuna 13"
                        style="border:0;"
                        allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
    <!--    iframe-->
</div>