<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin('/login.php');

$method = $_SERVER['REQUEST_METHOD'];

// GET – list with optional search/filter
if ($method === 'GET') {
    $search   = trim($_GET['search'] ?? '');
    $category = trim($_GET['category'] ?? '');

    $sql    = "SELECT * FROM equipment WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $sql     .= " AND (name LIKE ? OR serial_number LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    if ($category !== '') {
        $sql     .= " AND category = ?";
        $params[] = $category;
    }
    $sql .= " ORDER BY name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    respond(['success' => true, 'data' => $stmt->fetchAll()]);
}

// POST – create new equipment
if ($method === 'POST') {
    requireAdmin();
    $d = json_decode(file_get_contents('php://input'), true);

    $name     = trim($d['name']          ?? '');
    $category = trim($d['category']      ?? '');
    $serial   = trim($d['serial_number'] ?? '');
    $cond     = $d['condition']           ?? 'good';
    $qty      = intval($d['quantity']     ?? 1);
    $rate     = floatval($d['daily_rate'] ?? 50.00);
    $image    = trim($d['image']          ?? '');
    $passengers = intval($d['passengers'] ?? 5);
    $fuel     = trim($d['fuel_type']      ?? 'Petrol');
    $trans    = trim($d['transmission']   ?? 'Automatic');

    if (!$name || !$category || !$serial) {
        respond(['success' => false, 'message' => 'Name, category and plate number are required.'], 400);
    }
    if ($qty < 1) {
        respond(['success' => false, 'message' => 'Quantity must be at least 1.'], 400);
    }
    if (!in_array($cond, ['excellent', 'good', 'fair', 'poor'])) {
        respond(['success' => false, 'message' => 'Invalid condition value.'], 400);
    }

    $check = $pdo->prepare("SELECT id FROM equipment WHERE serial_number = ?");
    $check->execute([$serial]);
    if ($check->fetch()) {
        respond(['success' => false, 'message' => 'Serial number already exists.'], 409);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO equipment (name, category, serial_number, `condition`, quantity, available_qty, daily_rate, image, passengers, fuel_type, transmission)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $category, $serial, $cond, $qty, $qty, $rate, $image ?: null, $passengers, $fuel, $trans]);

    respond(['success' => true, 'message' => 'Vehicle added.', 'id' => $pdo->lastInsertId()], 201);
}

// PUT – update existing
if ($method === 'PUT') {
    requireAdmin();
    $d  = json_decode(file_get_contents('php://input'), true);
    $id = intval($d['id'] ?? 0);

    if (!$id) respond(['success' => false, 'message' => 'Invalid ID.'], 400);

    $curr = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
    $curr->execute([$id]);
    $existing = $curr->fetch();
    if (!$existing) respond(['success' => false, 'message' => 'Equipment not found.'], 404);

    $name     = trim($d['name']          ?? $existing['name']);
    $category = trim($d['category']      ?? $existing['category']);
    $serial   = trim($d['serial_number'] ?? $existing['serial_number']);
    $cond     = $d['condition']           ?? $existing['condition'];
    $newQty   = intval($d['quantity']     ?? $existing['quantity']);
    $rate     = isset($d['daily_rate'])   ? floatval($d['daily_rate']) : ($existing['daily_rate'] ?? 50.00);
    $image    = trim($d['image']          ?? $existing['image'] ?? '');
    $passengers = intval($d['passengers'] ?? $existing['passengers'] ?? 5);
    $fuel     = trim($d['fuel_type']      ?? $existing['fuel_type'] ?? 'Petrol');
    $trans    = trim($d['transmission']   ?? $existing['transmission'] ?? 'Automatic');

    // how many are currently rented out
    $rented   = $existing['quantity'] - $existing['available_qty'];
    $newAvail = max(0, $newQty - $rented);

    $stmt = $pdo->prepare(
        "UPDATE equipment SET name=?, category=?, serial_number=?, `condition`=?, quantity=?, available_qty=?, daily_rate=?, image=?, passengers=?, fuel_type=?, transmission=? WHERE id=?"
    );
    $stmt->execute([$name, $category, $serial, $cond, $newQty, $newAvail, $rate, $image ?: null, $passengers, $fuel, $trans, $id]);

    respond(['success' => true, 'message' => 'Vehicle updated.']);
}

// DELETE – remove item
if ($method === 'DELETE') {
    requireAdmin();
    $id = intval($_GET['id'] ?? 0);
    if (!$id) respond(['success' => false, 'message' => 'Invalid ID.'], 400);

    $active = $pdo->prepare("SELECT COUNT(*) as n FROM rentals WHERE equipment_id = ? AND status = 'active'");
    $active->execute([$id]);
    if ($active->fetch()['n'] > 0) {
        respond(['success' => false, 'message' => 'Cannot delete vehicle with active rentals.'], 400);
    }

    $pdo->prepare("DELETE FROM equipment WHERE id = ?")->execute([$id]);
    respond(['success' => true, 'message' => 'Vehicle deleted.']);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
