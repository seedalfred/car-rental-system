<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();

// fetch quick stats for the dashboard
$totalCars    = $pdo->query("SELECT COUNT(*) FROM equipment")->fetchColumn();
$totalUsers   = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$activeRents  = $pdo->query("SELECT COUNT(*) FROM rentals WHERE status IN ('active','overdue')")->fetchColumn();
$overdueRents = $pdo->query("SELECT COUNT(*) FROM rentals WHERE status='overdue'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(e.daily_rate * DATEDIFF(r.due_date, r.rent_date)),0) FROM rentals r JOIN equipment e ON r.equipment_id=e.id WHERE r.status IN ('active','returned')")->fetchColumn();

$recentRentals = $pdo->query(
    "SELECT r.*, u.name AS user_name, e.name AS equipment_name
     FROM rentals r
     JOIN users u     ON r.user_id = u.id
     JOIN equipment e ON r.equipment_id = e.id
     ORDER BY r.created_at DESC LIMIT 8"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – DriveRent Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
</head>
<body class="bg-slate-950 min-h-screen text-white">

<?php include '../includes/nav.php'; ?>

<div class="lg:ml-64 p-6">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Dashboard</h1>
        <p class="text-slate-400 text-sm">Car rental system overview</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wide">Total Vehicles</span>
                <div class="w-9 h-9 bg-amber-500/10 rounded-lg flex items-center justify-center">
                    <i class="ri-roadster-line text-amber-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-white"><?= $totalCars ?></p>
            <p class="text-xs text-slate-500 mt-1">Cars in fleet</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wide">Customers</span>
                <div class="w-9 h-9 bg-blue-500/10 rounded-lg flex items-center justify-center">
                    <i class="ri-group-line text-blue-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-white"><?= $totalUsers ?></p>
            <p class="text-xs text-slate-500 mt-1">Registered users</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wide">Active Rentals</span>
                <div class="w-9 h-9 bg-green-500/10 rounded-lg flex items-center justify-center">
                    <i class="ri-key-line text-green-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-amber-400"><?= $activeRents ?></p>
            <p class="text-xs text-slate-500 mt-1">Currently rented</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wide">Overdue</span>
                <div class="w-9 h-9 bg-red-500/10 rounded-lg flex items-center justify-center">
                    <i class="ri-error-warning-line text-red-400"></i>
                </div>
            </div>
            <p class="text-2xl font-bold <?= $overdueRents > 0 ? 'text-red-400' : 'text-white' ?>"><?= $overdueRents ?></p>
            <p class="text-xs text-slate-500 mt-1">Past due date</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <a href="<?= BASE_PATH ?>/admin/equipment.php" class="flex items-center gap-4 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-slate-900 rounded-xl p-5 transition group">
            <div class="w-11 h-11 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                <i class="ri-roadster-line text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-sm">Manage Vehicles</p>
                <p class="text-slate-800/70 text-xs">Add, edit or remove cars</p>
            </div>
            <i class="ri-arrow-right-s-line ml-auto text-lg group-hover:translate-x-1 transition-transform"></i>
        </a>
        <a href="<?= BASE_PATH ?>/admin/users.php" class="flex items-center gap-4 bg-slate-800 hover:bg-slate-700 text-white rounded-xl p-5 transition border border-slate-700 group">
            <div class="w-11 h-11 bg-slate-600 rounded-lg flex items-center justify-center shrink-0">
                <i class="ri-group-line text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-sm">Manage Customers</p>
                <p class="text-slate-400 text-xs">View & manage accounts</p>
            </div>
            <i class="ri-arrow-right-s-line ml-auto text-lg group-hover:translate-x-1 transition-transform"></i>
        </a>
        <a href="<?= BASE_PATH ?>/" class="flex items-center gap-4 bg-slate-800 hover:bg-slate-700 text-white rounded-xl p-5 transition border border-slate-700 group">
            <div class="w-11 h-11 bg-slate-600 rounded-lg flex items-center justify-center shrink-0">
                <i class="ri-home-line text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-sm">Landing Page</p>
                <p class="text-slate-400 text-xs">View public website</p>
            </div>
            <i class="ri-arrow-right-s-line ml-auto text-lg group-hover:translate-x-1 transition-transform"></i>
        </a>
    </div>

    <!-- Recent Rentals Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
            <h2 class="font-semibold text-white text-sm">Recent Rentals</h2>
            <span class="text-xs text-slate-500"><?= count($recentRentals) ?> records</span>
        </div>
        <?php if (empty($recentRentals)): ?>
            <p class="text-slate-500 text-sm text-center py-10">No rentals yet.</p>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">Customer</th>
                        <th class="px-5 py-3 text-left">Vehicle</th>
                        <th class="px-5 py-3 text-left">Pickup Date</th>
                        <th class="px-5 py-3 text-left">Return Date</th>
                        <th class="px-5 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php foreach ($recentRentals as $r): ?>
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-5 py-3 text-slate-200 font-medium"><?= htmlspecialchars($r['user_name']) ?></td>
                        <td class="px-5 py-3 text-slate-300"><?= htmlspecialchars($r['equipment_name']) ?></td>
                        <td class="px-5 py-3 text-slate-400"><?= $r['rent_date'] ?></td>
                        <td class="px-5 py-3 text-slate-400"><?= $r['due_date'] ?></td>
                        <td class="px-5 py-3">
                            <?php
                            $sc = ['active' => 'bg-green-500/10 text-green-400', 'returned' => 'bg-slate-500/10 text-slate-400', 'overdue' => 'bg-red-500/10 text-red-400'];
                            $cls = $sc[$r['status']] ?? 'bg-slate-500/10 text-slate-400';
                            ?>
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $cls ?>"><?= ucfirst($r['status']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
