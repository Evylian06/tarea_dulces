<main class="main-content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h1 style="color: var(--dark-green);">
                <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">shopping_cart</span>
                Pedidos
            </h1>
            <a href="index.php?page=orders&action=new" class="btn btn-primary">
                <span class="material-icons" style="margin-right: 8px;">add_shopping_cart</span>
                Nuevo Pedido
            </a>
        </div>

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

        <!-- Search and Filters -->
        <div class="card mb-2">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="orders">
                <input type="hidden" name="action" value="search">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Buscar por ID, cliente o producto..." 
                           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons">search</span>
                    </button>
                    <?php if (isset($_GET['q']) || isset($_GET['s'])): ?>
                        <a href="index.php?page=orders" class="btn btn-secondary">
                            <span class="material-icons">clear</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- Status Filter -->
            <div style="margin-top: 1rem;">
                <p style="font-weight: 500; margin-bottom: 0.5rem;">Filtrar por estado:</p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="index.php?page=orders" class="btn btn-sm <?php echo !isset($_GET['s']) ? 'btn-primary' : 'btn-secondary'; ?>">
                        Todos
                    </a>
                    <a href="index.php?page=orders&action=status&s=pendiente" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == 'pendiente') ? 'btn-primary' : 'btn-secondary'; ?>">
                        Pendientes
                    </a>
                    <a href="index.php?page=orders&action=status&s=procesando" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == 'procesando') ? 'btn-primary' : 'btn-secondary'; ?>">
                        Procesando
                    </a>
                    <a href="index.php?page=orders&action=status=s=enviado" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == 'enviado') ? 'btn-primary' : 'btn-secondary'; ?>">
                        Enviados
                    </a>
                    <a href="index.php?page=orders&action=status=s=entregado" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == 'entregado') ? 'btn-primary' : 'btn-secondary'; ?>">
                        Entregados
                    </a>
                    <a href="index.php?page=orders&action=status=s=cancelado" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == 'cancelado') ? 'btn-primary' : 'btn-secondary'; ?>">
                        Cancelados
                    </a>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Fecha</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) > 0): ?>
                            <?php foreach ($orders as $order_data): ?>
                                <tr>
                                    <td>#<?php echo $order_data['id_pedido']; ?></td>
                                    <td><?php echo htmlspecialchars($order_data['nombre'] . ' ' . $order_data['apellido']); ?></td>
                                    <td><?php echo htmlspecialchars($order_data['nombre_producto']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($order_data['fecha_pedido'])); ?></td>
                                    <td><?php echo $order_data['cantidad']; ?></td>
                                    <td>$<?php echo number_format($order_data['total'], 2); ?></td>
                                    <td>
                                        <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; 
                                               <?php 
                                               $status_colors = [
                                                   'pendiente' => 'background: #fff3cd; color: #856404;',
                                                   'procesando' => 'background: #cce5ff; color: #004085;',
                                                   'enviado' => 'background: #d1ecf1; color: #0c5460;',
                                                   'entregado' => 'background: #d4edda; color: #155724;',
                                                   'cancelado' => 'background: #f8d7da; color: #721c24;'
                                               ];
                                               echo $status_colors[$order_data['estado_pedido']] ?? 'background: #e2e3e5; color: #383d41;';
                                               ?>">
                                            <?php echo htmlspecialchars($order_data['estado_pedido']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="index.php?page=orders&action=edit&id=<?php echo $order_data['id_pedido']; ?>" 
                                               class="btn btn-sm btn-primary" title="Editar">
                                                <span class="material-icons" style="font-size: 1rem;">edit</span>
                                            </a>
                                            <a href="index.php?page=orders&action=delete&id=<?php echo $order_data['id_pedido']; ?>" 
                                               class="btn btn-sm btn-danger" title="Eliminar">
                                                <span class="material-icons" style="font-size: 1rem;">delete</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 2rem;">
                                    <p style="color: var(--gray); margin-bottom: 1rem;">
                                        <span class="material-icons" style="font-size: 3rem; display: block; margin-bottom: 1rem;">shopping_cart_outlined</span>
                                        No se encontraron pedidos
                                    </p>
                                    <a href="index.php?page=orders&action=new" class="btn btn-primary">
                                        <span class="material-icons" style="margin-right: 8px;">add_shopping_cart</span>
                                        Crear Primer Pedido
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
