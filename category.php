<?php
require "config.php";
if (isset($_GET["name"])) {
$categoryName = $_GET["name"];
} else {
$categoryName = "World";
}
$category = mysqli_real_escape_string($conn, $categoryName);
$sql = "SELECT * FROM articles WHERE category = '$category' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($categoryName); ?> News | NewsNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include "header.php";
?>
<div class="container mt-4">
<h2 class="mb-3"><?php echo htmlspecialchars($categoryName); ?> News</h2>
<?php if ($result->num_rows > 0) { ?>
<div class="row">
<?php while ($row = $result->fetch_assoc()) { ?>
<?php
if ($row["image"] != "") {
$img = $row["image"];
} else {
$img = "https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=900&q=80";
}
$short = substr($row["content"], 0, 130);
?>
<div class="col-md-4 mb-4">
<div class="card">
<img src="<?php echo htmlspecialchars($img); ?>" class="img-fluid" alt="News image">
<div class="card-body">
<span class="badge bg-dark mb-2"><?php echo htmlspecialchars($row["category"]); ?></span>
<h4><?php echo htmlspecialchars($row["title"]); ?></h4>
<p><?php echo htmlspecialchars($short); ?>...</p>
<p>
<small><?php echo htmlspecialchars($row["created_at"]); ?></small>
</p>
<a class="btn btn-dark btn-sm" href="article.php?id=<?php echo $row["id"]; ?>">Read more</a>
</div>
</div>
</div>
<?php } ?>
</div>
<?php } else { ?>
<div class="alert border">No stories in this category yet.</div>
<?php } ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
