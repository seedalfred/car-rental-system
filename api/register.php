<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$d        = json_decode(file_get_contents('php://input'), true);
$name     = trim($d['name']     ?? '');
$email    = trim($d['email']    ?? '');
$username = trim($d['username'] ?? '');
$password = $d['password']       ?? '';

// Validate
if (!$name || !$email || !$username || !$password) {
    respond(['success' => false, 'message' => 'All fields are required.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(['success' => false, 'message' => 'Please enter a valid email address.'], 400);
}
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    respond(['success' => false, 'message' => 'Username may only contain letters, numbers and underscores.'], 400);
}
if (strlen($password) < 6) {
    respond(['success' => false, 'message' => 'Password must be at least 6 characters.'], 400);
}

// Check for duplicates
$check = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
$check->execute([$email, $username]);
$existing = $check->fetch();

if ($existing) {
    // identify which one conflicts
    $emailCheck = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $emailCheck->execute([$email]);
    if ($emailCheck->fetch()) {
        respond(['success' => false, 'message' => 'That email address is already registered.'], 409);
    }
    respond(['success' => false, 'message' => 'That username is already taken.'], 409);
}

// Create user (always role = 'user' for self-registration)
$stmt = $pdo->prepare(
    "INSERT INTO users (name, email, username, password, role) VALUES (?, ?, ?, ?, 'user')"
);
$stmt->execute([$name, $email, $username, password_hash($password, PASSWORD_DEFAULT)]);

respond(['success' => true, 'message' => 'Account created successfully.'], 201);
