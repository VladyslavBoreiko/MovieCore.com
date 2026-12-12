<?php
session_start();
require_once "../config/db.php";
require_once "../includes/header.php";

// Top rated movies by average rating
$topRated = mysqli_query($conn,
    "SELECT m.*, 
            ROUND(AVG(r.score), 1) as avg_score,
            COUNT(r.id) as total_ratings
     FROM movies m
     LEFT JOIN ratings r ON m.id = r.movie_id
     GROUP BY m.id
     ORDER BY avg_score DESC, total_ratings DESC
     LIMIT 10"
);

$mostReviewed = mysqli_query($conn,
    "SELECT m.*,
            COUNT(r.id) as review_count
     FROM movies m
     LEFT JOIN reviews r ON m.title = r.movie_title
     GROUP BY m.id
     ORDER BY review_count DESC
     LIMIT 5"
);

// Random pick of the day
$randomMovie = mysqli_query($conn,
    "SELECT * FROM movies ORDER BY RAND() LIMIT 1"
);
$pick = mysqli_fetch_assoc($randomMovie);
?>

<?php if (isset($_SESSION['message'])) : ?>
    <div class="flash-message"><?= $_SESSION['message'] ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="page-header">
    <p class="eyebrow"><i class="fa-solid fa-trophy" style="margin-right:6px;color:var(--gold)"></i>Rankings</p>
    <h1 class="reviews-title">Top Movies</h1>
    <p class="reviews-sub">The best films rated and reviewed by our community.</p>
</div>

<div class="top-layout">

    <!-- LEFT — Top Rated -->
    <div class="top-main">

        <h2 class="top-section-title">
            <i class="fa-solid fa-star" style="color:var(--gold);margin-right:8px;"></i>
            Top Rated by Community
        </h2>

        <div class="top-list">
            <?php $rank = 1; while ($movie = mysqli_fetch_assoc($topRated)) : ?>
            <div class="top-card">

                <div class="top-rank <?= $rank <= 3 ? 'top-rank-gold' : '' ?>">
                    #<?= $rank ?>
                </div>

                <div class="top-card-info">
                    <div class="top-card-title"><?= htmlspecialchars($movie['title']) ?></div>
                    <div class="top-card-meta">
                        <span class="rrc-genre"><?= htmlspecialchars($movie['genre']) ?></span>
                        <span class="rrc-dot">·</span>
                        <span><?= $movie['release_year'] ?></span>
                        <span class="rrc-dot">·</span>
                        <span><?= $movie['total_ratings'] ?> rating<?= $movie['total_ratings'] != 1 ? 's' : '' ?></span>
                    </div>
                </div>

                <div class="top-card-score">
                    <?php if ($movie['avg_score']) : ?>
                        <?php
                        $s = (float)$movie['avg_score'];
                        $color = $s >= 8 ? '#34d399' : ($s >= 5 ? '#c9a84c' : '#f87171');
                        ?>
                        <span style="color:<?= $color ?>;font-size:22px;font-weight:700;font-family:'Poppins',sans-serif;">
                            <?= $movie['avg_score'] ?>
                        </span>
                        <span style="color:var(--muted);font-size:11px;">/10</span>
                    <?php else : ?>
                        <span style="color:var(--muted);font-size:13px;">No ratings</span>
                    <?php endif; ?>
                </div>

            </div>
            <?php $rank++; endwhile; ?>
        </div>

    </div>

    <!-- RIGHT — Sidebar -->
    <div class="top-sidebar">

        <!-- Pick of the day -->
        <?php if ($pick) : ?>
        <div class="pick-card">
            <p class="eyebrow" style="margin-bottom:12px;">
                <i class="fa-solid fa-dice" style="margin-right:6px;"></i>Pick of the Day
            </p>
            <h3 class="pick-title"><?= htmlspecialchars($pick['title']) ?></h3>
            <div class="top-card-meta" style="margin:8px 0 16px;">
                <span class="rrc-genre"><?= htmlspecialchars($pick['genre']) ?></span>
                <span class="rrc-dot">·</span>
                <span><?= $pick['release_year'] ?></span>
            </div>
            <p style="font-size:13px;color:var(--muted);font-weight:300;line-height:1.7;">
                Today's random pick from our database. Have you seen it?
            </p>
            <a href="reviews.php?search=<?= urlencode($pick['title']) ?>" class="pick-btn">
                See Reviews <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <?php endif; ?>

        <!-- Most Reviewed -->
        <div class="most-reviewed">
            <h2 class="top-section-title" style="margin-bottom:16px;">
                <i class="fa-solid fa-pen-nib" style="color:var(--accent);margin-right:8px;"></i>
                Most Reviewed
            </h2>
            <?php $i = 1; while ($movie = mysqli_fetch_assoc($mostReviewed)) : ?>
            <div class="mr-row">
                <span class="mr-rank"><?= $i ?></span>
                <div class="mr-info">
                    <div class="mr-title"><?= htmlspecialchars($movie['title']) ?></div>
                    <div class="mr-count"><?= $movie['review_count'] ?> review<?= $movie['review_count'] != 1 ? 's' : '' ?></div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>

    </div>

</div>

<div style="padding-bottom:80px;"></div>

<?php require_once "../includes/footer.php"; ?>