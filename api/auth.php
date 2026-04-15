<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);

    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $role     = $data['role'] ?? '';

    if (!$username || !$password || !in_array($role, ['admin', 'user'])) {
        respond(['success' => false, 'message' => 'All fields are required.'], 400);
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->execute([$username, $role]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        respond(['success' => false, 'message' => 'Invalid username, password, or role.'], 401);
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];

    respond([
        'success'  => true,
        'role'     => $user['role'],
        'redirect' => BASE_PATH . ($user['role'] === 'admin' ? '/admin/index.php' : '/user/index.php')
    ]);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
