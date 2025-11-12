<?php
    
    include_once '../lib/conf/conection.php';

    Class MasterModel extends Connection{
        protected $db;

        public function __construct() {
            parent::__construct();
            $this->db = $this->getConnect(); // Asigna la conexión válida
        }
        public function insert($sql) {
            $result = pg_query($this->db, $sql);
            if (!$result) {
                echo "Error en la consulta: " . pg_last_error($this->db);
            }
            return $result;
        }

        public function consult($sql) {
            $result = pg_query($this->getConnect(), $sql);
            if ($result === false) {
                return array();
            }
            return pg_fetch_all($result);
        }

        public function update($sql){
            $result = pg_query($this->getConnect(), $sql);
            return $result;
        }

        public function delete($sql){
            $result = pg_query($this->getConnect(), $sql);

            return $result;
        }

        public function autoIncrement($table, $field){
            $sql = "SELECT MAX($field) FROM $table";
            $result = pg_query($this->getConnect(), $sql);

            $resp= pg_fetch_row($result);

            return $resp[0]+1;
            
        }
        public function existencia($tabla, $columna1, $valor1, $columna2 = null, $valor2 = null) {
            // Asegura comillas dobles para nombres de columnas
            $columna1 = "\"$columna1\"";

            if ($columna2 !== null && $valor2 !== null) {
                $columna2 = "\"$columna2\"";
                $sql = "SELECT 1 FROM \"$tabla\" WHERE $columna1 = $1 OR $columna2 = $2 LIMIT 1";
                $params = array($valor1, $valor2);
            } else {
                $sql = "SELECT 1 FROM \"$tabla\" WHERE $columna1 = $1 LIMIT 1";
                $params = array($valor1);
            }

            $result = pg_query_params($this->getConnect(), $sql, $params);

            return ($result && pg_num_rows($result) > 0);
        }


        public function cantidadRegistros($tabla, $condicion=null) {
            $sql="select COUNT(*) from $tabla";
            if ($condicion) {
                $sql .= " WHERE $condicion";
            }
            $result = pg_query($this->getConnect(), $sql);
            $count = pg_fetch_row($result);

            return $count[0];
        }
        public function getAll($tabla) {
            $sql="SELECT * FROM $tabla";
            $result=pg_query($this->getConnect(), $sql);

            while ($row=pg_fetch_assoc($result)) {
                $data[]=$row;
            }
            return $data;
        }

        // Nuevos métodos para manejar transacciones
        public function begin_transaction() {
            pg_query($this->getConnect(), "BEGIN");
        }

        public function commit() {
            pg_query($this->getConnect(), "COMMIT");
        }

        public function rollback() {
            pg_query($this->getConnect(), "ROLLBACK");
        }
        
        // Método para escapar cadenas y prevenir inyección SQL
        public function escape_string($string) {
            return pg_escape_string($this->getConnect(), $string);
        }
    }
?>