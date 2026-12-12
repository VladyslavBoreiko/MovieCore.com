<?php
session_start();
require_once "../includes/auth.php";
require_once "../includes/admin.php";
require_once "../config/db.php";
    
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
    "INSERT INTO movies(title, genre, release_year)
     VALUES (?, ?, ?)"
);
$_SESSION['message'] = "Movie added successfully!";

mysqli_stmt_bind_param(
    $stmt,
    "ssi",
    $title,
    $genre,
    $release_year
);

mysqli_stmt_execute($stmt);

header("Location: ../pages/index.php");
exit;