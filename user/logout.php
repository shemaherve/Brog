<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/functions.php';

session_unset();
session_destroy();

header('Location: ' . app_url('login.php'));
exit;
