<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin('/login.php');

$method = $_SERVER['REQUEST_METHOD'];

// GET – list rentals (all for admin, own for user)
if ($method === 'GET') {
    $status  = trim($_GET['status']  ?? '');
    $search  = trim($_GET['search']  ?? '');

    if ($_SESSION['role'] === 'admin') {
        $sql    = "SELECT r.*, u.name AS user_name, u.username, u.email,
                        e.name AS equipment_name, e.category, e.serial_number, e.image, e.daily_rate
                 FROM rentals r
                 JOIN users     u ON r.user_id      = u.id
                 JOIN equipment e ON r.equipment_id = e.id
                 WHERE 1=1";
        $params = [];
        if ($status !== '' && in_array($status, ['active','overdue','returned'])) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        if ($search !== '') {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR e.name LIKE ? OR e.serial_number LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        $sql .= " ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
    } else {
        $sql    = "SELECT r.*, u.name AS user_name, u.username,
                        e.name AS equipment_name, e.category, e.serial_number, e.image, e.daily_rate
                 FROM rentals r
                 JOIN users     u ON r.user_id      = u.id
                 JOIN equipment e ON r.equipment_id = e.id
                 WHERE r.user_id = ?";
        $params = [$_SESSION['user_id']];
        if ($status !== '' && in_array($status, ['active','overdue','returned'])) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
    }

    // mark overdue records on the fly
    $today = date('Y-m-d');
    foreach ($rows as &$row) {
        if ($row['status'] === 'active' && $row['due_date'] < $today) {
            $row['status'] = 'overdue';
            // keep DB consistent too
            $pdo->prepare("UPDATE rentals SET status='overdue' WHERE id=?")->execute([$row['id']]);
        }
    }
    unset($row);

    respond(['success' => true, 'data' => $rows]);
}

// POST – rent a piece of equipment
if ($method === 'POST') {
    $d           = json_decode(file_get_contents('php://input'), true);
    $equipmentId = intval($d['equipment_id'] ?? 0);
    $days        = intval($d['days']         ?? 7);

    if (!$equipmentId || $days < 1 || $days > 30) {
        respond(['success' => false, 'message' => 'Invalid request data.'], 400);
    }

    // enforce max 3 active rentals per user
    $activeCount = $pdo->prepare(
        "SELECT COUNT(*) AS n FROM rentals WHERE user_id = ? AND status IN ('active','overdue')"
    );
    $activeCount->execute([$_SESSION['user_id']]);
    if ($activeCount->fetch()['n'] >= 3) {
        respond(['success' => false, 'message' => 'You have reached the 3-item rental limit. Please return an item first.'], 400);
    }

    // check equipment availability
    $equip = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
    $equip->execute([$equipmentId]);
    $equipment = $equip->fetch();

    if (!$equipment) respond(['success' => false, 'message' => 'Vehicle not found.'], 404);
    if ($equipment['available_qty'] < 1) {
        respond(['success' => false, 'message' => 'This vehicle is currently unavailable.'], 400);
    }

    // prevent duplicate rental of the same item
    $dup = $pdo->prepare(
        "SELECT id FROM rentals WHERE user_id = ? AND equipment_id = ? AND status IN ('active','overdue')"
    );
    $dup->execute([$_SESSION['user_id'], $equipmentId]);
    if ($dup->fetch()) {
        respond(['success' => false, 'message' => 'You are already renting this vehicle.'], 400);
    }

    $rentDate = date('Y-m-d');
    $dueDate  = date('Y-m-d', strtotime("+$days days"));

    $pdo->beginTransaction();
    try {
        $pdo->prepare(
            "INSERT INTO rentals (user_id, equipment_id, rent_qty, rent_date, due_date, status)
             VALUES (?, ?, 1, ?, ?, 'active')"
        )->execute([$_SESSION['user_id'], $equipmentId, $rentDate, $dueDate]);

        $pdo->prepare(
            "UPDATE equipment SET available_qty = available_qty - 1 WHERE id = ?"
        )->execute([$equipmentId]);

        $pdo->commit();
        respond(['success' => true, 'message' => "Rented \"{$equipment['name']}\" for $days day(s). Return by: $dueDate"]);
    } catch (Exception $e) {
        $pdo->rollBack();
        respond(['success' => false, 'message' => 'Failed to process rental. Please try again.'], 500);
    }
}

// PUT – return equipment
if ($method === 'PUT') {
    $d        = json_decode(file_get_contents('php://input'), true);
    $rentalId = intval($d['rental_id'] ?? 0);

    if (!$rentalId) respond(['success' => false, 'message' => 'Invalid rental ID.'], 400);

    $rental = $pdo->prepare("SELECT * FROM rentals WHERE id = ?");
    $rental->execute([$rentalId]);
    $r = $rental->fetch();

    if (!$r) respond(['success' => false, 'message' => 'Rental record not found.'], 404);

    // only the renter or an admin can process the return
    if ($_SESSION['role'] !== 'admin' && intval($r['user_id']) !== intval($_SESSION['user_id'])) {
        respond(['success' => false, 'message' => 'Unauthorised.'], 403);
    }
    if ($r['status'] === 'returned') {
        respond(['success' => false, 'message' => 'This vehicle has already been returned.'], 400);
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare(
            "UPDATE rentals SET status='returned', return_date=? WHERE id=?"
        )->execute([date('Y-m-d'), $rentalId]);

        $pdo->prepare(
            "UPDATE equipment SET available_qty = available_qty + 1 WHERE id = ?"
        )->execute([$r['equipment_id']]);

        $pdo->commit();
        respond(['success' => true, 'message' => 'Vehicle returned successfully.']);
    } catch (Exception $e) {
        $pdo->rollBack();
        respond(['success' => false, 'message' => 'Failed to process return. Please try again.'], 500);
    }
}

// DELETE – remove a rental record (admin only)
if ($method === 'DELETE') {
    requireAdmin();
    $id = intval($_GET['id'] ?? 0);
    if (!$id) respond(['success' => false, 'message' => 'Invalid rental ID.'], 400);

    $rental = $pdo->prepare("SELECT * FROM rentals WHERE id = ?");
    $rental->execute([$id]);
    $r = $rental->fetch();
    if (!$r) respond(['success' => false, 'message' => 'Rental record not found.'], 404);

    $pdo->beginTransaction();
    try {
        // if rental was active/overdue, restore availability
        if ($r['status'] !== 'returned') {
            $pdo->prepare("UPDATE equipment SET available_qty = available_qty + 1 WHERE id = ?")
                ->execute([$r['equipment_id']]);
        }
        $pdo->prepare("DELETE FROM rentals WHERE id = ?")->execute([$id]);
        $pdo->commit();
        respond(['success' => true, 'message' => 'Rental record deleted.']);
    } catch (Exception $e) {
        $pdo->rollBack();
        respond(['success' => false, 'message' => 'Failed to delete rental record.'], 500);
    }
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
