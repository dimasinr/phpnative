<?php
require_once './config/test.php';
$database = new db();

$username = $_GET['username'];

$result = $database->query("select * from user where username = '$username'");

$data = $result->fetch_assoc();

if(isset($_POST['edit_user'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $database->query("UPDATE user SET username = '$username', password = '$password' WHERE username = '$username'");
    header("Location: test.php");
    exit();
}

if(isset($_POST['delete_user'])){
    $database->query("delete from user where username = '$username'");
    echo "User berhasil dihapus";
    header("Location: test.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    form edit <?= $_GET['username']; ?>

    <div style="display :flex; gap: 20px;">
        <form action="" method="post">
        <input type="text" name="username" value="<?= $data['username']; ?>">
        <input type="password" name="password" value="<?= $data['password']; ?>">
        <input type="submit" name="edit_user" value="Simpan">
    </form>

    <form action="" method="post">
        <input type="submit" name="delete_user" value="Hapus">
    </form>
    </div>
    
</body>
</html>