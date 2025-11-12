<?php
session_start();
function redirect($url) {
    echo "<script type='text/javascript'>"."window.location.href = '$url'"."</script>";
}

function dd($var) {
    echo "<pre>";
    die(print_r($var));
}

function getUrl($modulo, $controlador, $funcion, $parametros = false, $pagina=false) {
//    if($pagina == false) {
    if(!$pagina) {
        $pagina = "index";
    }

    $url = "$pagina.php?modulo=$modulo&controlador=$controlador&funcion=$funcion";

    if($parametros != false){
        foreach($parametros as $key => $value){
            $url .="&$key=$value";
        }
    }

    return $url;
}

function resolve(){
    //Recibe el modulo, controlador y funcion.
    $modulo = ucwords($_GET['modulo']); //Modulo recibido
    $controlador = ucwords($_GET['controlador']); //Controller recibido
    $funcion = $_GET['funcion']; //Funcion recibida

    //Comprueba si existe la ruta
    if (is_dir("../controller/".$modulo)) {

        //Comprueba si existe el archivo
        if(file_exists("../controller/".$modulo."/".$controlador."Controller.php")){

            include_once "../controller/".$modulo."/".$controlador."Controller.php"; //Se incluye el archivo
            $nombreClase = $controlador."Controller"; //Se asigna el nombre de la clase

            //Comprueba si existe la clase
            if(class_exists($nombreClase)){
                //Se instancia un objeto, con el nombre de la clase
                $objClass = new $nombreClase();

                //Comprueba si existe el objeto
                if(method_exists($objClass, $funcion)){
                    //El objeto utiliza la funcion
                    $objClass -> $funcion();
                }else{
                    echo "No se encontró el objeto";
                }
            }else{
                echo "No se encontró la clase";
            }
        }else{
            echo "No se encontró el archivo";
        }

    }else{
        echo "No se encontró la carpeta papu";
    }
}

function alerta($input){
    echo "<script>alert('$input')</script>";
}
function validarCampoLetras($input){
    $patron = "/^[a-zA-Z\s]+$/";
    return preg_match($patron, $input) ===1;
}

function validarNumeros($input){
    $patron = "/^[0-9]+$/";
    return preg_match($patron, $input) ===1;
}

function validarCorreo($input){
    $patron = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    return preg_match($patron, $input) ===1;
}

function validarClave($input){
    $patron = "/^([A-Z])([a-z])(?=.*[\W_]).{8,15}$/";
    return preg_match($patron, $input) ===1;
}

function token($input){
    $token=hash('sha256',$input);
    echo $token;
}
function descomponerDireccion($direccion) {
    $direccion = preg_replace('/\s+/', ' ', trim($direccion));

    $patron = '/^(\w+)\s+(\d+)(?:\s+(\w+))?(?:\s+(\w+))?\s*#\s*(\d+)([a-zA-Z]?)\-?(\d+)$/i';

    if (preg_match($patron, $direccion, $m)) {
        return array(
            'd1' => $m[1],              // Tipo de vía
            'd2' => $m[2],              // Número principal
            'd3' => $m[3] ?$m[3] : '',        // Letra (ej: J)
            'd4' => $m[4] ?$m[4] : '',        // Bis (si existe)
            'd5' => $m[5],              // numero
            'd6' => $m[6] ?$m[6] : '',        // Letra del tramo (opcional)
            'd7' => $m[7]               // Número final
        );
    } else {
        return false;
    }
}


function subirImagen($inputName = 'imagen', $rutaRelativa = '../resources/uploads/') {
    $rutaParaBD = 'resources/uploads/'; // ✅ ruta limpia sin "../" para HTML
    $nombreFinal = null;

    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === 0) {
        $tipo = $_FILES[$inputName]['type'];
        $permitidos = array('image/jpg', 'image/jpeg', 'image/png', 'image/webp', 'image/pjpeg', 'image/x-png');

        if (in_array($tipo, $permitidos)) {
            if (!is_dir($rutaRelativa)) {
                mkdir($rutaRelativa, 0755, true);
            }

            $nombreFinal = uniqid('img_') . '_' . basename($_FILES[$inputName]['name']);
            $rutaFinal = $rutaRelativa . $nombreFinal;

            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaFinal)) {
                // ✅ Guardamos la ruta relativa lista para usar en <img src="...">
                return $rutaParaBD . $nombreFinal;
            } else {
                error_log("❌ No se pudo mover la imagen a $rutaFinal");
            }
        } else {
            error_log("❌ Tipo de imagen no permitido: $tipo");
        }
    }

    return null;
}
?>