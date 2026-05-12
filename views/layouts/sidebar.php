<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$user = getCurrentUser();
?>

<!-- Mobile Navigation Bar - Standard Mobile Design -->
<nav class="mobile-nav">
    <div class="mobile-nav-container">
        <div class="mobile-nav-title">
            <span class="material-icons" style="vertical-align: middle; margin-right: 5px;">cake</span>
            Dulces Artesanales
        </div>
        <ul class="nav-menu">
            <li>
                <a href="/dulces_artesanales/views/dashboard/index.php?page=dashboard" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                    <span class="material-icons">dashboard</span>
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
        <h2>Dulces Artesanales</h2>
        <p style="font-size: 0.9rem; opacity: 0.8;">
            <span class="material-icons" style="font-size: 1rem;">person</span>
            <?php echo htmlspecialchars($user['username']); ?>
        </p>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="index.php?page=dashboard" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>
        </li>
        <li>
            <a href="index.php?page=clients" class="<?php echo $current_page == 'clients' ? 'active' : ''; ?>">
                <span class="material-icons">people</span>
                Clientes
            </a>
        </li>
        <li>
            <a href="index.php?page=products" class="<?php echo $current_page == 'products' ? 'active' : ''; ?>">
                <span class="material-icons">inventory_2</span>
                Productos
            </a>
        </li>
        <li>
            <a href="index.php?page=orders" class="<?php echo $current_page == 'orders' ? 'active' : ''; ?>">
                <span class="material-icons">shopping_cart</span>
                Pedidos
            </a>
        </li>
        
        <?php if ($user['role'] === 'admin'): ?>
        <li style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.2);">
            <a href="index.php?page=users" class="<?php echo $current_page == 'users' ? 'active' : ''; ?>">
                <span class="material-icons">admin_panel_settings</span>
                Usuarios
            </a>
        </li>
        <?php endif; ?>
        
        <li style="margin-top: auto; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2);">
            <a href="../controllers/AuthController.php?action=logout">
                <span class="material-icons">logout</span>
                Cerrar Sesión
            </a>
        </li>
    </ul>
</aside>
