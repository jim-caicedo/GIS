<div class="container mt-5">
    <h4 class="mb-4">Gestión de Solicitudes</h4>
    <ul class="nav nav-tabs" id="solicitudesTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pqrs-tab" data-bs-toggle="tab" data-bs-target="#pqrs" type="button" role="tab">PQRS</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reductores-tab" data-bs-toggle="tab" data-bs-target="#reductores" type="button" role="tab">Reductores</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="senales-tab" data-bs-toggle="tab" data-bs-target="#senales" type="button" role="tab">Señales</button>
        </li>
    </ul>
    <div class="tab-content p-3 border border-top-0" id="solicitudesTabsContent">
        <!-- PQRS -->
        <div class="tab-pane fade show active" id="pqrs" role="tabpanel">
            <?php include_once '../view/ciudadano/tabs/tabPqrsView.php'; ?>
        </div>
        <!-- Reductores -->
        <div class="tab-pane fade" id="reductores" role="tabpanel">
            <?php include_once '../view/ciudadano/tabs/tabReductoresView.php'; ?>
        </div>
        <!-- Señales -->
        <div class="tab-pane fade" id="senales" role="tabpanel">
            <?php include_once '../view/ciudadano/tabs/tabSenalesView.php'; ?>
        </div>
    </div>
</div>
