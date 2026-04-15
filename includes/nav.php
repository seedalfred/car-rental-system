<?php
$_role = $_SESSION['role'] ?? '';
$_page = basename($_SERVER['PHP_SELF']);
$_dir  = basename(dirname($_SERVER['PHP_SELF']));
$_name = htmlspecialchars($_SESSION['name'] ?? '');
$_base = BASE_PATH;

function sidebarLink(string $href, string $label, string $icon, string $page, string $dir): string {
    $basename = basename($href);
    $hrefDir  = str_contains($href, '/admin/') ? 'admin' : (str_contains($href, '/user/') ? 'user' : '');
    $active   = ($basename === $page && $hrefDir === $dir);
    $cls      = $active ? 'bg-amber-500/10 text-amber-400 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/5';
    return "<a href=\"$href\" class=\"$cls flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition\"><i class=\"$icon text-base w-5 text-center\"></i><span>$label</span></a>";
}
?>
<?php if ($_role === 'admin'): ?>
<!-- Admin Sidebar -->
<aside id="sidebar" class="fixed left-0 top-0 w-64 h-full bg-slate-900 border-r border-slate-800 z-50 flex flex-col transition-transform -translate-x-full lg:translate-x-0">
    <!-- Logo -->
    <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-800 shrink-0">
        <div class="w-8 h-8 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">DR</div>
        <span class="text-lg font-bold text-white">DriveRent</span>
    </div>

    <!-- User Profile -->
    <div class="px-5 py-4 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-500/20 rounded-full flex items-center justify-center text-amber-400 font-bold text-sm"><?= strtoupper(substr($_name, 0, 2)) ?></div>
            <div>
                <p class="text-sm font-medium text-white"><?= $_name ?></p>
                <p class="text-xs text-amber-400">Administrator</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-2 px-4">Menu</p>
        <?= sidebarLink("$_base/admin/index.php",     'Dashboard',  'ri-dashboard-3-line', $_page, $_dir) ?>
        <?= sidebarLink("$_base/admin/equipment.php", 'Vehicles',   'ri-roadster-line',    $_page, $_dir) ?>
        <?= sidebarLink("$_base/admin/rentals.php",   'Rentals',    'ri-key-line',         $_page, $_dir) ?>
        <?= sidebarLink("$_base/admin/users.php",     'Customers',  'ri-group-line',       $_page, $_dir) ?>
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mt-6 mb-2 px-4">General</p>
        <a href="<?= $_base ?>/" class="text-slate-300 hover:text-white hover:bg-white/5 flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition"><i class="ri-home-line text-base w-5 text-center"></i><span>Home Page</span></a>
        <a href="<?= $_base ?>/logout.php" class="text-slate-300 hover:text-white hover:bg-white/5 flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition"><i class="ri-logout-box-r-line text-base w-5 text-center"></i><span>Logout</span></a>
    </nav>

    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-slate-800">
        <div class="bg-amber-500/10 rounded-lg p-3">
            <p class="text-xs text-amber-400 font-medium">DriveRent Admin</p>
            <p class="text-[10px] text-slate-400 mt-1">Car Rental Management</p>
        </div>
    </div>
</aside>

<!-- Mobile sidebar toggle -->
<button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden fixed top-4 left-4 z-[60] bg-slate-800 text-white p-2 rounded-lg shadow-lg">
    <i class="ri-menu-line text-lg"></i>
</button>

<!-- Top bar for admin -->
<header class="lg:ml-64 bg-slate-900/80 backdrop-blur border-b border-slate-800 sticky top-0 z-40">
    <div class="flex items-center justify-between px-6 h-14">
        <div class="lg:hidden w-10"></div>
        <h2 class="text-sm font-medium text-slate-300">
            <?php
            $titles = ['index.php'=>'Dashboard','equipment.php'=>'Vehicles','rentals.php'=>'Rentals','users.php'=>'Customers'];
            echo $titles[$_page] ?? 'Admin';
            ?>
        </h2>
        <div class="flex items-center gap-3">
            <span class="text-xs px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 font-medium">Admin</span>
        </div>
    </div>
</header>
<?php else: ?>
<!-- User Top Nav -->
<nav class="bg-slate-900 border-b border-slate-800 shadow-lg">
    <div class="max-w-7xl mx-auto px-5 h-14 flex items-center justify-between">
        <div class="flex items-center gap-8">
            <a href="<?= $_base ?>/user/index.php" class="flex items-center gap-2 font-bold text-white text-base">
                <div class="w-7 h-7 bg-gradient-to-br from-amber-500 to-amber-600 rounded flex items-center justify-center text-white text-xs font-bold">DR</div>
                DriveRent
            </a>
            <div class="hidden sm:flex gap-1">
                <?php
                $bp = $_page;
                $uBase = "$_base/user";
                ?>
                <a href="<?= $uBase ?>/index.php" class="<?= $bp==='index.php'?'bg-amber-500/10 text-amber-400 font-semibold':'text-slate-300 hover:text-white hover:bg-white/5' ?> px-4 py-2 rounded-lg text-sm transition">Browse Cars</a>
                <a href="<?= $uBase ?>/rentals.php" class="<?= $bp==='rentals.php'?'bg-amber-500/10 text-amber-400 font-semibold':'text-slate-300 hover:text-white hover:bg-white/5' ?> px-4 py-2 rounded-lg text-sm transition">My Rentals</a>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-slate-400 text-sm hidden sm:block"><?= $_name ?></span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-700 text-slate-300"><?= ucfirst($_role) ?></span>
            <a href="<?= $_base ?>/logout.php" class="text-sm text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded transition">Logout</a>
        </div>
    </div>
</nav>
<?php endif; ?>
