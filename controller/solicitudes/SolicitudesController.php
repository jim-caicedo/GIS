<?php
include_once "../model/solicitudes/SolicitudesModel.php";

class SolicitudesController {
    private $model;

    public function __construct() {
        $this->model = new SolicitudesModel(); // Instancia del modelo
    }

    public function listarAccidentes() {
        // Consulta para obtener los datos necesarios
        $sql = "SELECT reg_acc_id AS id, reg_acc_descripcion AS descripcion, 
                       reg_acc_fecha AS fecha, reg_acc_ubicacion AS direccion
                FROM registro_accidentes
                ORDER BY reg_acc_id DESC";

        // Llama al método consult del modelo para ejecutar la consulta
        $accidentes = $this->model->consult($sql);

        // Incluye la vista y pasa los datos
        include '../view/solicitudes/AccidentesView.php';
    }

    public function listarDanos() {
        // Consulta para obtener los datos necesarios
        $sql = "SELECT t1.sol_dan_id AS id, t1.sol_descripcion AS descripcion, 
                       t1.sol_dan_fecha AS fecha, t1.sol_dan_direccion AS direccion, 
                       t2.est_nombre AS estado
                FROM solicitud_dano t1
                INNER JOIN estados t2 ON t1.est_id = t2.est_id
                ORDER BY t1.sol_dan_id DESC";
    
        // Llama al método consult del modelo para ejecutar la consulta
        $ultimosDanos = $this->model->consult($sql);
    
        // Incluye la vista y pasa los datos
        include '../view/funcionario/tabs/tabDanosView.php';
    }

    public function listarReductores() {
        // Consulta para obtener los datos necesarios
        $sql = "SELECT t1.sol_red_id AS id, t1.sol_descripcion AS descripcion, 
                       t1.sol_red_fecha AS fecha, t1.sol_red_direccion AS direccion, 
                       t2.est_nombre AS estado
                FROM solicitud_reductores t1
                INNER JOIN estados t2 ON t1.est_id = t2.est_id
                ORDER BY t1.sol_red_id DESC";
    
        // Llama al método consult del modelo para ejecutar la consulta
        $ultimosReductores = $this->model->consult($sql);
    
        // Incluye la vista y pasa los datos
        include '../view/funcionario/tabs/tabRedutoresView.php';
    }

    public function listarSenales() {
        // Consulta para obtener los datos necesarios
        $sql = "SELECT t1.sol_sen_id AS id, t1.sol_descripcion, 
                       t1.sol_sen_fecha, t1.sol_sen_direccion, 
                       t2.sen_cat_descripcion, t3.sen_hor_descripcion, 
                       t4.sen_descripcion, t5.est_nombre
                FROM solicitud_senales t1
                INNER JOIN senales t4 ON t1.sen_id = t4.sen_id
                INNER JOIN senales_categoria t2 ON t4.sen_cat_id = t2.sen_cat_id
                INNER JOIN senales_horientacion t3 ON t4.sen_hor_id = t3.sen_hor_id
                INNER JOIN estados t5 ON t1.est_id = t5.est_id
                ORDER BY t1.sol_sen_id DESC";
    
        // Llama al método consult del modelo para ejecutar la consulta
        $ultimasSenales = $this->model->consult($sql);
    
        // Incluye la vista y pasa los datos
        include '../view/funcionario/tabs/tabSenalesView.php';
    }

