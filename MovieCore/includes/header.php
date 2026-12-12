<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Core</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Poppins:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/MovieCore/assets/style.css">
</head>
<body>

<?php $current = basename($_SERVER['PHP_SELF']);?>
<nav class="navbar">

    <!-- LEFT -->
    <div class="nav-left">
        <a href="/MovieCore/index.php" class="logo" style="text-decoration:none;color:inherit;">
            <div class="logo-symbol">MC</div>
            <span>Movie Core</span>
        </a>
    </div>

    <!-- CENTER -->
    <div class="nav-center">
        <a href="hall.php" class="<?= $current === 'hall.php' ? 'nav-active' : '' ?>">Home</a>
        <a href="index.php" class="<?= $current === 'index.php' ? 'nav-active' : '' ?>">Movies</a>
        <a href="reviews.php" class="<?= $current === 'reviews.php' ? 'nav-active' : '' ?>">Reviews</a>
        <a href="watchlist.php" class="<?= $current === 'watchlist.php' ? 'nav-active' : '' ?>">
            Watchlist
        </a>
        <a href="ratings.php" class="<?= $current === 'ratings.php' ? 'nav-active' : '' ?>">My Ratings</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
            <a href="users.php" class="<?= $current === 'users.php' ? 'nav-active' : '' ?>" style="color: #34d399;">Users</a>
        <?php endif; ?>
    </div>

    <!-- RIGHT -->
    <div class="nav-right">
        <?php if (isset($_SESSION['user_id'])) : ?>
            <span class="nav-username">
                Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <a href="/MovieCore/actions/logout.php" class="btn-nav-logout">Logout</a>
        <?php else : ?>
            <a href="login.php" class="btn-nav-login">Login</a>
            <a href="register.php" class="btn-nav-register">Register</a>
        <?php endif; ?>
    </div>

</nav>

<div class="container">