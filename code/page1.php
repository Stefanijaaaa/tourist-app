<?php
session_start();

$is_guest = false;
$username = "Guest";

if (isset($_SESSION["username"])) {
    $username = htmlspecialchars($_SESSION["username"]);
} else {
    $is_guest = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page 1</title>
    <link rel="stylesheet" href="page1.css">
</head>
<body>
    <div class="content-container">
        <div class="menu-container">
            <div class="col-1">
                <h1 class="menu-title">WELCOME, <?= $username ?>!</h1>
            </div>
            <div class="col-2">   
                <div class="menu-item"><a href="menu-handler.php?item=sightseeing">sightseeing</a></div>
                <div class="menu-item"><a href="menu-handler.php?item=cafes-bars">cafés & bars</a></div>
                <div class="menu-item"><a href="menu-handler.php?item=restaurants">restaurants</a></div>
                <div class="menu-item"><a href="menu-handler.php?item=experiences">experiences</a></div>
                <div class="menu-item"><a href="menu-handler.php?item=settings">settings</a></div>
            </div>
            <div class="col-3">
                <div class="introduction">introduction</div>
                <div class="additional-content">
                    <p>Container</p>
                </div>
            </div>
        </div>
    </div>
    <script src="homework1.js"></script>
</body>
</html>

