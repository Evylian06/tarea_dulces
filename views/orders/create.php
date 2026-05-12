<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">add_shopping_cart</span>
            Nuevo Pedido
        </h1>

        <div class="card order-form-card">
            <form method="POST" action="index.php?page=orders" id="orderForm">
                <input type="hidden" name="create" value="1">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="id_cliente">Cliente *</label>
                        <select id="id_cliente" name="id_cliente" class="form-control" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clients as $client_data): ?>
                                <option value="<?php echo $client_data['id_cliente']; ?>"
                                        <?php echo (isset($_POST['id_cliente']) && $_POST['id_cliente'] == $client_data['id_cliente']) ? 'selected' : ''; ?>>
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
                                        data-stock="<?php echo $product_data['stock']; ?>"
                                        <?php echo (isset($_POST['id_producto']) && $_POST['id_producto'] == $product_data['id_producto']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($product_data['nombre_producto']); ?> - $<?php echo number_format($product_data['precio'], 2); ?>
                                    <?php if ($product_data['stock'] <= 10): ?>
                                        (Stock: <?php echo $product_data['stock']; ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="cantidad">Cantidad *</label>
                        <input type="number" id="cantidad" name="cantidad" class="form-control" required 
                               min="1" value="<?php echo isset($_POST['cantidad']) ? htmlspecialchars($_POST['cantidad']) : '1'; ?>"
                               onchange="updateTotal()">
                    </div>

                    <div class="form-group">
                        <label for="precio_unitario">Precio Unitario</label>
                        <input type="text" id="precio_unitario" class="form-control" readonly 
                               value="$0.00">
                    </div>

                    <div class="form-group">
                        <label for="total">Total *</label>
                        <input type="number" id="total" name="total" class="form-control" required 
                               step="0.01" min="0.01" readonly 
                               value="<?php echo isset($_POST['total']) ? htmlspecialchars($_POST['total']) : '0'; ?>">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Crear Pedido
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

<script>
function updatePrice() {
    const productSelect = document.getElementById('id_producto');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    const stock = selectedOption.getAttribute('data-stock') || 0;
    
    document.getElementById('precio_unitario').value = '$' + parseFloat(price).toFixed(2);
    
    const quantity = document.getElementById('cantidad').value || 1;
    updateTotal();
    
    // Warn if stock is low
    if (stock <= 10) {
        document.getElementById('precio_unitario').style.borderColor = '#e74c3c';
    } else {
        document.getElementById('precio_unitario').style.borderColor = '';
    }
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
