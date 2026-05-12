<?php
// Extract order data for the form
$order_data = $order_info;
?>

<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">delete</span>
            Eliminar Pedido #<?php echo $order_data['id_pedido']; ?>
        </h1>

        <div class="card order-form-card">
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
                <p style="color: #856404; margin: 0;">
                    <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">warning</span>
                    ¿Está seguro que desea eliminar este pedido? Esta acción no se puede deshacer.
                </p>
                <?php if ($order_data['estado_pedido'] != 'cancelado'): ?>
                    <p style="color: #856404; margin: 0.5rem 0 0 0;">
                        <strong>Nota:</strong> El stock del producto será restaurado automáticamente.
                    </p>
                <?php endif; ?>
            </div>

            <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <h3 style="margin-top: 0; color: var(--dark-green);">Información del Pedido</h3>
                <table style="width: 100%;">
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">ID Pedido:</td>
                        <td>#<?php echo $order_data['id_pedido']; ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Cliente:</td>
                        <td><?php echo htmlspecialchars($order_data['nombre'] . ' ' . $order_data['apellido']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">DNI:</td>
                        <td><?php echo htmlspecialchars($order_data['dni']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Teléfono:</td>
                        <td><?php echo htmlspecialchars($order_data['telefono'] ?: 'No registrado'); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Producto:</td>
                        <td><?php echo htmlspecialchars($order_data['nombre_producto']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Categoría:</td>
                        <td><?php echo htmlspecialchars($order_data['categoria']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Región:</td>
                        <td><?php echo htmlspecialchars($order_data['region_origen']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Cantidad:</td>
                        <td><?php echo $order_data['cantidad']; ?> unidades</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Precio Unitario:</td>
                        <td>$<?php echo number_format($order_data['precio'], 2); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Total:</td>
                        <td><strong>$<?php echo number_format($order_data['total'], 2); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Fecha del Pedido:</td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order_data['fecha_pedido'])); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Estado:</td>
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
                    </tr>
                </table>
            </div>

            <form method="POST" action="index.php?page=orders">
                <input type="hidden" name="delete" value="1">
                <input type="hidden" name="id_pedido" value="<?php echo $order_data['id_pedido']; ?>">
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        <span class="material-icons" style="margin-right: 8px;">delete</span>
                        Eliminar Pedido
                    </button>
                    <a href="index.php?page=orders" class="btn btn-secondary">
                        <span class="material-icons" style="margin-right: 8px;">cancel</span>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
