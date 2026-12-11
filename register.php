<?php
require "config.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = mysqli_real_escape_string($conn, trim($_POST["name"]));
$email = mysqli_real_escape_string($conn, trim($_POST["email"]));
$password = md5($_POST["password"]);
$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
if ($conn->query($sql)) {
$message = "Account created. You can now log in.";
} else {
$message = "Unable to register. This email may already be registered.";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | NewsNest</title>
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
<h2>Create Account</h2>
<p>Register to access the NewsNest publishing dashboard.</p>
<?php if ($message != "") { ?>
<div class="alert border"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>
<form method="POST">
<div class="mb-3">
<label class="form-label" for="name">Full Name</label>
<input class="form-control" type="text" id="name" name="name" required>
</div>
<div class="mb-3">
<label class="form-label" for="email">Email Address</label>
<input class="form-control" type="email" id="email" name="email" required>
</div>
<div class="mb-3">
<label class="form-label" for="password">Password</label>
<input class="form-control" type="password" id="password" name="password" required>
</div>
<button class="btn btn-dark" type="submit">Register</button>
</form>
<p class="mt-3">
Already registered?
<a href="login.php">Login here</a>
</p>
</div>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
