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
    <title>Page 2</title>
    <link rel="stylesheet" href="page2.css">
</head>
<body>
    <div class="content-container">
        <div class="header-flex-container">
            <div id="back-button"><a href="page1.php">←</a></div>
            <div class="search-container">
                <input type="text" placeholder="What type of cuisine?">
            </div>
        </div>
        <div class="cuisine-container">
            <div class="cuisine-option">traditional</div>
            <div class="cuisine-option"><a href="page3.php">italian</a></div>
            <div class="cuisine-option">mexican</div>
            <div class="cuisine-option">chinese</div>
        </div>
    </div>
    <script src="page2.js"></script>
</body>
</html>