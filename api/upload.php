<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed.'], 405);
}

if (empty($_FILES['image'])) {
    respond(['success' => false, 'message' => 'No file uploaded.'], 400);
}

$file = $_FILES['image'];
$allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (!in_array($file['type'], $allowed)) {
    respond(['success' => false, 'message' => 'Only JPG, PNG, GIF, WebP allowed.'], 400);
}

if ($file['size'] > 2 * 1024 * 1024) {
    respond(['success' => false, 'message' => 'File must be under 2MB.'], 400);
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$name = uniqid('car_') . '.' . $ext;
$dir  = __DIR__ . '/../assets/images/cars';

if (!is_dir($dir)) mkdir($dir, 0755, true);

$dest = $dir . '/' . $name;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    respond(['success' => false, 'message' => 'Failed to save file.'], 500);
}

respond(['success' => true, 'path' => 'assets/images/cars/' . $name]);
