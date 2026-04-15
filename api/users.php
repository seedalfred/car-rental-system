<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query(
        "SELECT id, name, email, username, role, created_at FROM users ORDER BY created_at DESC"
    );
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $d        = json_decode(file_get_contents('php://input'), true);
    $name     = trim($d['name']     ?? '');
    $email    = trim($d['email']    ?? '');
    $username = trim($d['username'] ?? '');
    $password = $d['password']       ?? '';
    $role     = $d['role']           ?? 'user';

    if (!$name || !$email || !$username || !$password) {
        respond(['success' => false, 'message' => 'All fields are required.'], 400);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(['success' => false, 'message' => 'Invalid email address.'], 400);
    }
    if (!in_array($role, ['admin', 'user'])) {
        respond(['success' => false, 'message' => 'Invalid role.'], 400);
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $check->execute([$email, $username]);
    if ($check->fetch()) {
        respond(['success' => false, 'message' => 'Email or username already in use.'], 409);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, username, password, role) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $email, $username, password_hash($password, PASSWORD_DEFAULT), $role]);

    respond(['success' => true, 'message' => 'User created.', 'id' => $pdo->lastInsertId()], 201);
}

if ($method === 'PUT') {
    $d  = json_decode(file_get_contents('php://input'), true);
    $id = intval($d['id'] ?? 0);
    if (!$id) respond(['success' => false, 'message' => 'Invalid ID.'], 400);

    $curr = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $curr->execute([$id]);
    $existing = $curr->fetch();
    if (!$existing) respond(['success' => false, 'message' => 'User not found.'], 404);

    $name     = trim($d['name']     ?? $existing['name']);
    $email    = trim($d['email']    ?? $existing['email']);
    $username = trim($d['username'] ?? $existing['username']);
    $role     = $d['role']           ?? $existing['role'];

    if (!empty($d['password'])) {
        $hash = password_hash($d['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "UPDATE users SET name=?, email=?, username=?, password=?, role=? WHERE id=?"
        );
        $stmt->execute([$name, $email, $username, $hash, $role, $id]);
    } else {
        $stmt = $pdo->prepare(
            "UPDATE users SET name=?, email=?, username=?, role=? WHERE id=?"
        );
        $stmt->execute([$name, $email, $username, $role, $id]);
    }

    respond(['success' => true, 'message' => 'User updated.']);
}

if ($method === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) respond(['success' => false, 'message' => 'Invalid ID.'], 400);

    if ($id === intval($_SESSION['user_id'])) {
        respond(['success' => false, 'message' => 'You cannot delete your own account.'], 400);
    }

    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    respond(['success' => true, 'message' => 'User deleted.']);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
