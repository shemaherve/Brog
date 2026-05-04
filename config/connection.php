<?php
declare(strict_types=1);

require_once __DIR__ . '/Config.php';

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die('Database connection failed.');
}

mysqli_set_charset($conn, DB_CHARSET);
