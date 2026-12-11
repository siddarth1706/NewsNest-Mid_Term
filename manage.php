<?php
require "config.php";
if (!isset($_SESSION["user_id"])) {
header("Location: login.php");
exit();
}
$sql = "SELECT * FROM articles ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | NewsNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include "header.php";
?>
<div class="container mt-4">
<h2>News Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>. Manage published articles below.</p>
<p>
<a class="btn btn-dark mb-3" href="add.php">+ Add New Article</a>
</p>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Title</th>
<th>Category</th>
<th>Published</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0) { ?>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo htmlspecialchars($row["title"]); ?></td>
<td><?php echo htmlspecialchars($row["category"]); ?></td>
<td><?php echo htmlspecialchars($row["created_at"]); ?></td>
<td>
<a class="btn btn-sm btn-secondary" href="edit.php?id=<?php echo $row["id"]; ?>">Edit</a>
<a class="btn btn-sm btn-dark" href="delete.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this article?');">Delete</a>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="4">No articles have been added yet.</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
