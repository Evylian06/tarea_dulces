<?php
require_once '../../config/auth.php';
requireLogin();

$page_title = "Dashboard - Dulces Artesanales";
$page_css = "dashboard.css";
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$stats = [];

$query = "SELECT COUNT(*) as total FROM cliente";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM producto_regional";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM pedido";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, p.fecha_pedido, p.estado_pedido, p.total
         FROM pedido p
         JOIN cliente c ON p.id_cliente = c.id_cliente
         JOIN producto_regional pr ON p.id_producto = pr.id_producto
         ORDER BY p.fecha_pedido DESC
         LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <section class="dashboard-hero">
            <div class="page-header">
                <div>
                    <h1 class="page-title">
                        <span class="material-icons">dashboard</span>
                        Panel de Control
                    </h1>
                    <p class="page-subtitle">Resumen operativo de clientes, productos, stock y pedidos.</p>
                </div>
                <a href="index.php?page=orders&action=new" class="btn btn-secondary">
                    <span class="material-icons">add_shopping_cart</span>
                    Nuevo Pedido
                </a>
            </div>
        </section>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <section class="stat-grid">
            <div class="card stat-card clients">
                <div class="stat-content">
                    <div>
                        <h3><?php echo $stats['clients']; ?></h3>
                        <p>Clientes registrados</p>
                    </div>
                    <span class="material-icons">people</span>
                </div>
            </div>

            <div class="card stat-card products">
                <div class="stat-content">
                    <div>
                        <h3><?php echo $stats['products']; ?></h3>
                        <p>Productos activos</p>
                    </div>
                    <span class="material-icons">inventory_2</span>
                </div>
            </div>

            <div class="card stat-card orders">
                <div class="stat-content">
                    <div>
                        <h3><?php echo $stats['orders']; ?></h3>
                        <p>Pedidos generados</p>
                    </div>
                    <span class="material-icons">shopping_cart</span>
                </div>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="card">
                <div class="card-header">
                    <h3><span class="material-icons">receipt_long</span> Pedidos recientes</h3>
                </div>

                <?php if (count($recent_orders) > 0): ?>
                    <div class="dashboard-table-wrap">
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
                                        <td><span class="badge badge-soft"><?php echo htmlspecialchars($order['estado_pedido']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <span class="material-icons">receipt_long</span>
                        No hay pedidos recientes
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><span class="material-icons">warning</span> Bajo stock</h3>
                </div>

                <?php if (count($low_stock) > 0): ?>
                    <div class="dashboard-table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                    <th>Accion</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['nombre_producto']); ?></td>
                                        <td><span class="badge badge-danger"><?php echo $product['stock']; ?> unidades</span></td>
                                        <td>
                                            <a href="../products/index.php?page=products&action=edit&id=<?php echo $product['id_producto']; ?>" class="btn btn-sm btn-primary stock-link" title="Editar producto">
                                                <span class="material-icons">edit</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <span class="material-icons">inventory</span>
                        Todos los productos tienen stock adecuado
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h3><span class="material-icons">bolt</span> Acciones rapidas</h3>
            </div>

            <div class="quick-actions">
                <a href="../orders/index.php?page=orders&action=new" class="btn btn-primary">
                    <span class="material-icons">add_shopping_cart</span>
                    Nuevo Pedido
                </a>
                <a href="../products/index.php?page=products&action=new" class="btn btn-primary">
                    <span class="material-icons">add</span>
                    Nuevo Producto
                </a>
                <a href="../clients/index.php?page=clients&action=new" class="btn btn-primary">
                    <span class="material-icons">person_add</span>
                    Nuevo Cliente
                </a>
            </div>
        </section>
    </div>
</main>

<?php require_once '../layouts/footer.php'; ?>
