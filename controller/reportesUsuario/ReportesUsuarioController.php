<?php
include_once "../model/reportes/ReportesModel.php";

class ReportesUsuarioController{
//PQRS
    public function crearPqrs(){
        $obj=new ReportesModel();
        $sql="select * from tipo_pqrs";
        $tipos=$obj->consult($sql);
        include_once "../view/reportes/SolicitudPqrsView.php";
        $obj->close();
    }
    public function registrarPQRS(){
        $usu_id=htmlspecialchars($_POST["usuid"]);
        $tip_pqrs_id=htmlspecialchars($_POST["tip_pqrs_id"]);
        $pqrs_descripcion=htmlspecialchars($_POST["pqrs_descripcion"]);
        $obj=new ReportesModel();
        //estado 3 es pendiente
        $sql="insert into pqrs (pqrs_descripcion,tip_pqrs_id,est_id,usu_id) values ('$pqrs_descripcion','$tip_pqrs_id',3,'$usu_id')";
        if($obj->insert($sql)){
            alerta("Petición realizada correctamente");
        }else{
            alerta("Problemas de registro");
        }
        $obj->close();
        // Redirigir según el rol del usuario
        $rol = $_SESSION['usuario']['rol']; // Asumiendo que el rol está almacenado en la sesión
        switch ($rol) {
            case 1: // Administrador
                redirect(getUrl("administrador", "administrador", "panel"));
                break;
            case 2: // Ciudadano
                redirect(getUrl("ciudadano", "ciudadano", "panel"));
                break;
            case 3: // Funcionario
                redirect(getUrl("funcionario", "funcionario", "panel"));
                break;
            default: // Rol desconocido
                redirect(getUrl("home", "home", "index")); // Redirigir a una página genérica
                break;
        }
    }
//PQRS

//accidentes
    public function crearReporteAccidente(){
        $obj=new ReportesModel();
        $sqlTipoChoque="SELECT d.det_tip_cho_id, d.det_tip_cho_descripcion, t.tip_cho_descripcion
            FROM detalle_tipo_choque d 
            JOIN tipo_choque t ON d.tip_cho_id = t.tip_cho_id
            ORDER BY t.tip_cho_descripcion, d.det_tip_cho_descripcion
        ";
        $tipoChoque=$obj->consult($sqlTipoChoque);

        // Agrupar por tip_cho_descripcion
        $agrupado=array();
        foreach ($tipoChoque as $row) {
            $grupo=$row['tip_cho_descripcion'];
            if (!isset($agrupado[$grupo])) {
                $agrupado[$grupo]=array();
            }
            $agrupado[$grupo][]=$row;
        }
        include_once "../view/reportes/ReporteAccidenteView.php";
        $obj->close();
    }

    public function registrarReporteAccidente(){
        $obj=new ReportesModel();

        $id=$_POST["id"];
        // Dirección
        $d1 = isset($_POST['d1']) ? $_POST['d1'] : '';
        $d2 = isset($_POST['d2']) ? $_POST['d2'] : '';
        $d3 = isset($_POST['d3']) ? $_POST['d3'] : '';
        $d4 = isset($_POST['d4']) ? $_POST['d4'] : '';
        $d5 = isset($_POST['d5']) ? $_POST['d5'] : '';
        $d6 = isset($_POST['d6']) ? $_POST['d6'] : '';
        $d7 = isset($_POST['d7']) ? $_POST['d7'] : '';
        $direccion = $d1 . " " . $d2." ". $d3 ." ".$d4. " #" . $d5 . $d6 . "-" . $d7;
        $descripcion=$_POST["reg_acc_descripcion"];
        $fecha=$_POST['reg_acc_fecha'];
        $lesionados=($_POST['reg_acc_lesionados'] === 'true') ? 'true' : 'false';
        $tip_cho_id=$_POST['detalles_choque'];
        $xx=$_POST['longitud'];
        $yy=$_POST['latitud'];
        $usuario_id=$_SESSION['usuario']['id'];

        //para imagenes
        $nombreArchivo=subirImagen('reg_acc_imagen');

        $sql = "INSERT INTO registro_accidentes (
            reg_acc_ubicacion,
            reg_acc_fecha,
            reg_acc_lesionados,
            reg_acc_descripcion,
            reg_acc_imagen,
            usu_id,
            geom
            ) VALUES (
            '$direccion',
            '$fecha',
            $lesionados,
            '$descripcion',
            " . ($nombreArchivo ? "'$nombreArchivo'" : "NULL") . ",
            $usuario_id,
            ST_SetSRID(ST_MakePoint($xx, $yy), 4326)
        )";
        // $obj->insert($sql);
        if ($obj->insert($sql)) {
            alerta("Registro enviado con éxito.");
        } else {
            alerta("Error al enviar el registro.");
        }

