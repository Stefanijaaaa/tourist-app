<?php
session_start();

$is_guest = false;
$username = "Guest";

if (isset($_SESSION["username"])) {
    $username = htmlspecialchars($_SESSION["username"]);
} else {
    $is_guest = true;
}


if (isset($_GET["item"])) {
    $isLoggedIn = isset($_SESSION['username']);

    switch ($_GET["item"]) {
        case "sightseeing":
            header("Location: sightseeing.php");
            break;
        case "cafes-bars":
            header("Location: cafes-bars.php");
            break;
        case "experiences":
            header("Location: experiences.php");
            break;
        case "restaurants":
            header("Location: page2.php"); 
            break;
        case "settings":
            if ($isLoggedIn) {
                header("Location: settings.php");
            } else {
                header("Location: login.php");
            }
            break;
        default:
            header("Location: page1.php");
            break;
    }
    exit();
}
?>
