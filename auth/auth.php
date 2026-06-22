<?php
session_start();
require_once '../config/test.php';
$database = new db();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $database->query("SELECT * FROM user WHERE username = '$username' AND password = '$password'");

    if($result->num_rows > 0){
        echo "Login berhasil";
        $res = $result->fetch_assoc();
        $_SESSION['username'] = $res['username'];
        header("Location: ../test.php");
        exit();
    }else{
        header("Location: ../login.php");
        $_SESSION['message'] = "login gagal";
    }
}

if(isset($_POST['logout'])){
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}


    
?>