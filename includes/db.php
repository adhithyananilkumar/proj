<?php
require_once __DIR__ . '/config.php';

$mysqli = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$mysqli) {
    http_response_code(500);
    die('Database connection failed: ' . mysqli_connect_error());
}

// Ensure utf8mb4 for emojis and wide chars
mysqli_set_charset($mysqli, 'utf8mb4');
