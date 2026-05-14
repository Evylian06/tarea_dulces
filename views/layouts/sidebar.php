<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$user = getCurrentUser();
$items = [
    ['dashboard', 'dashboard', 'Dashboard', app_url('views/dashboard/index.php?page=dashboard')],
    ['clients', 'people', 'Clientes', app_url('views/clients/index.php?page=clients')],
    ['trainers', 'sports', 'Entrenadores', app_url('views/trainers/index.php?page=trainers')],
    ['products', 'fitness_center', 'Planes', app_url('views/products/index.php?page=products')],
    ['orders', 'card_membership', 'Membresias', app_url('views/orders/index.php?page=orders')],
    ['attendance', 'fact_check', 'Asistencias', app_url('views/attendance/index.php?page=attendance')],
    ['payments', 'payments', 'Pagos', app_url('views/payments/index.php?page=payments')],
    ['reports', 'bar_chart', 'Reportes', app_url('views/reports/index.php?page=reports')],
];
?>

<nav class="mobile-nav">
    <div class="mobile-nav-container">
        <ul class="nav-menu">
            <?php foreach (array_slice($items, 0, 5) as $item): ?>
                <li><a href="<?php echo $item[3]; ?>" class="<?php echo $current_page == $item[0] ? 'active' : ''; ?>"><span class="material-icons"><?php echo $item[1]; ?></span><span><?php echo $item[2]; ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<aside class="sidebar">
    <div class="sidebar-header">
        <div class="brand-mark">
            <span class="brand-icon material-icons">fitness_center</span>
            <div class="brand-text">
                <strong>EVYAN Fitness</strong>
                <span>Gestion de gimnasio</span>
            </div>
        </div>
        <div class="user-chip">
            <span class="material-icons">account_circle</span>
            <div>
                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                <span><?php echo htmlspecialchars($user['role']); ?></span>
            </div>
        </div>
    </div>
    <ul class="sidebar-menu">
        <?php foreach ($items as $item): ?>
            <li>
                <a href="<?php echo $item[3]; ?>" class="<?php echo $current_page == $item[0] ? 'active' : ''; ?>">
                    <span class="material-icons"><?php echo $item[1]; ?></span>
                    <?php echo $item[2]; ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li class="menu-divider">
            <a href="<?php echo app_url('controllers/AuthController.php?action=logout'); ?>">
                <span class="material-icons">logout</span>
                Cerrar Sesion
            </a>
        </li>
    </ul>
</aside>
