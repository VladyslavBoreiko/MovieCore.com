<?php

require_once "auth.php";

if ($_SESSION['role'] !== 'admin') {

    $_SESSION['message'] = "Access denied.";

    header("Location: ../pages/index.php");

    exit;
}