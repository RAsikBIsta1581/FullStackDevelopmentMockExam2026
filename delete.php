<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM exam_movies WHERE movieID = ?");
    $stmt->execute([$_POST['id'] ?? '']);
}

header('Location: index.php');
exit;