<?php
include_once "../model/reportes/ReportesModel.php";

class ReportesController {
    public function generar() {
        if ($_SESSION['usuario']['rol'] != 1 && $_SESSION['usuario']['rol'] != 3) {
            // Si el rol no es 1 (administrador) o 2 (funcionario), redirigir a la página de inicio
            alerta("No tienes permisos para acceder a esta sección.");
            redirect("index.php");
            return;
        }
        $objeto= new ReportesModel();
        $sql="select * from estados where est_id not in(1,2)";
        $estados=$objeto->consult($sql);
        include_once "../view/admin/ReportesAdminView.php";
        $objeto->close();
    }
    public function buscar(){
        if ($_SESSION['usuario']['rol'] != 1 && $_SESSION['usuario']['rol'] != 3) {
            alerta("No tienes permisos para acceder a esta sección.");
            redirect("index.php");
            return;
        }

        $tabla=$_REQUEST['solicitud'];
        $desde=$_REQUEST['desde'];
        $hasta=$_REQUEST['hasta'];
        $estado=isset($_REQUEST['estado'])?$_REQUEST['estado']:'';

        $objeto= new ReportesModel();

        if($tabla=="dano"){
            $fecha="dan";
        }elseif ($tabla=="reductores")
            $fecha="red";
        elseif ($tabla=="senales"){
            $fecha="sen";
        }

        $sqlSolicitud = "select sol_" . $fecha . "_id as id, 
            sol_descripcion, sol_" . $fecha . "_fecha as fecha,
            sol_" . $fecha . "_direccion as direccion,
            est_nombre as estado,
            usu_pri_nombre || ' ' || usu_pri_apellido AS solicitante,
            usu_correo, t2.usu_id as idusuario,
            usu_telefono
            from solicitud_" . $tabla . " t1
            inner join usuarios t2 on t1.usu_id = t2.usu_id
            inner join estados t3 on t1.est_id = t3.est_id
            where sol_" . $fecha . "_fecha BETWEEN '" . $desde . "' AND '" . $hasta . "'";

        if ($estado) {
            $sqlSolicitud .= " AND t3.est_id = " . $estado;
        }
        if (isset($sqlAccidentes)) {
//            echo "accidentes ".$sqlAccidentes;
            $datos=$objeto->consult($sqlAccidentes);
            include_once "../view/admin/partials/TablaAccidenteView.php";
        }elseif (isset($sqlSolicitud)) {
//            echo "solicitudes ".$sqlSolicitud;
            $datos=$objeto->consult($sqlSolicitud);
            include_once "../view/admin/partials/TablaSolicitudView.php";        }
        $objeto->close();
    }

}
