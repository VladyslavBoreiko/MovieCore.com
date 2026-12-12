<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    $_SESSION['message'] = "Please login first.";

    header("Location: ../pages/login.php");

    exit;
}