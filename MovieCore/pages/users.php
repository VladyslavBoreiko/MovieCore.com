<?php
session_start();
require_once "../config/db.php";
require_once "../includes/admin.php";
require_once "../includes/header.php";

/* -------------------------
   SEARCH
-------------------------- */
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

/* -------------------------
   FETCH USERS
-------------------------- */
if ($search) {
    $stmt = mysqli_prepare($conn,
        "SELECT u.*,
                (SELECT COUNT(*) FROM reviews r WHERE r.user_id = u.id) as review_count,
                (SELECT COUNT(*) FROM watchlist w WHERE w.user_id = u.id) as watchlist_count,
                (SELECT COUNT(*) FROM ratings rt WHERE rt.user_id = u.id) as rating_count
         FROM users u
         WHERE u.username LIKE ? OR u.email LIKE ?
         ORDER BY u.id DESC"
    );
    $like = "%$search%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
} else {
    $stmt = mysqli_prepare($conn,
        "SELECT u.*,
                (SELECT COUNT(*) FROM reviews r WHERE r.user_id = u.id) as review_count,
                (SELECT COUNT(*) FROM watchlist w WHERE w.user_id = u.id) as watchlist_count,
                (SELECT COUNT(*) FROM ratings rt WHERE rt.user_id = u.id) as rating_count
         FROM users u
         ORDER BY u.id DESC"
    );
}
mysqli_stmt_execute($stmt);
$users = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($users);

/* -------------------------
   CHANGE ROLE ACTION
-------------------------- */
if (isset($_GET['set_role']) && isset($_GET['uid'])) {
    $newRole = $_GET['set_role'] === 'admin' ? 'admin' : 'user';
    $uid = (int) $_GET['uid'];
    if ($uid !== $_SESSION['user_id']) {
        $upd = mysqli_prepare($conn, "UPDATE users SET role = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "si", $newRole, $uid);
        mysqli_stmt_execute($upd);
        $_SESSION['message'] = "Role updated successfully.";
    } else {
        $_SESSION['message'] = "You cannot change your own role.";
    }
    header("Location: users.php");
    exit();
}

/* -------------------------
   DELETE USER ACTION
-------------------------- */
if (isset($_GET['delete']) && (int)$_GET['delete'] !== $_SESSION['user_id']) {
    $uid = (int) $_GET['delete'];
    $del = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($del, "i", $uid);
    mysqli_stmt_execute($del);
    $_SESSION['message'] = "User deleted.";
    header("Location: users.php");
    exit();
}
?>
    <?php if (isset($_SESSION['message'])) : ?>
        <div class="flash-message"><?= $_SESSION['message'] ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="page-header">
        <p class="eyebrow"><i class="fa-solid fa-shield-halved" style="margin-right:6px;color:#a78bfa"></i>Admin Panel</p>
        <h1 class="reviews-title">Users</h1>
        <p class="reviews-sub"><?= $total ?> member<?= $total !== 1 ? 's' : '' ?> registered</p>
    </div>

    <!-- Search -->
    <form method="GET" class="toolbar" style="margin-bottom:24px;">
        <div class="toolbar-group">
            <input type="text" name="search" placeholder="Search by username or email..."
                value="<?= htmlspecialchars($search) ?>" style="width:280px;">
            <button type="submit">Search</button>
            <?php if ($search) : ?>
                <a href="users.php" class="btn btn-delete">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Users table -->
    <table class="users-table">
        <tr>
            <th>Avatar</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Reviews</th>
            <th>Watchlist</th>
            <th>Ratings</th>
            <th>Actions</th>
        </tr>
        <?php while ($user = mysqli_fetch_assoc($users)) : ?>
        <tr>
            <td>
                <div class="user-avatar-sm">
                    <?= strtoupper(substr($user['username'], 0, 2)) ?>
                </div>
            </td>
            <td style="font-weight:500;color:#fff;"><?= htmlspecialchars($user['username']) ?></td>
            <td style="color:var(--muted);font-size:13px;"><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <?php if ($user['role'] === 'admin') : ?>
                    <span class="role-badge role-admin">Admin</span>
                <?php else : ?>
                    <span class="role-badge role-user">User</span>
                <?php endif; ?>
            </td>
            <td style="text-align:center;"><?= $user['review_count'] ?></td>
            <td style="text-align:center;"><?= $user['watchlist_count'] ?></td>
            <td style="text-align:center;"><?= $user['rating_count'] ?></td>
            <td>
                <?php if ($user['id'] !== $_SESSION['user_id']) : ?>
                    <?php if ($user['role'] !== 'admin') : ?>
                        <a href="users.php?set_role=admin&uid=<?= $user['id'] ?>"
                        class="btn-role-promote"
                        onclick="return confirm('Promote to admin?')">↑ Admin</a>
                    <?php else : ?>
                        <a href="users.php?set_role=user&uid=<?= $user['id'] ?>"
                        class="btn-role-demote"
                        onclick="return confirm('Demote to user?')">↓ User</a>
                    <?php endif; ?>
                    <a href="users.php?delete=<?= $user['id'] ?>"
                    class="btn btn-delete"
                    style="font-size:12px;padding:6px 14px;"
                    onclick="return confirm('Delete this user?')">Delete</a>
                <?php else : ?>
                    <span style="font-size:15px;color:var(--muted);font-weight: bold;padding-left:10px">You</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div style="padding-bottom:80px;"></div>

<?php require_once "../includes/footer.php"; ?>