        //traemos el ultimo id de la tabla registro_accidentes que acabamos de insertar
        $sqlUltimoRegistro="SELECT currval(pg_get_serial_sequence('registro_accidentes','reg_acc_id'));";
        $ultimoRegistroArr=$obj->consult($sqlUltimoRegistro);
        $reg_acc_id=$ultimoRegistroArr[0]['currval'];

        //insertamos en accidente_choque_detalle
        "accidente_choque_detalle". $sqlDetalle="INSERT INTO accidente_choque_detalle (reg_acc_id, det_tip_cho_id) VALUES ($reg_acc_id, $tip_cho_id)";
        $obj->insert($sqlDetalle);

        //////////////////////////por si llegan lesionados//////////////////////////////
        if ($_POST['reg_acc_lesionados'] === 'true' && isset($_POST['les_nombres'])) {
            $nombres=$_POST['les_nombres'];
            $apellidos=$_POST['les_apellidos'];
            $tipos=$_POST['les_tipo_lesion'];

            for ($i=0; $i < count($nombres); $i++) {
                $nom=$nombres[$i];
                $ape=$apellidos[$i];
                $tipo=$tipos[$i];

                "Lesionados". $sqlLes="INSERT INTO lesionados (les_nombres, les_apellidos, les_tipo_lesion, reg_acc_id)
                   VALUES ('$nom', '$ape', '$tipo', $reg_acc_id)";
                $obj->insert($sqlLes);
            }
        }
        $rol = $_SESSION['usuario']['rol']; // Asumiendo que el rol está almacenado en la sesión
        switch ($rol) {
            case 1: // Administrador
                redirect(getUrl("administrador", "administrador", "panel"));
                break;
            case 2: // Ciudadano
                redirect(getUrl("ciudadano", "ciudadano", "panel"));
                break;
            case 3: // Funcionario
                redirect(getUrl("funcionario", "funcionario", "panel"));
                break;
            default: // Rol desconocido
                redirect(getUrl("home", "home", "index")); // Redirigir a una página genérica
                break;
        }
        $obj->close();
    }
//accidentes

//reductores
    public function crearSolicitudReductor(){
        $obj=new ReportesModel();
        $sql="select * from reductores";
        $reductores=$obj->consult($sql);
        include_once "../view/reportes/SolicitudReductoresView.php";
        $obj->close();
    }

    public function registrarSolicitudReductor(){
        $obj=new ReportesModel();

        $id=$_POST["id"];
        // Dirección
        $d1 = isset($_POST['d1']) ? $_POST['d1'] : '';
        $d2 = isset($_POST['d2']) ? $_POST['d2'] : '';
        $d3 = isset($_POST['d3']) ? $_POST['d3'] : '';
        $d4 = isset($_POST['d4']) ? $_POST['d4'] : '';
        $d5 = isset($_POST['d5']) ? $_POST['d5'] : '';
        $d6 = isset($_POST['d6']) ? $_POST['d6'] : '';
        $d7 = isset($_POST['d7']) ? $_POST['d7'] : '';
        $direccion = $d1 . " " . $d2." ". $d3 ." ".$d4. " #" . $d5 . $d6 . "-" . $d7;
        $red_id=$_POST["red_id"];
        $sol_descripcion=$_POST["sol_descripcion"];
        //imagen que llega por post sol_red_imagen
        $xx=$_POST['longitud'];
        $yy=$_POST['latitud'];
        $usuario_id=$_SESSION['usuario']['id'];
        $nombreArchivo=subirImagen('sol_red_imagen');

        //estado=4 en revision
        $sql="INSERT INTO solicitud_reductores (est_id,red_id,sol_descripcion,sol_red_direccion,sol_red_imagen,usu_id,geom) 
            values(4,$red_id,'$sol_descripcion','$direccion','$nombreArchivo',$usuario_id,ST_SetSRID(ST_MakePoint($xx, $yy), 4326)                                          
        )";
        if($obj->insert($sql)){
            alerta("Solicitud cargada con exito");
        }else{
            alerta("Error al cargar solicitud");
        }
        $obj->close();

        // Redirigir según el rol del usuario
        $rol = $_SESSION['usuario']['rol']; // Asumiendo que el rol está almacenado en la sesión
        switch ($rol) {
            case 1: // Administrador
                redirect(getUrl("administrador", "administrador", "panel"));
                break;
            case 2: // Ciudadano
                redirect(getUrl("ciudadano", "ciudadano", "panel"));
                break;
            case 3: // Funcionario
                redirect(getUrl("funcionario", "funcionario", "panel"));
                break;
            default: // Rol desconocido
                redirect(getUrl("home", "home", "index")); // Redirigir a una página genérica
                break;
        }
    }
