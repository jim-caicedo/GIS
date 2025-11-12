<?php
require_once "../lib/helpers.php";
require_once "../controller/usuario/UsuarioController.php";
require_once "../model/usuario/UsuarioModel.php";

$controller=new UsuarioController();
$tiposDocumento=$controller->obtenerTiposDocumento();

include_once "../view/partials/head.php";
echo "<body><div class='container'>";
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <?php include_once "../view/usuario/RegistrarUsuarioView.php"; ?>
    </div>
</div>

<?php
echo "</div></body>";
include_once "../view/partials/footer.php";
?>
