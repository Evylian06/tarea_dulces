<?php
// Extract order data for the form
$order_data = $order_info;
?>

<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">edit</span>
            Editar Pedido #<?php echo $order_data['id_pedido']; ?>
        </h1>

        <div class="card order-form-card">
            <form method="POST" action="index.php?page=orders">
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="id_pedido" value="<?php echo $order_data['id_pedido']; ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="id_cliente">Cliente *</label>
                        <select id="id_cliente" name="id_cliente" class="form-control" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clients as $client_data): ?>
                                <option value="<?php echo $client_data['id_cliente']; ?>"
                                        <?php echo ($order_data['id_cliente'] == $client_data['id_cliente']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($client_data['nombre'] . ' ' . $client_data['apellido']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_producto">Producto *</label>
                        <select id="id_producto" name="id_producto" class="form-control" required onchange="updatePrice()">
                            <option value="">Seleccione un producto</option>
                            <?php foreach ($products as $product_data): ?>
                                <option value="<?php echo $product_data['id_producto']; ?>"
                                        data-price="<?php echo $product_data['precio']; ?>"
                                        <?php echo ($order_data['id_producto'] == $product_data['id_producto']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($product_data['nombre_producto']); ?> - $<?php echo number_format($product_data['precio'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="cantidad">Cantidad *</label>
                        <input type="number" id="cantidad" name="cantidad" class="form-control" required 
                               min="1" value="<?php echo $order_data['cantidad']; ?>"
                               onchange="updateTotal()">
                    </div>

                    <div class="form-group">
                        <label for="precio_unitario">Precio Unitario</label>
                        <input type="text" id="precio_unitario" class="form-control" readonly 
                               value="$<?php echo number_format($order_data['precio'], 2); ?>">
                    </div>

                    <div class="form-group">
                        <label for="total">Total *</label>
                        <input type="number" id="total" name="total" class="form-control" required 
                               step="0.01" min="0.01" value="<?php echo $order_data['total']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="estado_pedido">Estado del Pedido</label>
                    <select id="estado_pedido" name="estado_pedido" class="form-control">
                        <option value="pendiente" <?php echo ($order_data['estado_pedido'] == 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="procesando" <?php echo ($order_data['estado_pedido'] == 'procesando') ? 'selected' : ''; ?>>Procesando</option>
                        <option value="enviado" <?php echo ($order_data['estado_pedido'] == 'enviado') ? 'selected' : ''; ?>>Enviado</option>
                        <option value="entregado" <?php echo ($order_data['estado_pedido'] == 'entregado') ? 'selected' : ''; ?>>Entregado</option>
                        <option value="cancelado" <?php echo ($order_data['estado_pedido'] == 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Actualizar Pedido
                    </button>
                    <a href="index.php?page=orders" class="btn btn-secondary">
                        <span class="material-icons" style="margin-right: 8px;">cancel</span>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>

        <!-- Order Details -->
        <div class="card" style="margin-top: 2rem;">
            <div class="card-header">
                <h3>Detalles del Pedido</h3>
            </div>
            <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px;">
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
                        <td style="font-weight: 500; padding: 0.5rem 0;">Producto:</td>
                        <td><?php echo htmlspecialchars($order_data['nombre_producto']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Categoría:</td>
                        <td><?php echo htmlspecialchars($order_data['categoria']); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Fecha del Pedido:</td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order_data['fecha_pedido'])); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
function updatePrice() {
    const productSelect = document.getElementById('id_producto');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    
    document.getElementById('precio_unitario').value = '$' + parseFloat(price).toFixed(2);
    
    const quantity = document.getElementById('cantidad').value || 1;
    updateTotal();
}

function updateTotal() {
    const productSelect = document.getElementById('id_producto');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price = parseFloat(selectedOption.getAttribute('data-price') || 0);
    const quantity = parseFloat(document.getElementById('cantidad').value || 1);
    
    const total = price * quantity;
    document.getElementById('total').value = total.toFixed(2);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePrice();
});
</script>
