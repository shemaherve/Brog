<?php
declare(strict_types=1);

define('APP_URL', 'http://localhost/Brog');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'brog');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('ENCRYPTION_KEY', 'change_this_32_byte_key');
define('ENCRYPTION_CIPHER', 'AES-256-CBC');

define('UPLOAD_DIR', __DIR__ . '/../Asset/uploads');
define('UPLOAD_URL', APP_URL . '/Asset/uploads');
