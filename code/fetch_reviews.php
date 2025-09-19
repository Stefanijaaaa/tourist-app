<?php
require_once 'DBInit.php';

try {
    $pdo = DBInit::getInstance();
    $stmt = $pdo->query("SELECT reviews.review_text, users.username, reviews.created_at 
                         FROM reviews 
                         JOIN users ON reviews.user_id = users.id 
                         ORDER BY reviews.created_at DESC");
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($reviews);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
