<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);"><span class="material-icons" style="vertical-align: middle; margin-right: 10px;">add</span>Nuevo Plan</h1>
        <div class="card product-form-card">
            <form method="POST" action="index.php?page=products">
                <input type="hidden" name="create" value="1">
                <div class="form-group">
                    <label for="nombre_producto">Nombre del plan *</label>
                    <input type="text" id="nombre_producto" name="nombre_producto" class="form-control" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="categoria">Tipo *</label>
                        <select id="categoria" name="categoria" class="form-control" required>
                            <option value="">Seleccione un tipo</option>
                            <?php foreach (['mensual', 'trimestral', 'anual', 'personalizado', 'clase grupal'] as $tipo): ?>
                                <option value="<?php echo $tipo; ?>"><?php echo ucfirst($tipo); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="stock">Duracion en dias *</label>
                        <input type="number" id="stock" name="stock" class="form-control" required min="1" value="30">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="precio">Precio (S/) *</label>
                        <input type="number" id="precio" name="precio" class="form-control" required step="0.01" min="0.01">
                    </div>
                    <div class="form-group">
                        <label for="region_origen">Beneficios *</label>
                        <input type="text" id="region_origen" name="region_origen" class="form-control" required placeholder="Ej: maquinas, cardio, clases">
                    </div>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripcion</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="4"></textarea>
                </div>
                <input type="hidden" name="imagen" value="">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><span class="material-icons" style="margin-right: 8px;">save</span>Guardar Plan</button>
                    <a href="index.php?page=products" class="btn btn-secondary"><span class="material-icons" style="margin-right: 8px;">cancel</span>Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
