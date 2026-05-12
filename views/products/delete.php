<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">delete</span>
            Eliminar Producto
        </h1>

        <div class="card product-form-card">
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
                <p style="color: #856404; margin: 0;">
                    <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">warning</span>
                    ¿Está seguro que desea eliminar este producto? Esta acción no se puede deshacer.
                </p>
            </div>

            <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <h3 style="margin-top: 0; color: var(--dark-green);">Información del Producto</h3>
                <table style="width: 100%;">
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Nombre:</td>
                        <td><?php echo htmlspecialchars($product->nombre_producto); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Categoría:</td>
                        <td><?php echo htmlspecialchars($product->categoria); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Región:</td>
                        <td><?php echo htmlspecialchars($product->region_origen); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Precio:</td>
                        <td>$<?php echo number_format($product->precio, 2); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Stock:</td>
                        <td><?php echo htmlspecialchars($product->stock); ?> unidades</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Descripción:</td>
                        <td><?php echo htmlspecialchars($product->descripcion ?: 'No especificada'); ?></td>
                    </tr>
                </table>
            </div>

            <form method="POST" action="index.php?page=products">
                <input type="hidden" name="delete" value="1">
                <input type="hidden" name="id_producto" value="<?php echo $product->id_producto; ?>">
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        <span class="material-icons" style="margin-right: 8px;">delete</span>
                        Eliminar Producto
                    </button>
                    <a href="index.php?page=products" class="btn btn-secondary">
                        <span class="material-icons" style="margin-right: 8px;">cancel</span>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
