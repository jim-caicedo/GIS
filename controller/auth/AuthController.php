<?php
include_once '../model/Auth/AuthModel.php';
//header('Content-Type: text/html; charset=utf-8');
class AuthController {
    public function validarAcceso() {
        if (!isset($_SESSION)) {
            session_start();
        }

        $nuip = $_POST['usuario'];
        $clave = $_POST['clave'];
        $obj = new AuthModel();

        $sql = "SELECT * FROM usuarios 
            INNER JOIN roles ON usuarios.rol_id = roles.rol_id
            WHERE usu_id = $1 AND est_id = 1
        ";

        $consulta = $obj->consultParams($sql, array($nuip));

        if ($consulta && pg_num_rows($consulta) > 0) {
            $row = pg_fetch_assoc($consulta);

            // Validación con crypt
            if (crypt($clave, $row['usu_clave']) === $row['usu_clave']) {
                $_SESSION['usuario'] = array(
                    'id' => $row['usu_id'],
                    'nombre' => $row['usu_pri_nombre'],
                    'apellido' => $row['usu_pri_apellido'],
                    'rol' => $row['rol_id'],
                    'rol_nombre' => $row['rol_nombre'],
                    'genero'=> $row['usu_genero'],
                );

                alerta("Bienvenido");
                redirect("index.php");

            } else {
                alerta("Credenciales incorrectas");
                $_SESSION['error'][] = "Contraseña incorrecta";
                redirect("login.php");
            }

        } else {
            alerta("No se encuentra registrado");
            $_SESSION['error'][] = "Usuario no encontrado o inactivo";
            redirect("login.php");
        }
    }

    public function cerrarSesion() {
        if (!isset($_SESSION)) {
            session_start();
        }
        session_unset();
        session_destroy();
        redirect("login.php");
        exit;
    }

    public function crearCuenta(){
        $objeto=new AuthModel();
        $sql="select doc_id,doc_descripcion from tipo_documento";
        $tipoDocumentos=$objeto->consult($sql);
        include_once '../View/usuario/CrearNuevoView.php';
        $objeto->close();
    }

    public function solicitarRecuperacion() {
        $correo = $_POST['correo'];
        $modelo = new AuthModel();
        $sql="select usu_correo from usuarios where usu_correo='$correo'";
        $datos=$modelo->consult($sql);

        if ($datos) {
            // Generar token aleatorio para PHP 5.2
            $token = '';
            for ($i = 0; $i < 32; $i++) {
                $token .= dechex(mt_rand(0, 15));
            }

            setcookie("token_recuperacion", $token, time() + 3600, "/");

            // Guardar en archivo tipo .txt
            $contenido = "usuario=" . $datos['usu_id'] . "\ntoken=$token\ncorreo=$correo\nexpira=" . date("Y-m-d H:i:s", strtotime("+1 hour"));
            file_put_contents('../resources/uploads/token_' . $datos['usu_id'] . '.txt', $contenido);

            // Redirige al formulario de ingreso del token
            header("Location: restablecerPassword.php?correo=" . urlencode($correo));
            exit;
        } else {
            alerta("Correo no encontrado");
            redirect("login.php");
        }
        $modelo->close();
    }

    public function restablecerConToken() {
        $correo = $_POST['correo'];
        $tokenIngresado = $_POST['token'];
        $nueva = $_POST['nueva'];
        $confirmar = $_POST['confirmar'];

        if ($nueva !== $confirmar) {
            echo "Las contraseñas no coinciden.";
            return;
        }

        // Buscar archivo que coincida con el correo
        $archivos = glob('../resources/uploads/token_*.txt');
        $usuarioId = null;

        foreach ($archivos as $archivo) {
            $lineas = file($archivo, FILE_IGNORE_NEW_LINES);
            $datos = array();
            foreach ($lineas as $linea) {
                list($clave, $valor) = explode('=', $linea);
                $datos[$clave] = $valor;
            }

            if ($datos['correo'] == $correo && $datos['token'] == $tokenIngresado) {
                $usuarioId = $datos['usuario'];
                break;
            }
        }

        if ($usuarioId === null) {
            alerta("Token incorrecto o no coincide con el correo");
            redirect("login.php");
            return;
        }


        $salt='$2a$07$' . substr(md5(uniqid()), 0, 22);
        $claveHash=crypt($nueva, $salt);

        $modelo = new AuthModel();
        $sql="update usuarios set usu_clave='$claveHash' where usu_correo='$correo'";
        $modelo->consult($sql);
        $modelo->close();
        setcookie("token_recuperacion", "", time() - 3600, "/");
        echo "Contraseña actualizada correctamente.";

        redirect("login.php");
    }

}
