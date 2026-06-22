<?php
class db{
    private $user = 'root';
    private $hostname = 'localhost';
    private $dbname = 'ujikom';
    private $password = '';

    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->hostname, $this->user, $this->password, $this->dbname);
        if($this->conn->connect_error) {
            die("connectfion failed ");
        }
    }

    public function query($query){
        return $this->conn->query($query);
    }

    public function prepare($sql){
        return $this->conn->prepare;
    }
}
?>

