<?php
require __DIR__ . '/connect.php';

$movies = $pdo->query("SELECT * FROM exam_movies ORDER BY movieID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>ExamMovies</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">exam_movies</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="name" placeholder="title" required>
  <input type="number" name="rating" placeholder="rating" min="0" max="5" step="0.5" required>
  <input type="submit" value="">
</form>
<br>

<table id="table">
  <tr>
    <th>movieID</th>
    <th>title</th>
    <th>rating</th>
  </tr>
  <?php foreach ($movies as $movie): ?>
  <tr>
    <td><?= htmlspecialchars($movie['movieID']) ?></td>
    <td><?= htmlspecialchars($movie['title']) ?></td>
    <td><?= htmlspecialchars($movie['rating']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($movie['movieID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this movie?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($movie['movieID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>