//reductores

//señales
    public function crearSolicitudSenal(){
        $obj=new ReportesModel();
        $sql="select * from senales_horientacion
        ";
        $senales=$obj->consult($sql);
        include_once "../view/reportes/SolicitudSenalesView.php";
        $obj->close();
    }

    public function listarSenales(){
        $obj=new ReportesModel();
        $idSenal=$_POST["id"];
        $sql="select sen_id, sen_descripcion from senales where sen_hor_id=$idSenal order by sen_descripcion asc";
        $senales=$obj->consult($sql);
        echo "<option>Señales...</option>";
        foreach ($senales as $s) {
            echo "<option value='".$s['sen_id']."'>".$s['sen_descripcion']."</option>";
        }
    }

    public function registrarSolicitudSenal(){
        $obj=new ReportesModel();

        $id=$_POST["id"];
        // Dirección
        $d1 = isset($_POST['d1']) ? $_POST['d1'] : '';
        $d2 = isset($_POST['d2']) ? $_POST['d2'] : '';
        $d3 = isset($_POST['d3']) ? $_POST['d3'] : '';
        $d4 = isset($_POST['d4']) ? $_POST['d4'] : '';
        $d5 = isset($_POST['d5']) ? $_POST['d5'] : '';
        $d6 = isset($_POST['d6']) ? $_POST['d6'] : '';
        $d7 = isset($_POST['d7']) ? $_POST['d7'] : '';
        $direccion = $d1 . " " . $d2." ". $d3 ." ".$d4. " #" . $d5 . $d6 . "-" . $d7;
        $sen_id=$_POST["sen_id"];
        $sol_descripcion=$_POST["sol_descripcion"];
        //por post llegaria sol_sen_imagen para imagen
        $usuario_id=$_SESSION['usuario']['id'];
        $nombreArchivo=subirImagen('sol_sen_imagen');
        $xx=$_POST['longitud'];
        $yy=$_POST['latitud'];

        //estado=4 en revision
        $sql="insert into solicitud_senales (sol_descripcion,sol_sen_direccion,sol_sen_imagen,sen_id,usu_id,est_id,geom) values 
            ('$sol_descripcion','$direccion','$nombreArchivo',$sen_id,$usuario_id,4,ST_SetSRID(ST_MakePoint($xx, $yy), 4326))
        ";
        if($obj->insert($sql)){
            alerta("Solicitud cargada con exito");
        }else{
            alerta("Error al cargar solicitud");
        }
        $obj->close();

        // Redirigir según el rol del usuario
        $rol = $_SESSION['usuario']['rol']; // Asumiendo que el rol está almacenado en la sesión
        switch ($rol) {
            case 1: // Administrador
                redirect(getUrl("administrador", "administrador", "panel"));
                break;
            case 2: // Ciudadano
                redirect(getUrl("ciudadano", "ciudadano", "panel"));
                break;
            case 3: // Funcionario
                redirect(getUrl("funcionario", "funcionario", "panel"));
                break;
            default: // Rol desconocido
                redirect(getUrl("home", "home", "index")); // Redirigir a una página genérica
                break;
        }
    }
//señales

}
