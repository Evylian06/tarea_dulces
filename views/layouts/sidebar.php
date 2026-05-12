<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$user = getCurrentUser();
?>

<!-- Mobile Navigation Bar -->
<nav class="mobile-nav">
    <div class="mobile-nav-container">
        <ul class="nav-menu">
            <li>
                <a href="/dulces_artesanales/views/dashboard/index.php?page=dashboard" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                    <span class="material-icons">home</span>
                    <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="/dulces_artesanales/views/clients/index.php?page=clients" class="<?php echo $current_page == 'clients' ? 'active' : ''; ?>">
                    <span class="material-icons">people</span>
                    <span>Clientes</span>
                </a>
            </li>
            <li>
                <a href="/dulces_artesanales/views/products/index.php?page=products" class="<?php echo $current_page == 'products' ? 'active' : ''; ?>">
                    <span class="material-icons">inventory_2</span>
                    <span>Productos</span>
                </a>
            </li>
            <li>
                <a href="/dulces_artesanales/views/orders/index.php?page=orders" class="<?php echo $current_page == 'orders' ? 'active' : ''; ?>">
                    <span class="material-icons">shopping_cart</span>
                    <span>Pedidos</span>
                </a>
            </li>
            <li>
                <a href="/dulces_artesanales/controllers/AuthController.php?action=logout">
                    <span class="material-icons">logout</span>
                    <span>Salir</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Desktop Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="brand-mark">
            <span class="brand-icon material-icons">bakery_dining</span>
            <div class="brand-text">
                <strong>Dulces Artesanales</strong>
                <span>Gestion comercial</span>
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
        <li>
            <a href="/dulces_artesanales/views/dashboard/index.php?page=dashboard" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>
        </li>
        <li>
            <a href="/dulces_artesanales/views/clients/index.php?page=clients" class="<?php echo $current_page == 'clients' ? 'active' : ''; ?>">
                <span class="material-icons">people</span>
                Clientes
            </a>
        </li>
        <li>
            <a href="/dulces_artesanales/views/products/index.php?page=products" class="<?php echo $current_page == 'products' ? 'active' : ''; ?>">
                <span class="material-icons">inventory_2</span>
                Productos
            </a>
        </li>
        <li>
            <a href="/dulces_artesanales/views/orders/index.php?page=orders" class="<?php echo $current_page == 'orders' ? 'active' : ''; ?>">
                <span class="material-icons">shopping_cart</span>
                Pedidos
            </a>
        </li>

        <?php if ($user['role'] === 'admin' && file_exists(__DIR__ . '/../users/index.php')): ?>
        <li class="menu-divider">
            <a href="/dulces_artesanales/views/users/index.php?page=users" class="<?php echo $current_page == 'users' ? 'active' : ''; ?>">
                <span class="material-icons">admin_panel_settings</span>
                Usuarios
            </a>
        </li>
        <?php endif; ?>

        <li class="menu-divider">
            <a href="/dulces_artesanales/controllers/AuthController.php?action=logout">
                <span class="material-icons">logout</span>
                Cerrar Sesion
            </a>
        </li>
    </ul>
</aside>
