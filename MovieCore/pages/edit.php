<?php
session_start();
require_once "../config/db.php";
require_once "../includes/admin.php";
require_once "../includes/header.php";
$id = $_GET['id'];
$sql = "SELECT * FROM movies WHERE id = $id";
$result = mysqli_query($conn, $sql);
$movie = mysqli_fetch_assoc($result);
?>

<div class="create-page">

    <div class="create-card">

        <div class="create-header">
            <a href="index.php" class="btn-back-link">← Back</a>
            <p class="eyebrow">Admin Panel</p>
            <h1 class="create-title">Edit Movie</h1>
            <p class="create-sub">Update the details for <em style="color:var(--accent);font-style:normal"><?= htmlspecialchars($movie['title']) ?></em></p>
        </div>

        <form action="../actions/update.php" method="POST" class="create-form">

            <input type="hidden" name="id" value="<?= $movie['id'] ?>">

            <div class="field-group">
                <label>Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>">
            </div>

            <div class="field-group">
                <label>Genre</label>
                <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>">
            </div>

            <div class="field-group">
                <label>Release Year</label>
                <input type="number" name="release_year" value="<?= $movie['release_year'] ?>" min="1888" max="2099">
            </div>

            <button type="submit" class="btn-submit">Update Movie</button>

        </form>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>