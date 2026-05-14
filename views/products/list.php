<main class="main-content">
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title"><span class="material-icons">fitness_center</span>Planes</h1>
                <p class="page-subtitle">Planes disponibles, precios, beneficios y duracion.</p>
            </div>
            <a href="index.php?page=products&action=new" class="btn btn-primary"><span class="material-icons">add</span>Nuevo Plan</a>
        </div>

        <?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>
        <?php if (isset($_GET['error'])): ?><div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div><?php endif; ?>

        <div class="card mb-2 products-toolbar">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="products">
                <input type="hidden" name="action" value="search">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Buscar planes..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit" class="btn btn-primary"><span class="material-icons">search</span></button>
                    <?php if (isset($_GET['q']) || isset($_GET['cat'])): ?><a href="index.php?page=products" class="btn btn-secondary"><span class="material-icons">clear</span></a><?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card products-table">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plan</th>
                            <th>Tipo</th>
                            <th>Beneficios</th>
                            <th>Precio</th>
                            <th>Duracion</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product_data): ?>
                                <tr>
                                    <td><?php echo $product_data['id_producto']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($product_data['nombre_producto']); ?></strong><br><small style="color: var(--gray);"><?php echo htmlspecialchars(substr($product_data['descripcion'], 0, 70)); ?></small></td>
                                    <td><span class="badge badge-soft"><?php echo htmlspecialchars($product_data['categoria']); ?></span></td>
                                    <td><?php echo htmlspecialchars($product_data['region_origen']); ?></td>
                                    <td>S/ <?php echo number_format($product_data['precio'], 2); ?></td>
                                    <td><?php echo $product_data['stock']; ?> dias</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="index.php?page=products&action=edit&id=<?php echo $product_data['id_producto']; ?>" class="btn btn-sm btn-primary" title="Editar"><span class="material-icons" style="font-size: 1rem;">edit</span></a>
                                            <a href="index.php?page=products&action=delete&id=<?php echo $product_data['id_producto']; ?>" class="btn btn-sm btn-danger" title="Eliminar"><span class="material-icons" style="font-size: 1rem;">delete</span></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; padding: 2rem;">No se encontraron planes</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
