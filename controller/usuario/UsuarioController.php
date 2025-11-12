<?php
include_once "../model/Usuario/UsuarioModel.php";
class UsuarioController{
    public function obtenerTiposDocumento()
    {
        $model = new UsuarioModel();
        $tipos = $model->consult("SELECT * FROM tipo_documento");
        $model->close();
        return $tipos;
    }

    public function listarUsuarios(){
        if ($_SESSION['usuario']['rol'] != 1) {
            alerta("No tienes permisos para acceder a esta sección.");
            redirect("index.php");
            return;
        }
        $usuario = new UsuarioModel();
        $sql = "select usu_id, coalesce(usu_pri_nombre,'') || ' '|| coalesce(usu_seg_nombre,'') as nombre, coalesce(usu_pri_apellido,'')||' '||coalesce(usu_seg_apellido,'') as apellido,
            usu_correo, usu_telefono, usu_direccion, usu_correo, usu_genero, rol_nombre, est_nombre
            from usuarios
            inner join roles on usuarios.rol_id = roles.rol_id
            inner join estados on estados.est_id = usuarios.est_id
        ";
        $usuarios = $usuario->consult($sql);
        include "../view/usuario/ListarUsuarioView.php";
        $usuario->close();
    }

    public function getModal()
    {
        $objeto = new UsuarioModel();
        $sql = "select doc_id,doc_descripcion from tipo_documento";
        $tipoDocumentos = $objeto->consult($sql);
        include_once '../View/usuario/CrearUsuarioModalView.php';
        $objeto->close();
    }

    public function registrarUsuario(){
        $pri_nombre = isset($_POST['pri_nombre']) ? htmlspecialchars($_POST['pri_nombre']) : '';
        $seg_nombre = isset($_POST['seg_nombre']) ? htmlspecialchars($_POST['seg_nombre']) : '';
        $pri_apellido = isset($_POST['pri_apellido']) ? htmlspecialchars($_POST['pri_apellido']) : '';
        $seg_apellido = isset($_POST['seg_apellido']) ? htmlspecialchars($_POST['seg_apellido']) : '';
        $tipo_documento = $_POST['tipo_documento'];
        $id = htmlspecialchars($_POST['id']);
        $clave = $_POST['clave'];
        $salt = '$2a$07$' . substr(md5(uniqid()), 0, 22);
        $claveHash = crypt($clave, $salt);
        $correo = $_POST['correo'];

        // Dirección
        $d1 = isset($_POST['d1']) ? $_POST['d1'] : '';
        $d2 = isset($_POST['d2']) ? $_POST['d2'] : '';
        $d3 = isset($_POST['d3']) ? $_POST['d3'] : '';
        $d4 = isset($_POST['d4']) ? $_POST['d4'] : '';
        $d5 = isset($_POST['d5']) ? $_POST['d5'] : '';
        $d6 = isset($_POST['d6']) ? $_POST['d6'] : '';
        $d7 = isset($_POST['d7']) ? $_POST['d7'] : '';
        $direccion = $d1 . " " . $d2." ". $d3 ." ".$d4. " #" . $d5 . $d6 . "-" . $d7;

        $telefono = htmlspecialchars($_POST['telefono']);
        $genero = $_POST['genero'];

        $objeto = new UsuarioModel();

        // VALIDACIÓN DE EXISTENCIA
        if ($objeto->existencia("usuarios", "usu_id", $id, "usu_correo", $correo)) {
            alerta("Usuario ya registrado");
            $objeto->close();
            redirect("login.php");
            exit; // Detener ejecución para evitar continuar con el registro
        }
        $sql = "INSERT INTO usuarios VALUES (
        $id, '$pri_nombre', '$seg_nombre', '$pri_apellido', '$seg_apellido',
        '$correo', '$claveHash', '$telefono', '$direccion', '$genero',
        $tipo_documento, 2, 1
    )"; // 2: ciudadano, 1: activo
        $objeto->insert($sql);
        alerta("Usuario registrado");

        if (isset($_SESSION['usuario'])) {
            redirect(getUrl("usuario", "usuario", "listarUsuarios"));
        } else {
            alerta("¡Registro exitoso! Ahora puedes iniciar sesión.");
            redirect("login.php");
        }

