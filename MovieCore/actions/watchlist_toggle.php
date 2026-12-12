<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";

$movie_id = (int) $_GET['movie_id'];
$user_id = $_SESSION['user_id'];

// Check if already in watchlist
$check = mysqli_prepare($conn, "SELECT id FROM watchlist WHERE user_id = ? AND movie_id = ?");
mysqli_stmt_bind_param($check, "ii", $user_id, $movie_id);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    // Remove from watchlist
    $stmt = mysqli_prepare($conn, "DELETE FROM watchlist WHERE user_id = ? AND movie_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $movie_id);
    mysqli_stmt_execute($stmt);
    $_SESSION['message'] = "Removed from your watchlist.";
} else {
    // Add to watchlist
    $stmt = mysqli_prepare($conn, "INSERT INTO watchlist (user_id, movie_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $movie_id);
    mysqli_stmt_execute($stmt);
    $_SESSION['message'] = "Added to your watchlist!";
}

$redirect = isset($_GET['from']) ? $_GET['from'] : 'index.php';
header("Location: ../pages/" . $redirect);
exit();