<?php
session_start();
// Acceso sin sesión: solo permitimos el registro de nuevos usuarios
if (!isset($_SESSION['usuario'])) {
    if (!(isset($_GET['modulo']) && $_GET['modulo'] === 'usuario' && $_GET['funcion'] === 'registrarUsuario')) {
        header("Location: login.php");
        exit;
    }
}
require_once "../lib/helpers.php";
include_once "../view/partials/head.php";

echo "<body class='d-flex flex-column min-vh-100'>";
include_once "../view/partials/navbar.php";
echo "<div class='container py-5'>";
if(isset($_GET['modulo'])){
    resolve();
} else {
    if ($rol = ($_SESSION['usuario']['rol'])==1){
        redirect(getUrl("admin","admin","panel"));
    }elseif ($rol = ($_SESSION['usuario']['rol'])==2){
        redirect(getUrl("ciudadano","ciudadano","panel"));
    }elseif ($rol = ($_SESSION['usuario']['rol'])==3){
        redirect(getUrl("funcionario","funcionario","panel"));
    }
}
echo "</div>";
include_once "../view/partials/footer.php";include_once "../view/partials/footer.php";
echo "</body>";
?>
<!--contante que usaremos para pasar al iframe-->
<?php //$rol = $_SESSION['usuario']['rol']; ?>
<!--<script>-->
<!--    const rolId = --><?php //= $rol ?><!--//;-->
<!--//    // console.log("Rol desde variable PHP:", rolId);-->
<!--//    const iframe = document.getElementById("mapa");-->
<!--//    iframe.onload = function () {-->
<!--//        iframe.contentWindow.postMessage({ rolId: rolId }, "*");-->
<!--//        // console.log("🎯 Mensaje enviado al iframe:", rolId);-->
<!--//    };-->
<!--//</script>-->