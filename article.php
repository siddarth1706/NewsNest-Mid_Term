<?php
require "config.php";
if (isset($_GET["id"])) {
$id = (int)$_GET["id"];
} else {
$id = 0;
}
$sql = "SELECT * FROM articles WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
$article = $result->fetch_assoc();
} else {
$article = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>News Article | NewsNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include "header.php";
?>
<div class="container mt-4">
<?php if ($article) { ?>
<?php
if ($article["image"] != "") {
$img = $article["image"];
} else {
$img = "https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=900&q=80";
}
?>
<div class="card">
<div class="card-body p-4">
<span class="badge bg-dark mb-2"><?php echo htmlspecialchars($article["category"]); ?></span>
<h2><?php echo htmlspecialchars($article["title"]); ?></h2>
<p>Published <?php echo htmlspecialchars($article["created_at"]); ?></p>
<img class="img-fluid mb-3" src="<?php echo htmlspecialchars($img); ?>" alt="Article image">
<p><?php echo htmlspecialchars($article["content"]); ?></p>
<a class="btn btn-secondary mt-3" href="index.php">Back to Home</a>
</div>
</div>
<?php } else { ?>
<div class="alert border">
Article not found.
<a href="index.php">Return to Home</a>
</div>
<?php } ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
