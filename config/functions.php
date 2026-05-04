<?php
declare(strict_types=1);

require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function app_url(string $path = ''): string
{
    $base = rtrim(APP_URL, '/');
    if ($path === '') {
        return $base;
    }

    return $base . '/' . ltrim($path, '/');
}

function json_response(bool $success, string $message, $data = null, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');

    $payload = [
        'success' => $success,
        'message' => $message,
    ];

    if ($data !== null) {
        $payload['data'] = $data;
    }

    echo json_encode($payload);
    exit;
}

function get_json_input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function request_data(): array
{
    $data = get_json_input();
    if (!empty($_POST)) {
        $data = array_merge($data, $_POST);
    }

    return $data;
}

function encrypt_value(string $plaintext): string
{
    $ivLength = openssl_cipher_iv_length(ENCRYPTION_CIPHER);
    $iv = random_bytes($ivLength);
    $key = hash('sha256', ENCRYPTION_KEY, true);

    $cipher = openssl_encrypt(
        $plaintext,
        ENCRYPTION_CIPHER,
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    return base64_encode($iv) . ':' . base64_encode((string) $cipher);
}

function decrypt_value(string $payload): ?string
{
    $parts = explode(':', $payload, 2);
    if (count($parts) !== 2) {
        return null;
    }

    $iv = base64_decode($parts[0], true);
    $cipher = base64_decode($parts[1], true);
    if ($iv === false || $cipher === false) {
        return null;
    }

    $key = hash('sha256', ENCRYPTION_KEY, true);
    $plain = openssl_decrypt(
        $cipher,
        ENCRYPTION_CIPHER,
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    return $plain === false ? null : $plain;
}

function email_hash(string $email): string
{
    return hash('sha256', strtolower(trim($email)));
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: ' . app_url('login.php'));
        exit;
    }
}

function require_admin(): void
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'ADMIN') {
        header('Location: ' . app_url('login.php'));
        exit;
    }
}

function require_login_json(): void
{
    if (!current_user()) {
        json_response(false, 'Unauthorized.', null, 401);
    }
}

function require_admin_json(): void
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'ADMIN') {
        json_response(false, 'Forbidden.', null, 403);
    }
}

function file_url(?string $path): ?string
{
    if ($path === null || $path === '') {
        return null;
    }

    if (strpos($path, 'http') === 0) {
        return $path;
    }

    return app_url($path);
}

function bind_params(mysqli_stmt $stmt, string $types, array $params): void
{
    $bind = [];
    $bind[] = $types;
    foreach ($params as $key => $value) {
        $bind[] = &$params[$key];
    }

    call_user_func_array('mysqli_stmt_bind_param', $bind);
}

function fetch_categories(mysqli $conn): array
{
    $result = mysqli_query($conn, 'SELECT * FROM categories ORDER BY created_at DESC');
    if (!$result) {
        return [];
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function map_post_row(array $row): array
{
    $author = [
        'id' => (int) $row['u_id'],
        'name' => $row['u_name'],
        'email' => decrypt_value($row['u_email_encrypted']) ?? '',
        'role' => $row['u_role'],
        'created_at' => $row['u_created_at'],
    ];

    $category = null;
    if ($row['c_id'] !== null) {
        $category = [
            'id' => (int) $row['c_id'],
            'name' => $row['c_name'],
            'created_at' => $row['c_created_at'],
        ];
    }

    return [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'content' => $row['content'],
        'category_id' => $row['category_id'] !== null ? (int) $row['category_id'] : null,
        'file_url' => file_url($row['file_path']),
        'author_id' => (int) $row['author_id'],
        'created_at' => $row['created_at'],
        'author' => $author,
        'category' => $category,
    ];
}

function fetch_posts(mysqli $conn, array $filters = []): array
{
    $sql = 'SELECT
                p.id,
                p.title,
                p.content,
                p.category_id,
                p.file_path,
                p.author_id,
                p.created_at,
                u.id AS u_id,
                u.name AS u_name,
                u.email_encrypted AS u_email_encrypted,
                u.role AS u_role,
                u.created_at AS u_created_at,
                c.id AS c_id,
                c.name AS c_name,
                c.created_at AS c_created_at
            FROM posts p
            JOIN users u ON p.author_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE 1 = 1';

    $params = [];
    $types = '';

    if (!empty($filters['category_id'])) {
        $sql .= ' AND p.category_id = ?';
        $types .= 'i';
        $params[] = (int) $filters['category_id'];
    }

    if (!empty($filters['author_id'])) {
        $sql .= ' AND p.author_id = ?';
        $types .= 'i';
        $params[] = (int) $filters['author_id'];
    }

    $sql .= ' ORDER BY p.created_at DESC';

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return [];
    }

    if ($types !== '') {
        bind_params($stmt, $types, $params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        return [];
    }

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    $posts = [];
    foreach ($rows as $row) {
        $posts[] = map_post_row($row);
    }

    return $posts;
}

function fetch_post_by_id(mysqli $conn, int $id): ?array
{
    $sql = 'SELECT
                p.id,
                p.title,
                p.content,
                p.category_id,
                p.file_path,
                p.author_id,
                p.created_at,
                u.id AS u_id,
                u.name AS u_name,
                u.email_encrypted AS u_email_encrypted,
                u.role AS u_role,
                u.created_at AS u_created_at,
                c.id AS c_id,
                c.name AS c_name,
                c.created_at AS c_created_at
            FROM posts p
            JOIN users u ON p.author_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
            LIMIT 1';

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        return null;
    }

    $row = mysqli_fetch_assoc($result);
    return $row ? map_post_row($row) : null;
}

function store_upload(array $file, ?string &$error = null): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'File upload failed.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $extension = pathinfo((string) $file['name'], PATHINFO_EXTENSION);
    $safeBase = bin2hex(random_bytes(8));
    $filename = $safeBase . ($extension ? '.' . $extension : '');
    $destination = rtrim(UPLOAD_DIR, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $error = 'Unable to store uploaded file.';
        return null;
    }

    return '/Asset/uploads/' . $filename;
}

function delete_file_path(?string $path): void
{
    if ($path === null || $path === '') {
        return;
    }

    $fullPath = dirname(__DIR__) . $path;
    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}
