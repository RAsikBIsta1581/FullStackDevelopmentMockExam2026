<?php
require __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

// Save the changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $rating = $_POST['rating'] ?? '';

    if ($title !== '' && is_numeric($rating) && $rating >= 0) {
        $stmt = $pdo->prepare("UPDATE exam_movies SET title = ?, rating = ? WHERE movieID = ?");
        $stmt->execute([$title, $rating, $id]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM exam_movies WHERE movieID = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Movie</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Edit Movie</h1>

<form id="form" method="post" action="edit.php?id=<?= urlencode($movie['movieID']) ?>">
  <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>
  <input type="number" name="rating" value="<?= htmlspecialchars($movie['rating']) ?>" min="0" max="5" step="0.5" required>
  <input type="submit" value="Save changes">
  <a href="index.php">Cancel</a>
</form>

</body>
</html>