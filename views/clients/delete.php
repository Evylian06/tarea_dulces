<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">delete</span>
            Eliminar Cliente
        </h1>

        <div class="card client-form-card">
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
                <p style="color: #856404; margin: 0;">
                    <span class="material-icons" style="vertical-align: middle; margin-right: 8px;">warning</span>
                    ¿Está seguro que desea eliminar este cliente? Esta acción no se puede deshacer.
                </p>
            </div>

            <div style="background: var(--light-gray); padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <h3 style="margin-top: 0; color: var(--dark-green);">Información del Cliente</h3>
                <table style="width: 100%;">
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Nombre:</td>
                        <td><?php echo htmlspecialchars($client->nombre . ' ' . $client->apellido); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">DNI:</td>
                        <td><?php echo htmlspecialchars($client->dni); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Teléfono:</td>
                        <td><?php echo htmlspecialchars($client->telefono ?: 'No registrado'); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Correo:</td>
                        <td><?php echo htmlspecialchars($client->correo ?: 'No registrado'); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; padding: 0.5rem 0;">Dirección:</td>
                        <td><?php echo htmlspecialchars($client->direccion ?: 'No registrada'); ?></td>
                    </tr>
                </table>
            </div>

            <form method="POST" action="index.php?page=clients">
                <input type="hidden" name="delete" value="1">
                <input type="hidden" name="id_cliente" value="<?php echo $client->id_cliente; ?>">
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        <span class="material-icons" style="margin-right: 8px;">delete</span>
                        Eliminar Cliente
                    </button>
                    <a href="index.php?page=clients" class="btn btn-secondary">
                        <span class="material-icons" style="margin-right: 8px;">cancel</span>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
