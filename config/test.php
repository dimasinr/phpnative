<?php
class db{
    private $host = 'localhost';
    private $dbname = 'ujikom';
    private $user = 'root';
    private $password = '';

    public $conn;

    function __construct(){
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        if($this->conn->connect_error){
            die("koneksi gagal : ");
        }
    }

    function query($q){
        return $this->conn->query($q);
    }

}



?>