<?php
require_once 'DBInit.php';

session_start();

$isLoggedIn = isset($_SESSION['username']);

try {
    $pdo = DBInit::getInstance();
    $stmt = $pdo->query("SELECT photos.*, users.username FROM photos JOIN users ON photos.user_id = users.id ORDER BY uploaded_at DESC");
    $photos = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT reviews.*, users.username, reviews.created_at FROM reviews JOIN users ON reviews.user_id = users.id ORDER BY created_at DESC");
    $reviews = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="page4.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <title>Index</title>
    <style>
        #map {
            width: 100%;
            height: 400px;
        }
    </style>
</head>
<body>
    <form method="POST" action="page3.php" style="position: absolute; top: 20px; left: 20px;">
        <button type="submit" class="back-button">&#8592;</button>
    </form>
    <div class="container">
        <div class="item item-1">Gino</div>
        <div class="item item-2">
            <span style="font-size:200%;color:yellow;">&starf;</span>
            <span style="font-size:200%;color:yellow;">&starf;</span>
            <span style="font-size:200%;color:yellow;">&starf;</span>
            <span style="font-size:200%;color:yellow;">&starf;</span>
            <span style="font-size:200%;color:yellow;">&starf;</span>
        </div>
        
        <div class="items-wrapper">
            <?php if ($isLoggedIn): ?>
                <label for="imageUpload" class="image-upload-label">
                    <span class="plus-icon">+</span>
                </label>
                <input type="file" id="imageUpload" class="image-upload" accept="image/*" multiple>
                <form action="upload_delete.php" method="post" enctype="multipart/form-data" style="display: none;">
                    <input type="file" name="image" required>
                    <button type="submit">Upload Photo</button>
                </form>
            <?php endif; ?>
            <div class="image-gallery">
                <?php foreach ($photos as $row): ?>
                    <div class="photo">
                        <img src="<?= htmlspecialchars($row['file_path']) ?>" alt="Photo">
                        <p>Uploaded by <?= htmlspecialchars($row['username']) ?></p>
                        <?php if ($isLoggedIn): ?>
                            <form action="upload_delete.php" method="post">
                                <input type="hidden" name="delete_photo_id" value="<?= $row['id'] ?>">
                                <button type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="reviews-container">
            <div class="reviews-display" id="reviewsDisplay">
                <?php foreach ($reviews as $review): ?>
                    <div class="review">
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($isLoggedIn): ?>
                <form id="reviewForm" action="upload_delete.php" method="post">
                    <textarea id="reviewText" name="review_text" placeholder="Write a review..." required></textarea>
                    <button type="submit">Submit Review</button>
                </form>
            <?php endif; ?>
        </div>
        
        <div id="distance-info"></div>
        <div id="map"></div>
        <div id="item-4">.</div>
    </div>
    
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="page4.js"></script>
</body>
</html>