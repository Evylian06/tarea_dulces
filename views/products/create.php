<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">add</span>
            Nuevo Producto
        </h1>

        <div class="card product-form-card">
            <form method="POST" action="index.php?page=products">
                <input type="hidden" name="create" value="1">
                
                <div class="form-group">
                    <label for="nombre_producto">Nombre del Producto *</label>
                    <input type="text" id="nombre_producto" name="nombre_producto" class="form-control" required 
                           value="<?php echo isset($_POST['nombre_producto']) ? htmlspecialchars($_POST['nombre_producto']) : ''; ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="categoria">Categoría *</label>
                        <select id="categoria" name="categoria" class="form-control" required>
                            <option value="">Seleccione una categoría</option>
                            <option value="Postres" <?php echo (isset($_POST['categoria']) && $_POST['categoria'] == 'Postres') ? 'selected' : ''; ?>>Postres</option>
                            <option value="Panadería" <?php echo (isset($_POST['categoria']) && $_POST['categoria'] == 'Panadería') ? 'selected' : ''; ?>>Panadería</option>
                            <option value="Dulces" <?php echo (isset($_POST['categoria']) && $_POST['categoria'] == 'Dulces') ? 'selected' : ''; ?>>Dulces</option>
                            <option value="Tortas" <?php echo (isset($_POST['categoria']) && $_POST['categoria'] == 'Tortas') ? 'selected' : ''; ?>>Tortas</option>
                            <option value="Bebidas" <?php echo (isset($_POST['categoria']) && $_POST['categoria'] == 'Bebidas') ? 'selected' : ''; ?>>Bebidas</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="region_origen">Región de Origen *</label>
                        <input type="text" id="region_origen" name="region_origen" class="form-control" required 
                               value="<?php echo isset($_POST['region_origen']) ? htmlspecialchars($_POST['region_origen']) : ''; ?>"
                               placeholder="Ej: Buenos Aires, Córdoba, etc.">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="precio">Precio ($) *</label>
                        <input type="number" id="precio" name="precio" class="form-control" required 
                               step="0.01" min="0.01" 
                               value="<?php echo isset($_POST['precio']) ? htmlspecialchars($_POST['precio']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock (unidades)</label>
                        <input type="number" id="stock" name="stock" class="form-control" 
                               min="0" 
                               value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : '0'; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="4" 
                              placeholder="Describe el producto..."><?php echo isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="imagen">URL de la Imagen</label>
                    <input type="url" id="imagen" name="imagen" class="form-control" 
                           value="<?php echo isset($_POST['imagen']) ? htmlspecialchars($_POST['imagen']) : ''; ?>"
                           placeholder="https://ejemplo.com/imagen.jpg">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Guardar Producto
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
