<?php
session_start();
require_once "../includes/admin.php";
require_once "../config/db.php";

$id = $_GET['id'];
$sql = "DELETE FROM movies WHERE id = $id";
mysqli_query($conn, $sql);
$_SESSION['message'] = "Movie deleted successfully!";
header("Location: ../pages/index.php");
exit;