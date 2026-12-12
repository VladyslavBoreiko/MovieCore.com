<?php

session_start();

require_once "../config/db.php";

/* -------------------------
   GET DATA
-------------------------- */

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

/* -------------------------
   VALIDATION
-------------------------- */

if (
    empty($username) ||
    empty($email) ||
    empty($password)
) {

    $_SESSION['message'] = "Fill all fields.";

    header("Location: ../pages/register.php");

    exit();
}

/* -------------------------
   CHECK EMAIL
-------------------------- */

$checkStmt = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE email = ?"
);

mysqli_stmt_bind_param(
    $checkStmt,
    "s",
    $email
);

mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($checkResult) > 0) {

    $_SESSION['message'] = "Email already exists.";

    header("Location: ../pages/register.php");

    exit();
}

/* -------------------------
   HASH PASSWORD
-------------------------- */

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);
/* -------------------------
   CHECK USERNAME
-------------------------- */

$usernameStmt = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE username = ?"
);

mysqli_stmt_bind_param(
    $usernameStmt,
    "s",
    $username
);

mysqli_stmt_execute($usernameStmt);

$usernameResult = mysqli_stmt_get_result($usernameStmt);

if (mysqli_num_rows($usernameResult) > 0) {

    $_SESSION['message'] = "Username already taken.";

    header("Location: ../pages/register.php");

    exit();
}
/* -------------------------
   INSERT USER
-------------------------- */

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users
    (username, email, password)
    VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $username,
    $email,
    $hashedPassword
);

if (mysqli_stmt_execute($stmt)) {

    $newId = mysqli_insert_id($conn);

    $_SESSION['user_id'] = $newId;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'user';

    $_SESSION['message'] = "Welcome, $username! Account created successfully.";

    header("Location: ../pages/hall.php");

    exit();

} else {

    $_SESSION['message'] = "Registration failed.";

    header("Location: ../pages/register.php");

    exit();
}