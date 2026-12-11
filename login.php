<?php
require "config.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = mysqli_real_escape_string($conn, trim($_POST["email"]));
$password = md5($_POST["password"]);
$sql = "SELECT id, name FROM users WHERE email = '$email' AND password = '$password'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
$user = $result->fetch_assoc();
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["name"];
header("Location: manage.php");
exit();
} else {
$message = "Email or password is incorrect.";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | NewsNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
include "header.php";
?>
<div class="container mt-4">
<div class="row">
<div class="col-md-6">
<div class="card">
<div class="card-body p-4">
<h2>Admin Login</h2>
<p>Sign in to manage and publish news articles.</p>
<?php if ($message != "") { ?>
<div class="alert border"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>
<form method="POST">
<div class="mb-3">
<label class="form-label" for="email">Email Address</label>
<input class="form-control" type="email" id="email" name="email" required>
</div>
<div class="mb-3">
<label class="form-label" for="password">Password</label>
<input class="form-control" type="password" id="password" name="password" required>
</div>
<button class="btn btn-dark" type="submit">Login</button>
</form>
<p class="mt-3">
New administrator?
<a href="register.php">Create account</a>
</p>
</div>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
