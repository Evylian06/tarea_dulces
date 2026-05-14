<?php $order_data = $order_info; ?>
<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">delete</span>
            Eliminar Membresia #<?php echo $order_data['id_pedido']; ?>
        </h1>
        <div class="card order-form-card">
            <div class="alert alert-error">Esta accion eliminara la membresia seleccionada.</div>
            <p><strong>Cliente:</strong> <?php echo htmlspecialchars($order_data['nombre'] . ' ' . $order_data['apellido']); ?></p>
            <p><strong>Plan:</strong> <?php echo htmlspecialchars($order_data['nombre_producto']); ?></p>
            <p><strong>Vigencia:</strong> <?php echo date('d/m/Y', strtotime($order_data['fecha_inicio'])); ?> al <?php echo date('d/m/Y', strtotime($order_data['fecha_fin'])); ?></p>
            <form method="POST" action="index.php?page=orders">
                <input type="hidden" name="delete" value="1">
                <input type="hidden" name="id_pedido" value="<?php echo $order_data['id_pedido']; ?>">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger"><span class="material-icons" style="margin-right: 8px;">delete</span>Eliminar Membresia</button>
                    <a href="index.php?page=orders" class="btn btn-secondary"><span class="material-icons" style="margin-right: 8px;">cancel</span>Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
