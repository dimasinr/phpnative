<?php
require_once './config/config.php';

$database = new db();
$conn = $database->conn;
$message = "";

if (isset($_POST['create_user'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    try {

        $result = $database->query(
            "INSERT INTO `user` (`username`, `password`) 
             VALUES ('$username', '$password')"
        );

        if ($result) {
            $message = "User berhasil ditambahkan";
            header("Location: index.php");
            exit();
        } else {
            $message = "Gagal menambahkan user";
        }

    } catch (Throwable $th) {
        $message = $th->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
</head>
<body>

    <h1>Create User</h1>

    <form action="" method="post">
        <label>Username</label>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label>
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="create_user" value="Create User">
    </form>

    <br>
    <span>Pesan: <?= $message ?></span>

</body>
</html>