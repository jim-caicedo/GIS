<?php
include_once "../model/admin/AdminModel.php";
class AdminController{

    public function panel(){
        if ($_SESSION['usuario']['rol'] != 1) {
            alerta("No tienes permisos para acceder a esta sección.");
            redirect("index.php"); // o donde quieras redirigir
            return;
        }
        $objeto = new AdminModel();

        $usuariosActivos = $objeto->cantidadRegistros('usuarios', 'est_id = 1');
        $usuariosInactivos = $objeto->cantidadRegistros('usuarios', 'est_id = 2');
        $danoTotal = $objeto->cantidadRegistros('solicitud_dano');
        $senalesTotal = $objeto->cantidadRegistros('solicitud_senales');
        $reductoresTotal = $objeto->cantidadRegistros('solicitud_reductores');
        $accidentesTotal = $objeto->cantidadRegistros('registro_accidentes');

        $ultimosUsuarios = $objeto->consult("SELECT usu_id, usu_pri_nombre, usu_pri_apellido, usu_correo, usu_telefono, usu_genero, est_id 
                                      FROM usuarios 
                                      ORDER BY usu_id DESC 
                                      LIMIT 5
        ");

        // este si es popocho
        $sqlSenales = "SELECT t1.sol_sen_id as id, sol_sen_fecha, sol_sen_direccion, sol_descripcion, sen_descripcion, sen_cat_descripcion, sen_hor_descripcion, est_nombre
            FROM solicitud_senales t1 
            inner join estados t2 on t1.est_id=t2.est_id 
            inner join senales t3 on t1.sen_id=t3.sen_id
            inner join senales_categoria t4 on t3.sen_cat_id=t4.sen_cat_id
            inner join senales_horientacion t5 on t3.sen_hor_id=t5.sen_hor_id
            ORDER BY sol_sen_id DESC LIMIT 5
        ";
//      este mas popocho aun
        $sqlAccidentes = "SELECT DISTINCT ON (t1.reg_acc_id) t1.reg_acc_id as idacc, t1.reg_acc_fecha, t1.reg_acc_ubicacion, 
                (t5.les_nombres || ' ' || les_apellidos) AS lesionado, t5.les_tipo_lesion, t1.reg_acc_descripcion, 
                t2.usu_id as idasu, usu_pri_nombre, usu_pri_apellido, (select count(reg_acc_id) from lesionados where reg_acc_id=t1.reg_acc_id ) as cant
                FROM registro_accidentes t1 
                JOIN usuarios t2 ON t1.usu_id = t2.usu_id 
                JOIN lesionados t5 ON t1.reg_acc_id = t5.reg_acc_id
                ORDER BY t1.reg_acc_id
        ";
//        esto va para las pestañas
        $ultimosDanos = $objeto->consult("SELECT * FROM solicitud_dano t1 inner join estados t2 on t1.est_id=t2.est_id ORDER BY sol_dan_id DESC LIMIT 5");
        $ultimasSenales = $objeto->consult($sqlSenales);
        $ultimosReductores = $objeto->consult("SELECT * FROM solicitud_reductores t1 inner join estados t2 on t1.est_id=t2.est_id ORDER BY sol_red_id DESC LIMIT 5");
        $ultimosAccidentes = $objeto->consult($sqlAccidentes);

        include '../view/admin/PanelAdminView.php';
        $objeto->close();
    }

    public function asignarRol(){
        if ($_SESSION['usuario']['rol'] != 1) {
            alerta("No tienes permisos para acceder a esta sección.");
            redirect("index.php");
            return;
        }
        $objeto = new AdminModel();
        $sql = "select usu_id, (usu_pri_nombre||' '||usu_seg_nombre||' '||usu_pri_apellido||' '||usu_seg_apellido) as usuarios
        from usuarios where est_id=1 and rol_id!=1";
        $usuarios = $objeto->consult($sql);

        $sqlRoles = "select * from roles where rol_id!=1";
        $roles = $objeto->consult($sqlRoles);

        include '../view/admin/AsignarRolView.php';
        $objeto->close();
    }

    public function postAsignarRol()
    {
        $objeto = new AdminModel();
        $cadena = $_POST['id'];
        $rol = $_POST['rol'];

        $posEspacio = strpos($cadena, ' ');
        $id = substr($cadena, 0, $posEspacio);

        $sql = "update usuarios set rol_id='$rol' where usu_id='$id'";
        if ($objeto->update($sql)) {
            alerta("Rol ajustado con exito");
        } else {
            alerta("Error al asignar el rol");
        }
        $objeto->close();
        redirect(getUrl("admin", "admin", "panel"));
    }

}