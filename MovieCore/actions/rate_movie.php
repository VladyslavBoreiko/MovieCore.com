<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";

$movie_id = (int) $_POST['movie_id'];
$score    = (int) $_POST['score'];
$user_id  = $_SESSION['user_id'];

if ($score < 1 || $score > 10) {
    $_SESSION['message'] = "Invalid rating.";
    header("Location: ../pages/index.php");
    exit();
}

// Insert or update rating
$stmt = mysqli_prepare($conn,
    "INSERT INTO ratings (user_id, movie_id, score)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE score = VALUES(score), rated_at = NOW()"
);
mysqli_stmt_bind_param($stmt, "iii", $user_id, $movie_id, $score);
mysqli_stmt_execute($stmt);

$_SESSION['message'] = "Your rating has been saved!";

$from = isset($_POST['from']) ? $_POST['from'] : 'index.php';
header("Location: ../pages/" . $from);
exit();