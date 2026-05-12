<main class="main-content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h1 style="color: var(--dark-green);">
                <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">inventory_2</span>
                Productos
            </h1>
            <a href="index.php?page=products&action=new" class="btn btn-primary">
                <span class="material-icons" style="margin-right: 8px;">add</span>
                Nuevo Producto
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Search and Filters -->
        <div class="card mb-2">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="products">
                <input type="hidden" name="action" value="search">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Buscar productos..." 
                           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons">search</span>
                    </button>
                    <?php if (isset($_GET['q']) || isset($_GET['cat'])): ?>
                        <a href="index.php?page=products" class="btn btn-secondary">
                            <span class="material-icons">clear</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- Category Filter -->
            <?php if (!empty($categories)): ?>
                <div style="margin-top: 1rem;">
                    <p style="font-weight: 500; margin-bottom: 0.5rem;">Filtrar por categoría:</p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="index.php?page=products" class="btn btn-sm <?php echo !isset($_GET['cat']) ? 'btn-primary' : 'btn-secondary'; ?>">
                            Todos
                        </a>
                        <?php foreach ($categories as $category): ?>
                            <a href="index.php?page=products&action=category&cat=<?php echo urlencode($category); ?>" 
                               class="btn btn-sm <?php echo (isset($_GET['cat']) && $_GET['cat'] == $category) ? 'btn-primary' : 'btn-secondary'; ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Products Table -->
        <div class="card">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Región</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product_data): ?>
                                <tr>
                                    <td><?php echo $product_data['id_producto']; ?></td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($product_data['nombre_producto']); ?></strong>
                                            <?php if (!empty($product_data['descripcion'])): ?>
                                                <br><small style="color: var(--gray);"><?php echo htmlspecialchars(substr($product_data['descripcion'], 0, 50)) . '...'; ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; background: var(--light-green); color: var(--dark-green);">
                                            <?php echo htmlspecialchars($product_data['categoria']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($product_data['region_origen']); ?></td>
                                    <td>$<?php echo number_format($product_data['precio'], 2); ?></td>
                                    <td>
                                        <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; 
                                               <?php echo $product_data['stock'] <= 10 ? 'background: #ffebee; color: #c62828;' : 'background: #e8f5e8; color: #2e7d32;'; ?>">
                                            <?php echo $product_data['stock']; ?> unidades
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="index.php?page=products&action=edit&id=<?php echo $product_data['id_producto']; ?>" 
                                               class="btn btn-sm btn-primary" title="Editar">
                                                <span class="material-icons" style="font-size: 1rem;">edit</span>
                                            </a>
                                            <a href="index.php?page=products&action=delete&id=<?php echo $product_data['id_producto']; ?>" 
                                               class="btn btn-sm btn-danger" title="Eliminar">
                                                <span class="material-icons" style="font-size: 1rem;">delete</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem;">
                                    <p style="color: var(--gray); margin-bottom: 1rem;">
                                        <span class="material-icons" style="font-size: 3rem; display: block; margin-bottom: 1rem;">inventory_2_outlined</span>
                                        No se encontraron productos
                                    </p>
                                    <a href="index.php?page=products&action=new" class="btn btn-primary">
                                        <span class="material-icons" style="margin-right: 8px;">add</span>
                                        Crear Primer Producto
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
