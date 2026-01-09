<?php
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("SELECT photo_data, photo_type FROM candidates WHERE id = ?");
    $stmt->execute([$id]);
    $candidate = $stmt->fetch();

    if ($candidate && $candidate['photo_data']) {
        header("Content-Type: " . $candidate['photo_type']);
        echo $candidate['photo_data'];
        exit();
    }
}

// Fallback if no image found
header("Content-Type: image/png");
readfile("img/default-avatar.png"); // Ensure you have a default or just exit
?>