        $objeto->close();
    }

    public function inhabilitarUsuario()
    {
        $id = $_GET['id'];
//        echo "llego ".$id;
        $objeto = new UsuarioModel();

        $estadoActual = "select est_id from usuarios where usu_id=$id";
        $estado = $objeto->consult($estadoActual);
//        1 activo, 2 inactivo
        if ($estado && count($estado) > 0) {
            $est_id_actual = $estado[0]['est_id'];
            // Cambiamos de 1 a 2 o de 2 a 1
            $nuevo_estado = ($est_id_actual == 1) ? 2 : 1;

            $sqlUpdate = "UPDATE usuarios SET est_id=$nuevo_estado WHERE usu_id=$id";
            $objeto->update($sqlUpdate);
        }
        $objeto->close();
    }

    public function editarUsuario(){
        $objeto=new UsuarioModel();
        $id=$_GET['id'];
        $sql="select * from usuarios where usu_id=$id";
        $sqlTipDoc="select doc_id,doc_descripcion from tipo_documento";
        $tipDoc=$objeto->consult($sqlTipDoc);
        $usuario=$objeto->consult($sql);

        //fragmento para obtener la direccion
        $usuarioAssoc=array();
        $usuarioAssoc=$usuario[0];
//        dd($usuarioAssoc);
        $componentesDireccion=descomponerDireccion($usuarioAssoc['usu_direccion']);
//        print_r($componentesDireccion);
        include "../View/usuario/EditarUsuarioView.php";
        $objeto->close();
    }

    public function postEditarUsuario() {
        $objeto=new UsuarioModel();
        $actualizado=false;

        // Captura y limpieza de datos
        $pri_nombre=isset($_POST['pri_nombre']) ? htmlspecialchars(trim($_POST['pri_nombre'])) : '';
        $seg_nombre=isset($_POST['seg_nombre']) ? htmlspecialchars(trim($_POST['seg_nombre'])) : '';
        $pri_apellido=isset($_POST['pri_apellido']) ? htmlspecialchars(trim($_POST['pri_apellido'])) : '';
        $seg_apellido=isset($_POST['seg_apellido']) ? htmlspecialchars(trim($_POST['seg_apellido'])) : '';
        $tipo_documento=isset($_POST['tipo_documento']) ? intval($_POST['tipo_documento']) : 0;
        $id=isset($_POST['id']) ? intval(htmlspecialchars($_POST['id'])) : 0;

        // Dirección
        $d1 = isset($_POST['d1']) ? $_POST['d1'] : '';
        $d2 = isset($_POST['d2']) ? $_POST['d2'] : '';
        $d3 = isset($_POST['d3']) ? $_POST['d3'] : '';
        $d4 = isset($_POST['d4']) ? $_POST['d4'] : '';
        $d5 = isset($_POST['d5']) ? $_POST['d5'] : '';
        $d6 = isset($_POST['d6']) ? $_POST['d6'] : '';
        $d7 = isset($_POST['d7']) ? $_POST['d7'] : '';
        $direccion = $d1 . " " . $d2." ". $d3 ." ".$d4. " #" . $d5 . $d6 . "-" . $d7;

        $telefono=isset($_POST['telefono']) ? htmlspecialchars(trim($_POST['telefono'])) : '';
        $genero=isset($_POST['genero']) ? htmlspecialchars(trim($_POST['genero'])) : '';
        $correo=isset($_POST['correo']) ? trim(strtolower($_POST['correo'])) : '';

        // Escapar todos los campos sensibles
        $pri_nombre_esc=pg_escape_string($pri_nombre);
        $seg_nombre_esc=pg_escape_string($seg_nombre);
        $pri_apellido_esc=pg_escape_string($pri_apellido);
        $seg_apellido_esc=pg_escape_string($seg_apellido);
        $telefono_esc=pg_escape_string($telefono);
        $direccion_esc=pg_escape_string($direccion);
        $genero_esc=pg_escape_string($genero);
        $correo_esc=pg_escape_string($correo);

        // 1. Verificar correo actual en la base de datos
        $sqlViejoCorreo="SELECT usu_correo FROM usuarios WHERE usu_id=$id";
        $oldCorreo=$objeto->consult($sqlViejoCorreo);

        if (empty($oldCorreo)) {
            alerta("No se encontró el usuario.");
            $objeto->close();
            exit;
        }

        $viejoCorreo=trim(strtolower($oldCorreo[0]['usu_correo']));

        // 2. Comparar correo actual con el nuevo
        if ($viejoCorreo === $correo) {
            // No cambia el correo → Actualizar otros datos
            $sql="UPDATE usuarios SET 
            usu_pri_nombre='$pri_nombre_esc',
            usu_seg_nombre='$seg_nombre_esc',
            usu_pri_apellido='$pri_apellido_esc',
            usu_seg_apellido='$seg_apellido_esc',
            usu_telefono='$telefono_esc',
            usu_direccion='$direccion_esc',
            usu_genero='$genero_esc',
            doc_id=$tipo_documento
        WHERE usu_id=$id";

            $objeto->update($sql);
            $actualizado=true;

        } else {
            // Cambió el correo → Validar si ya existe
            $sqlValidarCorreo="SELECT 1 FROM usuarios WHERE usu_id != $id AND LOWER(usu_correo)='$correo_esc'";
            $validarCorreo=$objeto->consult($sqlValidarCorreo);

            if (!empty($validarCorreo) && count($validarCorreo) > 0) {
                alerta("El correo ya se encuentra registrado.");
            } else {
                // No hay duplicado → Actualizar incluyendo el nuevo correo
                $sql="UPDATE usuarios SET 
                usu_pri_nombre='$pri_nombre_esc',
                usu_seg_nombre='$seg_nombre_esc',
                usu_pri_apellido='$pri_apellido_esc',
                usu_seg_apellido='$seg_apellido_esc',
                usu_correo='$correo_esc',
                usu_telefono='$telefono_esc',
                usu_direccion='$direccion_esc',
                usu_genero='$genero_esc',
                doc_id=$tipo_documento
            WHERE usu_id=$id";

                $objeto->update($sql);
                $actualizado=true;
            }
        }

//        alerta("Ajustes guardados");

        // 3. Mensaje de éxito
        if ($actualizado) {
            alerta("Ajustes guardados");
        }
        if ($_SESSION['usuario']['rol']==1){
            redirect(getUrl("usuario", "usuario", "listarUsuarios"));
        }elseif ($_SESSION['usuario']['rol']==2){
            redirect(getUrl("ciudadano", "ciudadano", "panel"));
        }
        $objeto->close();
    }

    public function editarClave() {
        $obj=new UsuarioModel();

        $clave1=$_POST["nueva_clave"];
        $clave2=$_POST["confirmar_clave"];
        $actualClave=$_POST["actual_clave"];
        $id=(int)$_POST["id"];

        if ($clave1 != $clave2) {
            alerta("Las nuevas contraseñas no coinciden.");
        }

        // Validamos la contraseña actual
        $sql="SELECT usu_clave FROM usuarios WHERE usu_id = $id";
        $claveBd=$obj->consult($sql);

        if (empty($claveBd)) {
            alerta("Usuario no encontrado.");
        }

        $claveHashBd=$claveBd[0]['usu_clave'];

        if (crypt($actualClave, $claveHashBd) === $claveHashBd) {
            // Clave actual correcta -> Actualizar nueva clave
            $salt = '$2a$07$' . substr(md5(uniqid()), 0, 22);
            $claveNueva = crypt($clave2, $salt);

            $sqlUpdate = "UPDATE usuarios SET usu_clave='$claveNueva' WHERE usu_id=$id";
            $obj->update($sqlUpdate);

            alerta("Contraseña cambiada con éxito.");
        } else {
            alerta("La contraseña actual no es correcta.");
        }
        $obj->close();
        // Redirigir según rol
        switch ($_SESSION['usuario']['rol']) {
            case 1: // Administrador
                redirect(getUrl('admin', 'admin', 'panel'));
                break;
            case 2: // Ciudadano
                redirect(getUrl('ciudadano', 'ciudadano', 'panel'));
                break;
            case 3: // Funcionario
                redirect(getUrl('funcionario', 'funcionario', 'panel'));
                break;
            default:
                alerta('Rol no válido.');
                redirect(getUrl('auth', 'auth', 'login'));
                break;
        }
    }

}