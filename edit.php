<?php
require "config.php";
if (!isset($_SESSION["user_id"])) {
header("Location: login.php");
exit();
}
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
die("Article not found.");
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$title = mysqli_real_escape_string($conn, trim($_POST["title"]));
$category = mysqli_real_escape_string($conn, $_POST["category"]);
$content = mysqli_real_escape_string($conn, trim($_POST["content"]));
$image = mysqli_real_escape_string($conn, trim($_POST["image"]));
$updateSql = "UPDATE articles SET title = '$title', category = '$category', content = '$content', image = '$image' WHERE id = $id";
if ($conn->query($updateSql)) {
header("Location: manage.php");
exit();
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Article | NewsNest</title>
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
<h2>Edit Article</h2>
<p>Update the article and save your changes.</p>
<form method="POST">
<div class="mb-3">
<label class="form-label" for="title">Article Title</label>
<input class="form-control" type="text" id="title" name="title" value="<?php echo htmlspecialchars($article["title"]); ?>" required>
</div>
<div class="mb-3">
<label class="form-label" for="category">Category</label>
<select class="form-select" id="category" name="category">
<option value="World" <?php if ($article["category"] == "World") echo "selected"; ?>>World</option>
<option value="Politics" <?php if ($article["category"] == "Politics") echo "selected"; ?>>Politics</option>
<option value="Technology" <?php if ($article["category"] == "Technology") echo "selected"; ?>>Technology</option>
<option value="Business" <?php if ($article["category"] == "Business") echo "selected"; ?>>Business</option>
<option value="Sports" <?php if ($article["category"] == "Sports") echo "selected"; ?>>Sports</option>
<option value="Entertainment" <?php if ($article["category"] == "Entertainment") echo "selected"; ?>>Entertainment</option>
</select>
</div>
<div class="mb-3">
<label class="form-label" for="image">Image URL (optional)</label>
<input class="form-control" type="url" id="image" name="image" value="<?php echo htmlspecialchars($article["image"]); ?>">
</div>
<div class="mb-3">
<label class="form-label" for="content">Article Content</label>
<textarea class="form-control" id="content" name="content" rows="6" required><?php echo htmlspecialchars($article["content"]); ?></textarea>
</div>
<button class="btn btn-dark" type="submit">Save Changes</button>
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
