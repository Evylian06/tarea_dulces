<main class="main-content">
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">
                    <span class="material-icons">people</span>
                    Clientes
                </h1>
                <p class="page-subtitle">Registro y seguimiento de compradores de la empresa.</p>
            </div>
            <a href="index.php?page=clients&action=new" class="btn btn-primary">
                <span class="material-icons">add</span>
                Nuevo Cliente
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

        <!-- Search -->
        <div class="card mb-2 clients-toolbar">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="clients">
                <input type="hidden" name="action" value="search">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Buscar por nombre, apellido, DNI o correo..." 
                           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons">search</span>
                    </button>
                    <?php if (isset($_GET['q'])): ?>
                        <a href="index.php?page=clients" class="btn btn-secondary">
                            <span class="material-icons">clear</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Clients Table -->
        <div class="card clients-table">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($clients) > 0): ?>
                            <?php foreach ($clients as $client_data): ?>
                                <tr>
                                    <td><?php echo $client_data['id_cliente']; ?></td>
                                    <td><?php echo htmlspecialchars($client_data['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($client_data['apellido']); ?></td>
                                    <td><?php echo htmlspecialchars($client_data['dni']); ?></td>
                                    <td><?php echo htmlspecialchars($client_data['telefono'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($client_data['correo'] ?: '-'); ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="index.php?page=clients&action=edit&id=<?php echo $client_data['id_cliente']; ?>" 
                                               class="btn btn-sm btn-primary" title="Editar">
                                                <span class="material-icons" style="font-size: 1rem;">edit</span>
                                            </a>
                                            <a href="index.php?page=clients&action=delete&id=<?php echo $client_data['id_cliente']; ?>" 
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
                                        <span class="material-icons" style="font-size: 3rem; display: block; margin-bottom: 1rem;">people_outline</span>
                                        No se encontraron clientes
                                    </p>
                                    <a href="index.php?page=clients&action=new" class="btn btn-primary">
                                        <span class="material-icons" style="margin-right: 8px;">add</span>
                                        Crear Primer Cliente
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
