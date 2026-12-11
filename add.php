<?php
require "config.php";
if (!isset($_SESSION["user_id"])) {
header("Location: login.php");
exit();
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$title = mysqli_real_escape_string($conn, trim($_POST["title"]));
$category = mysqli_real_escape_string($conn, $_POST["category"]);
$content = mysqli_real_escape_string($conn, trim($_POST["content"]));
$image = mysqli_real_escape_string($conn, trim($_POST["image"]));
$sql = "INSERT INTO articles (title, category, content, image) VALUES ('$title', '$category', '$content', '$image')";
if ($conn->query($sql)) {
header("Location: manage.php");
exit();
}
$message = "Could not save article.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Article | NewsNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include "header.php";
?>
<div class="container mt-4">
<div class="row">
<div class="col-md-8">
<div class="card">
<div class="card-body p-4">
<h2>Add New Article</h2>
<p>Enter the story details to publish it on NewsNest.</p>
<?php if ($message != "") { ?>
<div class="alert border"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>
<form method="POST">
<div class="mb-3">
<label class="form-label" for="title">Article Title</label>
<input class="form-control" type="text" id="title" name="title" required>
</div>
<div class="mb-3">
<label class="form-label" for="category">Category</label>
<select class="form-select" id="category" name="category" required>
<option value="World">World</option>
<option value="Politics">Politics</option>
<option value="Technology">Technology</option>
<option value="Business">Business</option>
<option value="Sports">Sports</option>
<option value="Entertainment">Entertainment</option>
</select>
</div>
<div class="mb-3">
<label class="form-label" for="image">Image URL (optional)</label>
<input class="form-control" type="url" id="image" name="image" placeholder="https://example.com/image.jpg">
</div>
<div class="mb-3">
<label class="form-label" for="content">Article Content</label>
<textarea class="form-control" id="content" name="content" rows="6" required></textarea>
</div>
<button class="btn btn-dark" type="submit">Publish Article</button>
<a class="btn btn-secondary" href="manage.php">Cancel</a>
</form>
</div>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
