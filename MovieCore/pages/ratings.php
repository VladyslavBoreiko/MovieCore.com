<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";
require_once "../includes/header.php";

$user_id = $_SESSION['user_id'];

// Fetch user's ratings with movie details
$stmt = mysqli_prepare($conn,
    "SELECT r.id as rid, r.score, r.rated_at,
            m.id as movie_id, m.title, m.genre, m.release_year,
            (SELECT AVG(r2.score) FROM ratings r2 WHERE r2.movie_id = m.id) as avg_score,
            (SELECT COUNT(*) FROM ratings r2 WHERE r2.movie_id = m.id) as total_ratings
     FROM ratings r
     JOIN movies m ON r.movie_id = m.id
     WHERE r.user_id = ?
     ORDER BY r.rated_at DESC"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$ratings = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($ratings);

// Fetch avg of user's own scores
$avgStmt = mysqli_prepare($conn,
    "SELECT AVG(score) as my_avg FROM ratings WHERE user_id = ?"
);
mysqli_stmt_bind_param($avgStmt, "i", $user_id);
mysqli_stmt_execute($avgStmt);
$avgResult = mysqli_stmt_get_result($avgStmt);
$avgRow = mysqli_fetch_assoc($avgResult);
$myAvg = $avgRow['my_avg'] ? round($avgRow['my_avg'], 1) : '—';
?>

<?php if (isset($_SESSION['message'])) : ?>
    <div class="flash-message"><?= $_SESSION['message'] ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="page-header">
    <p class="eyebrow"><i class="fa-solid fa-star" style="margin-right:6px;color:var(--gold)"></i>My Ratings</p>
    <h1 class="reviews-title">Rated Films</h1>
    <p class="reviews-sub">
        <?= $total ?> film<?= $total !== 1 ? 's' : '' ?> rated &mdash; your average score:
        <span style="color:var(--gold);font-weight:500;"><?= $myAvg ?></span>
    </p>
</div>

<?php if ($total > 0) : ?>

<?php
// Reset pointer
mysqli_data_seek($ratings, 0);
?>

<div class="ratings-list">
    <?php while ($row = mysqli_fetch_assoc($ratings)) : ?>
    <?php
        $s = (int)$row['score'];
        $scoreColor = $s >= 8 ? '#34d399' : ($s >= 5 ? '#c9a84c' : '#f87171');
        $avgScore = $row['avg_score'] ? round($row['avg_score'], 1) : '—';
    ?>
    <div class="rating-row-card">

        <div class="rrc-left">
            <div class="rrc-score" style="border-color:<?= $scoreColor ?>;color:<?= $scoreColor ?>">
                <?= $s ?>
            </div>
        </div>

        <div class="rrc-info">
            <div class="rrc-title"><?= htmlspecialchars($row['title']) ?></div>
            <div class="rrc-meta">
                <span class="rrc-genre"><?= htmlspecialchars($row['genre']) ?></span>
                <span class="rrc-dot">·</span>
                <span><?= $row['release_year'] ?></span>
                <span class="rrc-dot">·</span>
                <span>Community avg: <strong style="color:var(--gold)"><?= $avgScore ?></strong> (<?= $row['total_ratings'] ?> ratings)</span>
            </div>
        </div>

        <div class="rrc-right">
            <!-- Re-rate form -->
            <form method="POST" action="../actions/rate_movie.php" class="rerate-form">
                <input type="hidden" name="movie_id" value="<?= $row['movie_id'] ?>">
                <input type="hidden" name="from" value="ratings.php">
                <select name="score" class="rerate-select">
                    <?php for ($i = 1; $i <= 10; $i++) : ?>
                        <option value="<?= $i ?>" <?= $i === $s ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="rerate-btn">Update</button>
            </form>
            <div class="rrc-date"><?= date('d M Y', strtotime($row['rated_at'])) ?></div>
        </div>

    </div>
    <?php endwhile; ?>
</div>

<?php else : ?>
<div class="wl-empty">
    <div class="wl-empty-icon"><i class="fa-regular fa-star"></i></div>
    <h3>No ratings yet</h3>
    <p>Go to Movies and rate the films you've watched.</p>
    <a href="index.php" class="btn-primary" style="margin-top:24px;display:inline-block;padding:12px 28px;border-radius:50px;text-decoration:none;font-family:'Poppins',sans-serif;font-size:14px;">
        Browse Movies
    </a>
</div>
<?php endif; ?>

<?php require_once "../includes/footer.php"; ?>