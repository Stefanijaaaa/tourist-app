<?php
require_once 'DBInit.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = DBInit::getInstance();

    // Ensure the user is logged in
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }

    $userId = $_SESSION['user_id']; // Use the logged-in user's ID

    // Handle photo upload
    if (isset($_FILES['image'])) {
        $uploadDir = '../uploads/';

        // Ensure the upload directory exists
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                $errorMessage = 'Failed to create upload directory.';
                header("Location: index.php?upload=error&message=" . urlencode($errorMessage));
                exit();
            }
        }

        // Generate a unique name for the uploaded file
        $uniqueName = uniqid() . '-' . basename($_FILES['image']['name']);
        $uploadFile = $uploadDir . $uniqueName;

        // Check if the file was uploaded without errors
        if ($_FILES['image']['error'] != UPLOAD_ERR_OK) {
            $errorMessage = 'Error uploading file: ' . $_FILES['image']['error'];
            header("Location: index.php?upload=error&message=" . urlencode($errorMessage));
            exit();
        }

        // Attempt to move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO photos (user_id, file_path) VALUES (?, ?)");
                $stmt->execute([$userId, $uploadFile]);
                header("Location: index.php?upload=success");
                exit();
            } catch (PDOException $e) {
                $errorMessage = 'Database error: ' . $e->getMessage();
                header("Location: index.php?upload=error&message=" . urlencode($errorMessage));
                exit();
            }
        } else {
            $errorMessage = 'Failed to move uploaded file. Ensure the uploads directory is writable.';
            header("Location: index.php?upload=error&message=" . urlencode($errorMessage));
            exit();
        }
    }

    // Handle review submission
    if (isset($_POST['review_text'])) {
        $reviewText = $_POST['review_text'];

        try {
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, review_text) VALUES (?, ?)");
            $stmt->execute([$userId, $reviewText]);
            header("Location: index.php?review=success");
            exit();
        } catch (PDOException $e) {
            $errorMessage = 'Database error: ' . $e->getMessage();
            header("Location: index.php?review=error&message=" . urlencode($errorMessage));
            exit();
        }
    }

    // Handle photo deletion
    if (isset($_POST['delete_photo_id'])) {
        $photoId = intval($_POST['delete_photo_id']);

        try {
            // Select the file path from the database
            $stmt = $pdo->prepare("SELECT file_path FROM photos WHERE id = ?");
            $stmt->execute([$photoId]);
            $photo = $stmt->fetch();

            if ($photo) {
                $filePath = $photo['file_path'];
                // Check if the file exists and attempt to delete it
                if (file_exists($filePath)) {
                    if (unlink($filePath)) {
                        // Delete the entry from the database
                        $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
                        $stmt->execute([$photoId]);
                        header("Location: index.php?delete=success");
                        exit();
                    } else {
                        $errorMessage = 'Failed to delete the file. Please check the file permissions.';
                        header("Location: index.php?delete=error&message=" . urlencode($errorMessage));
                        exit();
                    }
                } else {
                    // If the file does not exist, still delete the entry from the database
                    $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
                    $stmt->execute([$photoId]);
                    $errorMessage = 'File not found. Database entry removed.';
                    header("Location: index.php?delete=error&message=" . urlencode($errorMessage));
                    exit();
                }
            } else {
                $errorMessage = 'Photo not found in database.';
                header("Location: index.php?delete=error&message=" . urlencode($errorMessage));
                exit();
            }
        } catch (PDOException $e) {
            $errorMessage = 'Database error: ' . $e->getMessage();
            header("Location: index.php?delete=error&message=" . urlencode($errorMessage));
            exit();
        }
    }
}
?>
