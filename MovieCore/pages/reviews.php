<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";
require_once "../includes/header.php";

/* -------------------------
   SEARCH
-------------------------- */
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

/* -------------------------
   SUBMIT REVIEW
-------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_title = trim($_POST['movie_title']);
    $rating      = (int) $_POST['rating'];
    $body        = trim($_POST['body']);

    if ($movie_title && $rating && $body) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO reviews (user_id, username, movie_title, rating, body)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "issis",
            $_SESSION['user_id'],
            $_SESSION['username'],
            $movie_title,
            $rating,
            $body
        );
        mysqli_stmt_execute($stmt);
        $_SESSION['message'] = "Review posted successfully!";
        header("Location: reviews.php");
        exit();
    } else {
        $_SESSION['message'] = "Please fill all fields.";
    }
}

/* -------------------------
   FETCH REVIEWS
-------------------------- */
if ($search) {
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM reviews WHERE movie_title LIKE ? ORDER BY created_at DESC"
    );
    $like = "%$search%";
    mysqli_stmt_bind_param($stmt, "s", $like);
} else {
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM reviews ORDER BY created_at DESC"
    );
}
mysqli_stmt_execute($stmt);
$reviews = mysqli_stmt_get_result($stmt);
?>

<?php if (isset($_SESSION['message'])) : ?>
    <div class="flash-message"><?= $_SESSION['message'] ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="reviews-page">

    <!-- PAGE HEADER -->
    <div class="reviews-header">
        <div>
            <p class="eyebrow">Community</p>
            <h1 class="reviews-title">Film Reviews</h1>
            <p class="reviews-sub">Read and share honest opinions about cinema</p>
        </div>

        <!-- SEARCH -->
        <form method="GET" class="reviews-search">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Search by film title..."
                    value="<?= htmlspecialchars($search) ?>"
                >
            </div>
            <button type="submit" class="btn-search">Search</button>
            <?php if ($search) : ?>
                <a href="reviews.php" class="btn-clear">✕ Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="reviews-layout">

        <!-- LEFT — REVIEW LIST -->
        <div class="reviews-list">
            <?php if (mysqli_num_rows($reviews) > 0) : ?>
                <?php while ($review = mysqli_fetch_assoc($reviews)) : ?>
                <div class="review-card">

                    <div class="review-top">
                        <div class="review-movie">
                            <i class="fa-solid fa-film"></i>
                            <?= htmlspecialchars($review['movie_title']) ?>
                        </div>
                        <div class="review-rating">
                            <?php
                            $r = (int)$review['rating'];
                            $color = $r >= 8 ? '#34d399' : ($r >= 5 ? '#c9a84c' : '#f87171');
                            ?>
                            <span style="color:<?= $color ?>">
                                <?= $r ?><span style="color:var(--muted);font-size:11px;">/10</span>
                            </span>
                        </div>
                    </div>

                    <p class="review-body"><?= nl2br(htmlspecialchars($review['body'])) ?></p>

                    <div class="review-meta">
                        <div class="review-avatar">
                            <?= strtoupper(substr($review['username'], 0, 2)) ?>
                        </div>
                        <div>
                            <div class="review-username"><?= htmlspecialchars($review['username']) ?></div>
                            <div class="review-date"><?= date('d M Y', strtotime($review['created_at'])) ?></div>
                        </div>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
                            <a href="../actions/delete_review.php?id=<?= $review['id'] ?>"
                               class="btn btn-delete review-delete"
                               onclick="return confirm('Delete this review?')"
                               style="margin-left:auto;">Delete</a>
                        <?php endif; ?>
                    </div>

                </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="no-reviews">
                    <i class="fa-regular fa-face-sad-tear"></i>
                    <p>No reviews found<?= $search ? ' for "'.$search.'"' : '' ?>.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT — WRITE REVIEW FORM -->
        <div class="write-review">
            <h2 class="write-title">Write a Review</h2>
            <p class="write-sub">Share your thoughts with the community</p>

            <form method="POST" class="write-form">

                <div class="field-group">
                    <label>Film Title</label>
                    <input type="text" name="movie_title" placeholder="e.g. Interstellar">
                </div>

                <div class="field-group">
                    <label>Rating (1–10)</label>
                    <div class="rating-row">
                        <?php for ($i = 1; $i <= 10; $i++) : ?>
                            <input type="radio" name="rating" id="r<?= $i ?>" value="<?= $i ?>">
                            <label for="r<?= $i ?>" class="rating-btn"><?= $i ?></label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="field-group">
                    <label>Your Review</label>
                    <textarea name="body" rows="5" placeholder="Write your honest opinion..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Post Review</button>

            </form>
        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>