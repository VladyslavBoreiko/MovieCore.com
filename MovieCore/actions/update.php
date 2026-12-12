<?php
session_start();
require_once "../includes/auth.php";
require_once "../config/db.php";

$id = $_POST['id'];

$title = trim($_POST['title']);
$genre = trim($_POST['genre']);
$release_year = trim($_POST['release_year']);

if (
    empty($title) ||
    empty($genre) ||
    empty($release_year)
) {
    die("All fields are required");
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE movies
     SET title = ?, genre = ?, release_year = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssii",
    $title,
    $genre,
    $release_year,
    $id
);

mysqli_stmt_execute($stmt);
$_SESSION['message'] = "Movie updated successfully!";
header("Location: ../pages/index.php");
exit;