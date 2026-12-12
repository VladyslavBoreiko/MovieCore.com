<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";
require_once "../includes/header.php";

$user_id = $_SESSION['user_id'];

// Fetch user's watchlist with movie details
$stmt = mysqli_prepare($conn,
    "SELECT w.id as wid, w.added_at, m.id as movie_id, m.title, m.genre, m.release_year
     FROM watchlist w
     JOIN movies m ON w.movie_id = m.id
     WHERE w.user_id = ?
     ORDER BY w.added_at DESC"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$watchlist = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($watchlist);
?>

<?php if (isset($_SESSION['message'])) : ?>
    <div class="flash-message"><?= $_SESSION['message'] ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="page-header">
    <p class="eyebrow"><i class="fa-solid fa-bookmark" style="margin-right:6px;"></i>My Collection</p>
    <h1 class="reviews-title">Watchlist</h1>
    <p class="reviews-sub">
        <?= $total ?> film<?= $total !== 1 ? 's' : '' ?> saved — your personal cinema queue.
    </p>
</div>

<?php if ($total > 0) : ?>
<div class="watchlist-grid">
    <?php while ($item = mysqli_fetch_assoc($watchlist)) : ?>
    <div class="wl-card">

        <div class="wl-card-top">
            <div class="wl-genre-badge"><?= htmlspecialchars($item['genre']) ?></div>
            <a href="../actions/watchlist_toggle.php?movie_id=<?= $item['movie_id'] ?>&from=watchlist.php"
               class="wl-remove" title="Remove from watchlist"
               onclick="return confirm('Remove from watchlist?')">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>

        <div class="wl-card-body">
            <h3 class="wl-title"><?= htmlspecialchars($item['title']) ?></h3>
            <div class="wl-year"><?= $item['release_year'] ?></div>
        </div>

        <div class="wl-card-footer">
            <span class="wl-date">
                <i class="fa-regular fa-clock"></i>
                Added <?= date('d M Y', strtotime($item['added_at'])) ?>
            </span>
            <a href="reviews.php?search=<?= urlencode($item['title']) ?>" class="wl-review-link">
                Reviews <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
    <?php endwhile; ?>
</div>

<?php else : ?>
<div class="wl-empty">
    <div class="wl-empty-icon"><i class="fa-regular fa-bookmark"></i></div>
    <h3>Your watchlist is empty</h3>
    <p>Browse the movies database and save films you want to watch.</p>
    <a href="index.php" class="btn-primary" style="margin-top:24px;display:inline-block;padding:12px 28px;border-radius:50px;text-decoration:none;font-family:'Poppins',sans-serif;font-size:14px;">
        Browse Movies
    </a>
</div>
<?php endif; ?>

<?php require_once "../includes/footer.php"; ?>