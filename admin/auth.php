<?php
include __DIR__ . '/../config.php';
start_secure_session();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login/");
    exit;
}

$query = new Database();
