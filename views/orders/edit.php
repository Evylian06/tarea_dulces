<?php $order_data = $order_info; ?>
<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">edit</span>
            Editar Membresia #<?php echo $order_data['id_pedido']; ?>
        </h1>

        <div class="card order-form-card">
            <form method="POST" action="index.php?page=orders">
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="id_pedido" value="<?php echo $order_data['id_pedido']; ?>">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="id_cliente">Cliente *</label>
                        <select id="id_cliente" name="id_cliente" class="form-control" required>
                            <?php foreach ($clients as $client_data): ?>
                                <option value="<?php echo $client_data['id_cliente']; ?>" <?php echo ($order_data['id_cliente'] == $client_data['id_cliente']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($client_data['nombre'] . ' ' . $client_data['apellido']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_producto">Plan *</label>
                        <select id="id_producto" name="id_producto" class="form-control" required>
                            <?php foreach ($products as $product_data): ?>
                                <option value="<?php echo $product_data['id_producto']; ?>" <?php echo ($order_data['id_producto'] == $product_data['id_producto']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($product_data['nombre_producto']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                    <div class="form-group">
                        <label for="fecha_inicio">Fecha de inicio *</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required value="<?php echo $order_data['fecha_inicio']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="fecha_fin">Fecha de fin *</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required value="<?php echo $order_data['fecha_fin']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="total">Costo *</label>
                        <input type="number" id="total" name="total" class="form-control" required step="0.01" min="0.01" value="<?php echo $order_data['total']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="estado_pedido">Estado</label>
                    <select id="estado_pedido" name="estado_pedido" class="form-control">
                        <?php foreach (['pendiente', 'activa', 'vencida', 'cancelada'] as $status): ?>
                            <option value="<?php echo $status; ?>" <?php echo ($order_data['estado_pedido'] == $status) ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="3"><?php echo htmlspecialchars($order_data['observaciones']); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><span class="material-icons" style="margin-right: 8px;">save</span>Actualizar Membresia</button>
                    <a href="index.php?page=orders" class="btn btn-secondary"><span class="material-icons" style="margin-right: 8px;">cancel</span>Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
