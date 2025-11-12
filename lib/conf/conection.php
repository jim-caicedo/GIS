<?php
class Connection {
    private $host;
    private $user;
    private $pass;
    private $database;
    private $port;
    private $link;


    function __construct(){
        $this->setConnect();
        $this->connect();
    }
    private function setConnect(){
        require_once 'conf.php';

        $this->host = $host;
        $this->user = $user;
        $this->pass = $pass;
        $this->port = $port;
        $this->database = $database;
    }

    private function connect(){
        $conn_string = "host={$this->host} port={$this->port} dbname={$this->database} user={$this->user} password={$this->pass}";
        $this->link = pg_connect($conn_string);

        if ($this->link) {
//            echo "Conexión exitosa <br>";
            pg_set_client_encoding($this->getConnect(), "UTF8");
        } else {
            die("Error de conexión: " . pg_last_error());
        }
    }


    public function getConnect(){
        return $this->link;
    }
    public function close(){
        pg_close($this->link);
    }
}
?>