<?php
require_once '../../config/auth.php';
requireLogin();

$page_title = "Dashboard - Dulces Artesanales";
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';

require_once '../../config/database.php';
require_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

// Get dashboard statistics
$stats = [];

// Total clients
$query = "SELECT COUNT(*) as total FROM cliente";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total products
$query = "SELECT COUNT(*) as total FROM producto_regional";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total orders
$query = "SELECT COUNT(*) as total FROM pedido";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Recent orders
$query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, p.fecha_pedido, p.estado_pedido, p.total
         FROM pedido p
         JOIN cliente c ON p.id_cliente = c.id_cliente
         JOIN producto_regional pr ON p.id_producto = pr.id_producto
         ORDER BY p.fecha_pedido DESC
         LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Low stock products
$query = "SELECT id_producto, nombre_producto, stock 
         FROM producto_regional 
         WHERE stock <= 10 
         ORDER BY stock ASC
         LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$low_stock = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="main-content">
    <div class="container">
        <h1 style="margin-bottom: 2rem; color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">dashboard</span>
            Dashboard
        </h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="background: linear-gradient(135deg, var(--primary-green), var(--dark-green)); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="font-size: 2rem; margin: 0;"><?php echo $stats['clients']; ?></h3>
                        <p style="margin: 0; opacity: 0.9;">Clientes</p>
                    </div>
                    <span class="material-icons" style="font-size: 3rem; opacity: 0.7;">people</span>
                </div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #3498db, #2980b9); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="font-size: 2rem; margin: 0;"><?php echo $stats['products']; ?></h3>
                        <p style="margin: 0; opacity: 0.9;">Productos</p>
                    </div>
                    <span class="material-icons" style="font-size: 3rem; opacity: 0.7;">inventory_2</span>
                </div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="font-size: 2rem; margin: 0;"><?php echo $stats['orders']; ?></h3>
                        <p style="margin: 0; opacity: 0.9;">Pedidos</p>
                    </div>
                    <span class="material-icons" style="font-size: 3rem; opacity: 0.7;">shopping_cart</span>
                </div>
            </div>
        </div>

        <!-- Recent Orders and Low Stock -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">recent_orders</span>
                        Pedidos Recientes
                    </h3>
                </div>
                
                <?php if (count($recent_orders) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Producto</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id_pedido']; ?></td>
                                        <td><?php echo htmlspecialchars($order['nombre'] . ' ' . $order['apellido']); ?></td>
                                        <td><?php echo htmlspecialchars($order['nombre_producto']); ?></td>
                                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                                        <td>
                                            <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; background: var(--light-green); color: var(--dark-green);">
                                                <?php echo htmlspecialchars($order['estado_pedido']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: var(--gray); padding: 2rem 0;">No hay pedidos recientes</p>
                <?php endif; ?>
            </div>

            <!-- Low Stock Products -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">warning</span>
                        Productos con Bajo Stock
                    </h3>
                </div>
                
                <?php if (count($low_stock) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['nombre_producto']); ?></td>
                                        <td>
                                            <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; background: #ffebee; color: #c62828;">
                                                <?php echo $product['stock']; ?> unidades
                                            </span>
                                        </td>
                                        <td>
                                            <a href="index.php?page=products" class="btn btn-sm btn-primary">
                                                <span class="material-icons" style="font-size: 1rem;">edit</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: var(--gray); padding: 2rem 0;">Todos los productos tienen stock adecuado</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card" style="margin-top: 2rem;">
            <div class="card-header">
                <h3>
                    <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">flash_on</span>
                    Acciones Rápidas
                </h3>
            </div>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="index.php?page=orders&action=new" class="btn btn-primary">
                    <span class="material-icons" style="margin-right: 8px;">add_shopping_cart</span>
                    Nuevo Pedido
                </a>
                <a href="index.php?page=products&action=new" class="btn btn-primary">
                    <span class="material-icons" style="margin-right: 8px;">add</span>
                    Nuevo Producto
                </a>
                <a href="index.php?page=clients&action=new" class="btn btn-primary">
                    <span class="material-icons" style="margin-right: 8px;">person_add</span>
                    Nuevo Cliente
                </a>
            </div>
        </div>
    </div>
</main>

<?php require_once '../layouts/footer.php'; ?>
