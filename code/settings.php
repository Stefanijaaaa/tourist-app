<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login-form.php");
    exit();
}

$username = htmlspecialchars($_SESSION["username"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="settings.css">
</head>
<body>
    <div class="container">
        <h1>Settings</h1>

        <div class="form-group">
            <label for="mode">Light Mode/Dark Mode</label>
            <select id="mode">
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>
        </div>

        <div class="form-group">
            <label for="language">Language</label>
            <select id="language">
                <option value="en">English</option>
                <option value="sl">Slovenian</option>
            </select>
        </div>

        <form action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>