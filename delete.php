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
$sql = "DELETE FROM articles WHERE id = $id";
$conn->query($sql);
header("Location: manage.php");
exit();
?>
