<?php
include_once "../model/Usuario/UsuarioModel.php";

class CiudadanoController{
    public function panel(){
        include_once "../view/ciudadano/PanelCiudadanoView.php";
    }
    //mis solicitudes//
    public function misSolicitudes() {
        $obj = new UsuarioModel();

        $usu_id = $_SESSION['usuario']['id'];

        // Tablas
        $pqrs = "pqrs";
        $senales = "solicitud_senales";
        $reductores = "solicitud_reductores";

        $sql1="SELECT t1.*, ST_X(t1.geom) AS longitud, ST_Y(t1.geom) AS latitud,est_nombre FROM ";
        $sql2=" t1 
              INNER JOIN estados t2 ON t1.est_id=t2.est_id
              INNER JOIN usuarios t3 ON t1.usu_id=t3.usu_id
              WHERE t3.usu_id=" . intval($usu_id);

        // PQRS que mp toene geom
        $sqlPQRS = "SELECT t1.*, t2.est_nombre, tip_pqrs_descripcion FROM pqrs t1
                INNER JOIN estados t2 ON t1.est_id = t2.est_id
                INNER JOIN usuarios t3 ON t1.usu_id = t3.usu_id
				inner join tipo_pqrs t4 on t1.tip_pqrs_id=t4.tip_pqrs_id
                WHERE t3.usu_id = " . intval($usu_id);

        // Consultas con campos geoespaciales
        $estadoPqrs=$obj->consult($sqlPQRS);
        $estadoReductores=$obj->consult($sql1 . $reductores . $sql2);
        $estadoSenales=$obj->consult($sql1 . $senales . $sql2);

        include_once "../view/ciudadano/partials/SolicitudesView.php";
        $obj->close();
    }

//mis solicitudes//


}