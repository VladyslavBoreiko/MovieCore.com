<?php
session_start();
if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();
}
require_once "../config/db.php";
// Filtrowanie -- Genre variable
$genresResult = mysqli_query(
    $conn,
    "SELECT DISTINCT genre FROM movies ORDER BY genre ASC"
);

$moviesPerPage = 5;
/* -------------------------
   PAGE (pagination)
--------------------------*/
$page = 1;
if (isset($_GET['page'])) {
    $page = (int) $_GET['page'];
}
$offset = ($page - 1) * $moviesPerPage;
/* -------------------------
   SEARCH
--------------------------*/
$search = "";
$genre = "";
$sort = "id";
$order = "DESC";
/* Filtrowaine */

if (isset($_GET['genre'])) {
    $genre = trim($_GET['genre']);
}
/* Sortowanie */

if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
}

if (isset($_GET['order'])) {
    $order = $_GET['order'];
}
$allowedSorts = ['id', 'title', 'release_year'];
$allowedOrders = ['ASC', 'DESC'];

if (!in_array($sort, $allowedSorts)) {
    $sort = 'id';
}

if (!in_array($order, $allowedOrders)) {
    $order = 'DESC';
}

// Search

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

/* -------------------------
   DYNAMIC CONDITIONS
--------------------------*/

$conditions = [];
$params = [];
$types = "";

/* SEARCH */

