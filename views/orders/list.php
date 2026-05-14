<main class="main-content">
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">
                    <span class="material-icons">card_membership</span>
                    Membresias
                </h1>
                <p class="page-subtitle">Control de planes contratados, fechas, estados y costos.</p>
            </div>
            <a href="index.php?page=orders&action=new" class="btn btn-primary">
                <span class="material-icons">add</span>
                Nueva Membresia
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>
        <?php if (isset($_GET['error'])): ?><div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div><?php endif; ?>

        <div class="card mb-2 orders-toolbar">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="orders">
                <input type="hidden" name="action" value="search">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Buscar por cliente, plan o ID..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit" class="btn btn-primary"><span class="material-icons">search</span></button>
                    <?php if (isset($_GET['q']) || isset($_GET['s'])): ?>
                        <a href="index.php?page=orders" class="btn btn-secondary"><span class="material-icons">clear</span></a>
                    <?php endif; ?>
                </div>
            </form>
            <div class="status-filter">
                <p>Filtrar por estado:</p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <?php foreach (['activa' => 'Activas', 'pendiente' => 'Pendientes', 'vencida' => 'Vencidas', 'cancelada' => 'Canceladas'] as $status => $label): ?>
                        <a href="index.php?page=orders&action=status&s=<?php echo $status; ?>" class="btn btn-sm <?php echo (isset($_GET['s']) && $_GET['s'] == $status) ? 'btn-primary' : 'btn-secondary'; ?>"><?php echo $label; ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card orders-table">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Plan</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Costo</th>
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
                                    <td><?php echo date('d/m/Y', strtotime($order_data['fecha_inicio'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($order_data['fecha_fin'])); ?></td>
                                    <td>S/ <?php echo number_format($order_data['total'], 2); ?></td>
                                    <td><span class="badge badge-soft"><?php echo htmlspecialchars($order_data['estado_pedido']); ?></span></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="index.php?page=orders&action=edit&id=<?php echo $order_data['id_pedido']; ?>" class="btn btn-sm btn-primary" title="Editar"><span class="material-icons" style="font-size: 1rem;">edit</span></a>
                                            <a href="index.php?page=orders&action=delete&id=<?php echo $order_data['id_pedido']; ?>" class="btn btn-sm btn-danger" title="Eliminar"><span class="material-icons" style="font-size: 1rem;">delete</span></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align: center; padding: 2rem;">No se encontraron membresias</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
