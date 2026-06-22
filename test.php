<?php
require_once './config/test.php';

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$db = new db();

$result = $db->query("SELECT * from user");

if (isset($_POST['create_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db->query("INSERT INTO user (username, password) VALUES ('$username', '$password')");

    echo "User berhasil ditambahkan";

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
<style>
    .mt-3{
        margin-top: 30px
    }
</style>
<body>
    <a href="login.php">Login</a>
    <br>
    <form action="./auth/auth.php" method="post">
        <input type="submit" value="logout" name="logout">
    </form>
    <h1>User</h1>
    <button>
        <form action="" method="post">
            <input type="text" name="username" id="username" placeholder="Username">
            <input type="password" name="password" id="password" placeholder="Password">
            <input type="submit" name="create_user" value="Create User">
        </form>
    </button>
    <table border="1" class="mt-3">
        <thead>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['username']; ?></td>
                <td><?= $row['password']; ?></td>
                <td>
                    <a href="edit.php?username=<?= $row['username']; ?>">Edit</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>