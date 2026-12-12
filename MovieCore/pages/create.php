<?php 
    session_start();
    require_once "../config/db.php";
    require_once "../includes/admin.php";
    require_once "../includes/header.php";
?>

<div class="create-page">

    <div class="create-card">

        <div class="create-header">
            <a href="index.php" class="btn-back-link">← Back</a>
            <p class="eyebrow">Admin Panel</p>
            <h1 class="create-title">Add New Movie</h1>
            <p class="create-sub">Fill in the details below to add a film to the database</p>
        </div>

        <form action="../actions/store.php" method="POST" class="create-form">

            <div class="field-group">
                <label>Title</label>
                <input type="text" name="title" placeholder="e.g. The Godfather">
            </div>

            <div class="field-group">
                <label>Genre</label>
                <input type="text" name="genre" placeholder="e.g. Drama, Thriller">
            </div>

            <div class="field-group">
                <label>Release Year</label>
                <input type="number" name="release_year" placeholder="e.g. 1972" min="1888" max="2099">
            </div>

            <button type="submit" class="btn-submit">Add Movie</button>

        </form>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>