if ($search) {

    $conditions[] = "title LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

/* GENRE */

if ($genre) {

    $conditions[] = "genre = ?";
    $params[] = $genre;
    $types .= "s";
}

/* BUILD WHERE */

$whereSQL = "";

if (!empty($conditions)) {

    $whereSQL = "WHERE " . implode(" AND ", $conditions);
}

/* -------------------------
   COUNT QUERY
--------------------------*/

$countSQL = "
    SELECT COUNT(*) as total
    FROM movies
    $whereSQL
";

$stmtCount = mysqli_prepare($conn, $countSQL);

if (!empty($conditions)) {

    mysqli_stmt_bind_param(
        $stmtCount,
        $types,
        ...$params
    );
}

mysqli_stmt_execute($stmtCount);

$countResult = mysqli_stmt_get_result($stmtCount);

$countRow = mysqli_fetch_assoc($countResult);

$totalMovies = $countRow['total'];

$totalPages = ceil($totalMovies / $moviesPerPage);

/* -------------------------
   MAIN QUERY
--------------------------*/

$sql = "
    SELECT *
    FROM movies
    $whereSQL
    ORDER BY $sort $order
    LIMIT ? OFFSET ?
";

$stmt = mysqli_prepare($conn, $sql);

/* pagination params */

$params[] = $moviesPerPage;
$params[] = $offset;

$types .= "ii";

mysqli_stmt_bind_param(
    $stmt,
    $types,
    ...$params
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
/* -------------------------
   WATCHLIST IDS
--------------------------*/
$wlStmt = mysqli_prepare($conn, "SELECT movie_id FROM watchlist WHERE user_id = ?");
mysqli_stmt_bind_param($wlStmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($wlStmt);
$wlResult = mysqli_stmt_get_result($wlStmt);
$watchlistIds = [];
while ($row = mysqli_fetch_assoc($wlResult)) {
    $watchlistIds[] = $row['movie_id'];
}
// Fetch user's ratings
$ratingStmt = mysqli_prepare($conn, "SELECT movie_id, score FROM ratings WHERE user_id = ?");
mysqli_stmt_bind_param($ratingStmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($ratingStmt);
$ratingResult = mysqli_stmt_get_result($ratingStmt);
$userRatings = [];
while ($row = mysqli_fetch_assoc($ratingResult)) {
    $userRatings[$row['movie_id']] = $row['score'];
}
require_once "../includes/header.php";
?>
<?php if (isset($_SESSION['message'])) : ?>

    <div class="flash-message">
        <?= $_SESSION['message'] ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="page-header">
    <p class="eyebrow"><i class="fa-solid fa-film" style="margin-right:6px;"></i>Cinema Database</p>
    <h1 class="reviews-title">Movies</h1>
    <p class="reviews-sub">Explore, search and discover great films from our collection.</p>
</div>
<div class="toolbar">

  <form method="GET" class="toolbar-group">
      <input type="hidden" name="sort"  value="<?= $sort ?>">
      <input type="hidden" name="order" value="<?= $order ?>">
      <input type="hidden" name="genre" value="<?= htmlspecialchars($genre) ?>">
      <input type="text" name="search" placeholder="Search movie..."
             value="<?= htmlspecialchars($search) ?>">
      <button type="submit">Search</button>
      <?php if ($search) : ?>
          <a href="index.php" class="btn btn-delete">Clear</a>
      <?php endif; ?>
  </form>

  <form method="GET" class="toolbar-group">
      <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
      <input type="hidden" name="genre"  value="<?= htmlspecialchars($genre) ?>">
      <select name="sort">
          <option value="id"           <?= $sort=='id'           ? 'selected':'' ?>>ID</option>
          <option value="title"        <?= $sort=='title'        ? 'selected':'' ?>>Title</option>
          <option value="release_year" <?= $sort=='release_year' ? 'selected':'' ?>>Year</option>
      </select>
      <select name="order">
          <option value="ASC"  <?= $order=='ASC'  ? 'selected':'' ?>>ASC</option>
          <option value="DESC" <?= $order=='DESC' ? 'selected':'' ?>>DESC</option>
      </select>
      <button type="submit">Sort</button>
  </form>

  <form method="GET" class="toolbar-group">
      <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
      <input type="hidden" name="sort"   value="<?= $sort ?>">
      <input type="hidden" name="order"  value="<?= $order ?>">
      <select name="genre">
          <option value="">All Genres</option>
          <?php while ($genreRow = mysqli_fetch_assoc($genresResult)) : ?>
              <option value="<?= htmlspecialchars($genreRow['genre']) ?>"
                      <?= $genre==$genreRow['genre'] ? 'selected':'' ?>>
                  <?= htmlspecialchars($genreRow['genre']) ?>
              </option>
          <?php endwhile; ?>
      </select>
      <button type="submit">Filter</button>
  </form>

  <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="create.php" class="btn btn-createmovie">+ Add Movie</a>
  <?php endif; ?>

</div>
<table class="movies-table" border="1" cellpadding="10">
    <?php if (mysqli_num_rows($result) > 0) : ?>
    <tr>
        <th>Watchlist</th>
        <th>ID</th>
        <th>Title</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Your Rating</th>
        <?php if ($_SESSION['role'] === 'admin') : ?>
            <th>Actions</th>
        <?php endif; ?>
    </tr>

    <?php while ($movie = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td>
                <a href="../actions/watchlist_toggle.php?movie_id=<?= $movie['id'] ?>&from=index.php"
                class="btn <?= in_array($movie['id'], $watchlistIds) ? 'wl-btn-active' : 'wl-btn' ?>">
                    <?= in_array($movie['id'], $watchlistIds) ? '★ Saved' : '☆ Save' ?>
                </a>
            </td>
            <td><?= $movie['id'] ?></td>
            <td><?= htmlspecialchars($movie['title']) ?></td>
            <td><?= htmlspecialchars($movie['genre']) ?></td>
            <td><?= $movie['release_year'] ?></td>
            <td>
                <form method="POST" action="../actions/rate_movie.php">
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">
                    <input type="hidden" name="from" value="index.php">
                    <select name="score" style="background:var(--bg3);border:1px solid var(--border);border-radius:8px;color:var(--text);padding:4px 8px;font-size:12px;">
                        <?php for ($i = 1; $i <= 10; $i++) : ?>
                            <option value="<?= $i ?>" <?= (isset($userRatings[$movie['id']]) && $userRatings[$movie['id']] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="<?= isset($userRatings[$movie['id']]) ? 'rerate-btn-update' : 'rerate-btn-rate' ?>">
                        <?= isset($userRatings[$movie['id']]) ? '★ Update' : '☆ Rate' ?>
                    </button>
                </form>
            </td>
            <?php if ($_SESSION['role'] === 'admin') : ?>
                <td>
                    <div class="actions-cell">
                        <a href="edit.php?id=<?= $movie['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="../actions/destroy.php?id=<?= $movie['id'] ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Delete this movie?')">Delete</a>
                    </div>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
    <?php else : ?>
    <p>No movies found.</p>
    <?php endif; ?>
</table>

<?php if ($totalPages > 1) : ?>
<div class="pagination-wrap">
    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&genre=<?= urlencode($genre) ?>&sort=<?= $sort ?>&order=<?= $order ?>"
           class="btn btn-number <?= $page == $i ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php require_once "../includes/footer.php"; ?>