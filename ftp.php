<?php

session_start();


if(!empty($_POST['username']) && !empty($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $_SESSION['username'] = $username;
    $_SESSION['password'] = $password;
}else{
    header("Location: index.php");
    echo "Introduce un usuario y contraseña para conectarte al FTP." . PHP_EOL;
}

?>