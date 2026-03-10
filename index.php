<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTP</title>
</head>

<body>
    <h1>FTP</h1>
    <form method="post" action="ftp.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" ><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" ><br><br>
        <input type="submit" value="Iniciar Sesión">
    </form>
</body>

</html>