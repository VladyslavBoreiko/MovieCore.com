<?php

session_start();

require_once "../config/db.php";

/* -------------------------
   GET DATA
-------------------------- */

$email = trim($_POST['email']);
$password = trim($_POST['password']);

/* -------------------------
   FIND USER
-------------------------- */

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE email = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/* -------------------------
   CHECK USER
-------------------------- */

if (mysqli_num_rows($result) === 1) {

    $user = mysqli_fetch_assoc($result);

    if (
        password_verify(
            $password,
            $user['password']
        )
    ) {

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];

        $_SESSION['role'] = $user['role'];

        header("Location: ../pages/hall.php");

        exit();
    }
}

/* -------------------------
   LOGIN FAILED
-------------------------- */

$_SESSION['message'] = "Invalid email or password.";

header("Location: ../pages/login.php");

exit();