<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTP</title>
</head>
<body>
    <h1>FTP</h1>
    <form action="ftp.php" method="post">
        <label for="host">Host:</label>
        <input type="text" id="host" name="host" required><br><br>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Connect">
    </form>
</body>
</html>