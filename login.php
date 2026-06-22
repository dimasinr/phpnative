<?php
session_start();
if(isset($_SESSION['username'])){
 header("Location: ./test.php");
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
    <h2><?= $_SESSION['message'] ?? '' ?></h2>
    <form action="auth/auth.php" method="post">
        <input type="text" name="username" id="username" placeholder="username">
        <input type="password" name="password" id="password" placeholder="password">
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>