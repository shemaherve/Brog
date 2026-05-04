<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/functions.php';

require_admin_json();

$action = $_GET['action'] ?? '';

global $conn;

switch ($action) {
    case 'list_categories':
        $categories = fetch_categories($conn);
        json_response(true, 'Categories loaded.', $categories);
        break;

    case 'list_posts':
        $posts = fetch_posts($conn, []);
        json_response(true, 'Posts loaded.', $posts);
        break;

    case 'create_category':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(false, 'Invalid method.', null, 405);
        }

        $data = request_data();
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            json_response(false, 'Category name is required.', null, 400);
        }

        $stmt = mysqli_prepare($conn, 'SELECT id FROM categories WHERE name = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && mysqli_fetch_assoc($result)) {
            json_response(false, 'Category already exists.', null, 400);
        }

        $stmt = mysqli_prepare($conn, 'INSERT INTO categories (name) VALUES (?)');
        mysqli_stmt_bind_param($stmt, 's', $name);
        if (!mysqli_stmt_execute($stmt)) {
            json_response(false, 'Unable to create category.', null, 500);
        }

        json_response(true, 'Category created.', ['id' => mysqli_insert_id($conn), 'name' => $name], 201);
        break;

    case 'delete_category':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(false, 'Invalid method.', null, 405);
        }

        $data = request_data();
        $id = (int) ($data['id'] ?? 0);
        if ($id <= 0) {
            json_response(false, 'Invalid category id.', null, 400);
        }

        $stmt = mysqli_prepare($conn, 'SELECT id FROM categories WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (!$result || !mysqli_fetch_assoc($result)) {
            json_response(false, 'Category not found.', null, 404);
        }

        $stmt = mysqli_prepare($conn, 'DELETE FROM categories WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (!mysqli_stmt_execute($stmt)) {
            json_response(false, 'Unable to delete category.', null, 500);
        }

        json_response(true, 'Category deleted.');
        break;

    case 'delete_post':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            json_response(false, 'Invalid method.', null, 405);
        }

        $data = request_data();
        $id = (int) ($data['id'] ?? 0);
        if ($id <= 0) {
            json_response(false, 'Invalid post id.', null, 400);
        }

        $stmt = mysqli_prepare($conn, 'SELECT file_path FROM posts WHERE id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        if (!$row) {
            json_response(false, 'Post not found.', null, 404);
        }

        if (!empty($row['file_path'])) {
            delete_file_path($row['file_path']);
        }

        $stmt = mysqli_prepare($conn, 'DELETE FROM posts WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (!mysqli_stmt_execute($stmt)) {
            json_response(false, 'Unable to delete post.', null, 500);
        }

        json_response(true, 'Post deleted.');
        break;

    default:
        json_response(false, 'Invalid action.', null, 400);
}
