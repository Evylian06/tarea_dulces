<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">edit</span>
            Editar Producto
        </h1>

        <div class="card product-form-card">
            <form method="POST" action="index.php?page=products">
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="id_producto" value="<?php echo $product->id_producto; ?>">
                
                <div class="form-group">
                    <label for="nombre_producto">Nombre del Producto *</label>
                    <input type="text" id="nombre_producto" name="nombre_producto" class="form-control" required 
                           value="<?php echo htmlspecialchars($product->nombre_producto); ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="categoria">Categoría *</label>
                        <select id="categoria" name="categoria" class="form-control" required>
                            <option value="">Seleccione una categoría</option>
                            <option value="Postres" <?php echo ($product->categoria == 'Postres') ? 'selected' : ''; ?>>Postres</option>
                            <option value="Panadería" <?php echo ($product->categoria == 'Panadería') ? 'selected' : ''; ?>>Panadería</option>
                            <option value="Dulces" <?php echo ($product->categoria == 'Dulces') ? 'selected' : ''; ?>>Dulces</option>
                            <option value="Tortas" <?php echo ($product->categoria == 'Tortas') ? 'selected' : ''; ?>>Tortas</option>
                            <option value="Bebidas" <?php echo ($product->categoria == 'Bebidas') ? 'selected' : ''; ?>>Bebidas</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="region_origen">Región de Origen *</label>
                        <input type="text" id="region_origen" name="region_origen" class="form-control" required 
                               value="<?php echo htmlspecialchars($product->region_origen); ?>">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="precio">Precio (S/) *</label>
                        <input type="number" id="precio" name="precio" class="form-control" required 
                               step="0.01" min="0.01" value="<?php echo htmlspecialchars($product->precio); ?>">
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock (unidades)</label>
                        <input type="number" id="stock" name="stock" class="form-control" 
                               min="0" value="<?php echo htmlspecialchars($product->stock); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="4"><?php echo htmlspecialchars($product->descripcion); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="imagen">URL de la Imagen</label>
                    <input type="url" id="imagen" name="imagen" class="form-control" 
                           value="<?php echo htmlspecialchars($product->imagen); ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Actualizar Producto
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
