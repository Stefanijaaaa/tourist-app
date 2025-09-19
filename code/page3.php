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
    <link rel="stylesheet" href="page3.css">
    <title>Page 3</title>
</head>
<body>
    <div class="content-container">
        <div class="header-flex-container">
            <div id="back-button"><a href="page2.php">←</a></div>
            <div class="search-container">
                <input type="text" id="restaurantSearch" placeholder="Search restaurants..." autofocus />
            </div>
        </div>
        <div class="cuisine-container">
            <div class="cuisine-option"><a href="index.php">Gino</a></div>            
            <div class="cuisine-option">Bella Cucina</div>
            <div class="cuisine-option">La Dolce Vita</div>
            <div class="cuisine-option">Only Gino Works!!</div>
            <div class="cuisine-option">Il Vecchio Forno</div>
            <div class="cuisine-option">Casa di Roma</div>
            <div class="cuisine-option">Gelato Giardino</div>
            <div class="cuisine-option">Lucente Ristorante</div>
            <div class="cuisine-option">La Tavola Calda</div>
            <div class="cuisine-option"><a href="references.php" target="_blank">References</a></div>   
        </div>
    </div>    
    <script src="page3.js"></script>
</body>
</html>
