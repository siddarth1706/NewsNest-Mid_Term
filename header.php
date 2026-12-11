<nav class="navbar navbar-expand-sm bg-light navbar-light">
<div class="container">
<a class="navbar-brand" href="index.php">NewsNest</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="mynavbar">
<ul class="navbar-nav me-auto">
<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>
<?php if (isset($_SESSION["user_id"])) { ?>
<li class="nav-item">
<a class="nav-link" href="manage.php">Dashboard</a>
</li>
<li class="nav-item">
<a class="nav-link" href="add.php">Add Article</a>
</li>
<li class="nav-item">
<a class="nav-link" href="logout.php">Logout</a>
</li>
<?php } else { ?>
<li class="nav-item">
<a class="nav-link" href="login.php">Admin</a>
</li>
<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>
<?php } ?>
</ul>
<form class="d-flex" action="search.php" method="GET">
<input class="form-control me-2" type="text" name="q" placeholder="Search news..." required>
<button class="btn btn-dark" type="submit">Search</button>
</form>
</div>
</div>
</nav>
<div class="container mt-2">
<ul class="nav">
<li class="nav-item">
<a class="nav-link text-dark" href="index.php">All News</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=World">World</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=Politics">Politics</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=Technology">Technology</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=Business">Business</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=Sports">Sports</a>
</li>
<li class="nav-item">
<a class="nav-link text-dark" href="category.php?name=Entertainment">Entertainment</a>
</li>
</ul>
<hr>
</div>
