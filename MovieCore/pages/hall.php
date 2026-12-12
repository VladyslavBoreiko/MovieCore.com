<?php
session_start();
require_once "../includes/auth.php";
require_once "../includes/header.php";
?>

<div class="hall-page">

    <!-- BG overlay -->
    <div class="hall-bg"></div>

    <div class="hall-content">

        <!-- greeting -->
        <p class="hall-eyebrow">
            <i class="fa-solid fa-circle" style="font-size:7px;color:#34d399;"></i>
            You are logged in
        </p>

        <h1 class="hall-title">
            Welcome back,<br>
            <span><?= htmlspecialchars($_SESSION['username']) ?></span>
        </h1>

        <p class="hall-desc">
            Your cinephile hub. Discover films, share reviews,<br>
            and connect with people who feel cinema the way you do.
        </p>

        <!-- quick nav cards -->
        <div class="hall-cards">

            <a href="index.php" class="hall-card">
                <div class="hall-card-icon">
                    <i class="fa-solid fa-film"></i>
                </div>
                <div class="hall-card-text">
                    <div class="hall-card-title">Movies</div>
                    <div class="hall-card-sub">Browse the full database</div>
                </div>
                <i class="fa-solid fa-arrow-right hall-card-arrow"></i>
            </a>

            <a href="reviews.php" class="hall-card">
                <div class="hall-card-icon" style="background:rgba(201,168,76,0.12);border-color:rgba(201,168,76,0.2);">
                    <i class="fa-solid fa-star" style="color:var(--gold);"></i>
                </div>
                <div class="hall-card-text">
                    <div class="hall-card-title">Reviews</div>
                    <div class="hall-card-sub">Read & write film reviews</div>
                </div>
                <i class="fa-solid fa-arrow-right hall-card-arrow"></i>
            </a>

            <a href="top.php" class="hall-card">
                <div class="hall-card-icon" style="background:rgba(77,168,255,0.12);border-color:rgba(77,168,255,0.2);">
                    <i class="fa-solid fa-trophy" style="color:var(--accent2);"></i>
                </div>
                <div class="hall-card-text">
                    <div class="hall-card-title">Top 250</div>
                    <div class="hall-card-sub">The greatest films ever made</div>
                </div>
                <i class="fa-solid fa-arrow-right hall-card-arrow"></i>
            </a>

            <a href="community.php" class="hall-card">
                <div class="hall-card-icon" style="background:rgba(52,211,153,0.12);border-color:rgba(52,211,153,0.2);">
                    <i class="fa-solid fa-users" style="color:#34d399;"></i>
                </div>
                <div class="hall-card-text">
                    <div class="hall-card-title">Community</div>
                    <div class="hall-card-sub">Discuss with fellow cinephiles</div>
                </div>
                <i class="fa-solid fa-arrow-right hall-card-arrow"></i>
            </a>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
            <a href="users.php" class="hall-card">
                <div class="hall-card-icon" style="background:rgba(167,139,250,0.12);border-color:rgba(167,139,250,0.2);">
                    <i class="fa-solid fa-shield-halved" style="color:var(--purple2);"></i>
                </div>
                <div class="hall-card-text">
                    <div class="hall-card-title">Admin — Users</div>
                    <div class="hall-card-sub">Manage members & roles</div>
                </div>
                <i class="fa-solid fa-arrow-right hall-card-arrow"></i>
            </a>
            <?php endif; ?>

        </div>

        <!-- bottom quote -->
        <p class="hall-quote">
            &ldquo;Cinema is a mirror by which we often see ourselves.&rdquo;
        </p>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>