    public function actualizarEstadoDano() {
        if (isset($_POST['id']) && isset($_POST['estado'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);

            // Consulta para actualizar el estado
            $sql = "UPDATE solicitud_dano SET est_id = $estado WHERE sol_dan_id = $id";
            $this->model->update($sql);

            // Redirige de vuelta a la lista de daños
            header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarDanos'));
            exit();
        }
    }

    public function actualizarEstadoDanoConRechazo() {
        if (isset($_POST['id']) && isset($_POST['estado']) && isset($_POST['razonRechazo'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);
            $razonRechazo = $_POST['razonRechazo'];

            // Escapar la razón de rechazo para evitar inyección SQL
            $razonRechazo = $this->model->escape_string($razonRechazo);

            // Comenzar transacción
            $this->model->begin_transaction();

            try {
                // Actualizar el estado de la solicitud
                $sql = "UPDATE solicitud_dano SET est_id = $estado WHERE sol_dan_id = $id";
                $this->model->update($sql);

                // Insertar el motivo de rechazo en la tabla de rechazos
                $sql = "INSERT INTO rechazos (rech_descripcion, solicitud_id, tipo_solicitud) 
                        VALUES ('$razonRechazo', $id, 'dano')";
                $this->model->insert($sql);

                // Confirmar la transacción
                $this->model->commit();

                // Redirige de vuelta a la lista de daños
                header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarDanos'));
                exit();
            } catch (Exception $e) {
                // Revertir la transacción en caso de error
                $this->model->rollback();
                echo "Error: " . $e->getMessage();
                exit();
            }
        }
    }

    public function actualizarEstadoSenal() {
        if (isset($_POST['id']) && isset($_POST['estado'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);

            // Consulta para actualizar el estado
            $sql = "UPDATE solicitud_senales SET est_id = $estado WHERE sol_sen_id = $id";
            $this->model->update($sql);

            // Redirige de vuelta a la lista de señales
            header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarSenales'));
            exit();
        }
    }

    public function actualizarEstadoSenalConRechazo() {
        if (isset($_POST['id']) && isset($_POST['estado']) && isset($_POST['razonRechazo'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);
            $razonRechazo = $_POST['razonRechazo'];

            // Escapar la razón de rechazo para evitar inyección SQL
            $razonRechazo = $this->model->escape_string($razonRechazo);

            // Comenzar transacción
            $this->model->begin_transaction();

            try {
                // Actualizar el estado de la solicitud
                $sql = "UPDATE solicitud_senales SET est_id = $estado WHERE sol_sen_id = $id";
                $this->model->update($sql);

                // Insertar el motivo de rechazo en la tabla de rechazos
                $sql = "INSERT INTO rechazos (rech_descripcion, solicitud_id, tipo_solicitud) 
                        VALUES ('$razonRechazo', $id, 'senal')";
                $this->model->insert($sql);

                // Confirmar la transacción
                $this->model->commit();

                // Redirige de vuelta a la lista de señales
                header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarSenales'));
                exit();
            } catch (Exception $e) {
                // Revertir la transacción en caso de error
                $this->model->rollback();
                echo "Error: " . $e->getMessage();
                exit();
            }
        }
    }

    public function actualizarEstadoReductor() {
        if (isset($_POST['id']) && isset($_POST['estado'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);

            // Consulta para actualizar el estado
            $sql = "UPDATE solicitud_reductores SET est_id = $estado WHERE sol_red_id = $id";
            $this->model->update($sql);

            // Redirige de vuelta a la lista de reductores
            header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarReductores'));
            exit();
        }
    }

    public function actualizarEstadoReductorConRechazo() {
        if (isset($_POST['id']) && isset($_POST['estado']) && isset($_POST['razonRechazo'])) {
            $id = intval($_POST['id']);
            $estado = intval($_POST['estado']);
            $razonRechazo = $_POST['razonRechazo'];

            // Escapar la razón de rechazo para evitar inyección SQL
            $razonRechazo = $this->model->escape_string($razonRechazo);

            // Comenzar transacción
            $this->model->begin_transaction();

            try {
                // Actualizar el estado de la solicitud
                $sql = "UPDATE solicitud_reductores SET est_id = $estado WHERE sol_red_id = $id";
                $this->model->update($sql);

                // Insertar el motivo de rechazo en la tabla de rechazos
                $sql = "INSERT INTO rechazos (rech_descripcion, solicitud_id, tipo_solicitud) 
                        VALUES ('$razonRechazo', $id, 'reductor')";
                $this->model->insert($sql);

                // Confirmar la transacción
                $this->model->commit();

                // Redirige de vuelta a la lista de reductores
                header("Location: " . getUrl('solicitudes', 'solicitudes', 'listarReductores'));
                exit();
            } catch (Exception $e) {
                // Revertir la transacción en caso de error
                $this->model->rollback();
                echo "Error: " . $e->getMessage();
                exit();
            }
        }
    }
}