<?php
require_once 'DBInit.php';

try {
    $pdo = DBInit::getInstance();
    $stmt = $pdo->query("SELECT * FROM photos ORDER BY uploaded_at DESC");
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($photos);
} catch (PDOException $e) {
    echo json_encode([]);
}
?>
