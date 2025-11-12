<?php
    include_once '../model/MasterModel.php';
    class AuthModel extends MasterModel{
        public function consultParams($sql, $params) {
            return pg_query_params($this->db, $sql, $params); // usando la conexión desde MasterModel
        }
    }
?>