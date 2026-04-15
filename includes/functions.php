<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base(string $path = ''): string {
    return BASE_PATH . $path;
}

function requireLogin(string $fallback = ''): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . base($fallback ?: '/login.php'));
        exit;
    }
}

function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . base('/user/index.php'));
        exit;
    }
}

function requireUser(): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: ' . base('/admin/index.php'));
        exit;
    }
}

function respond(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function currentUser(): array {
    return [
        'id'   => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['name']    ?? '',
        'role' => $_SESSION['role']    ?? '',
    ];
}
