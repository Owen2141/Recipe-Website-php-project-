<?php
include 'includes/auth_check.php';
include 'includes/config.php';

$conn = db_connect();

$id = $_GET['id'];

$sql = "DELETE FROM recipes WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: index.php");
exit();
?>