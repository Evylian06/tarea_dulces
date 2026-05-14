<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">card_membership</span>
            Nueva Membresia
        </h1>

        <div class="card order-form-card">
            <form method="POST" action="index.php?page=orders" id="membershipForm">
                <input type="hidden" name="create" value="1">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="id_cliente">Cliente *</label>
                        <select id="id_cliente" name="id_cliente" class="form-control" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clients as $client_data): ?>
                                <option value="<?php echo $client_data['id_cliente']; ?>">
                                    <?php echo htmlspecialchars($client_data['nombre'] . ' ' . $client_data['apellido']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_producto">Plan *</label>
                        <select id="id_producto" name="id_producto" class="form-control" required onchange="updatePlan()">
                            <option value="">Seleccione un plan</option>
                            <?php foreach ($products as $product_data): ?>
                                <option value="<?php echo $product_data['id_producto']; ?>"
                                        data-price="<?php echo $product_data['precio']; ?>"
                                        data-days="<?php echo $product_data['stock']; ?>">
                                    <?php echo htmlspecialchars($product_data['nombre_producto']); ?> - S/ <?php echo number_format($product_data['precio'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                    <div class="form-group">
                        <label for="fecha_inicio">Fecha de inicio *</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required value="<?php echo date('Y-m-d'); ?>" onchange="updatePlan()">
                    </div>
                    <div class="form-group">
                        <label for="fecha_fin">Fecha de fin *</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="total">Costo *</label>
                        <input type="number" id="total" name="total" class="form-control" required step="0.01" min="0.01">
                    </div>
                </div>

                <div class="form-group">
                    <label for="estado_pedido">Estado</label>
                    <select id="estado_pedido" name="estado_pedido" class="form-control">
                        <option value="activa">Activa</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="vencida">Vencida</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Guardar Membresia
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
function updatePlan() {
    const select = document.getElementById('id_producto');
    const option = select.options[select.selectedIndex];
    const price = option ? option.getAttribute('data-price') : '';
    const days = parseInt(option ? option.getAttribute('data-days') : 0, 10);
    const start = document.getElementById('fecha_inicio').value;
    if (price) document.getElementById('total').value = parseFloat(price).toFixed(2);
    if (start && days > 0) {
        const date = new Date(start + 'T00:00:00');
        date.setDate(date.getDate() + days);
        document.getElementById('fecha_fin').value = date.toISOString().slice(0, 10);
    }
}
document.addEventListener('DOMContentLoaded', updatePlan);
</script>
