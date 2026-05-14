<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);"><span class="material-icons" style="vertical-align: middle; margin-right: 10px;">delete</span>Eliminar Plan</h1>
        <div class="card product-form-card">
            <div class="alert alert-error">Esta accion eliminara el plan seleccionado.</div>
            <p><strong>Plan:</strong> <?php echo htmlspecialchars($product->nombre_producto); ?></p>
            <p><strong>Tipo:</strong> <?php echo htmlspecialchars($product->categoria); ?></p>
            <p><strong>Precio:</strong> S/ <?php echo number_format($product->precio, 2); ?></p>
            <form method="POST" action="index.php?page=products">
                <input type="hidden" name="delete" value="1">
                <input type="hidden" name="id_producto" value="<?php echo $product->id_producto; ?>">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger"><span class="material-icons" style="margin-right: 8px;">delete</span>Eliminar Plan</button>
                    <a href="index.php?page=products" class="btn btn-secondary"><span class="material-icons" style="margin-right: 8px;">cancel</span>Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
