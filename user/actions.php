<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/functions.php';

$action = $_GET['action'] ?? '';

global $conn;

switch ($action) {
    case 'list_categories':
        $categories = fetch_categories($conn);
        json_response(true, 'Categories loaded.', $categories);
        break;

    case 'list_posts':
        $filters = [
            'category_id' => $_GET['category_id'] ?? null,
            'author_id' => $_GET['author_id'] ?? null,
        ];
        $posts = fetch_posts($conn, $filters);
        json_response(true, 'Posts loaded.', $posts);
        break;

    case 'create_post':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(false, 'Invalid method.', null, 405);
        }

        require_login_json();
        $user = current_user();

        $title = trim((string) ($_POST['title'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0);

        if ($title === '' || $content === '' || $categoryId <= 0) {
            json_response(false, 'Title, content, and category are required.', null, 400);
        }

        $stmt = mysqli_prepare($conn, 'SELECT id FROM categories WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $categoryId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (!$result || !mysqli_fetch_assoc($result)) {
            json_response(false, 'Category not found.', null, 400);
        }

        $error = null;
        $filePath = null;
        if (isset($_FILES['file'])) {
            $filePath = store_upload($_FILES['file'], $error);
        }
        if ($error) {
            json_response(false, $error, null, 400);
        }

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO posts (title, content, category_id, file_path, author_id) VALUES (?, ?, ?, ?, ?)'
        );
        $authorId = (int) ($user['id'] ?? 0);
        mysqli_stmt_bind_param($stmt, 'ssisi', $title, $content, $categoryId, $filePath, $authorId);
        if (!mysqli_stmt_execute($stmt)) {
            json_response(false, 'Unable to create post.', null, 500);
        }

        $post = fetch_post_by_id($conn, (int) mysqli_insert_id($conn));
        json_response(true, 'Post created.', $post, 201);
        break;

    default:
        json_response(false, 'Invalid action.', null, 400);
}
