<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $rating = $_POST['rating'] ?? '';

    if ($title !== '' && is_numeric($rating) && $rating >= 0) {
        $stmt = $pdo->prepare("INSERT INTO exam_movies (title, rating) VALUES (?, ?)");
        $stmt->execute([$title, $rating]);
    }
}

header('Location: index.php');
exit;