<?php
class db{
    private $hostname = 'localhost';
    private $dbname = 'ujikom';
    private $user = 'root';
    private $password = '';

    public $conn;

    function __construct(){
        $this->conn = new mysqli($this->hostname, $this->user, $this->password, $this->dbname);
        return $this->conn;
    }

    function query($q){
        return $this->conn->query($q);
    }

}


?>