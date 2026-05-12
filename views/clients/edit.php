<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">edit</span>
            Editar Cliente
        </h1>

        <div class="card client-form-card">
            <form method="POST" action="index.php?page=clients">
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="id_cliente" value="<?php echo $client->id_cliente; ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" required 
                               value="<?php echo htmlspecialchars($client->nombre); ?>">
                    </div>

                    <div class="form-group">
                        <label for="apellido">Apellido *</label>
                        <input type="text" id="apellido" name="apellido" class="form-control" required 
                               value="<?php echo htmlspecialchars($client->apellido); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="dni">DNI *</label>
                    <input type="text" id="dni" name="dni" class="form-control" required 
                           value="<?php echo htmlspecialchars($client->dni); ?>">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" 
                           value="<?php echo htmlspecialchars($client->telefono); ?>">
                </div>

                <div class="form-group">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" 
                           value="<?php echo htmlspecialchars($client->correo); ?>">
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <textarea id="direccion" name="direccion" class="form-control" rows="3"><?php echo htmlspecialchars($client->direccion); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons" style="margin-right: 8px;">save</span>
                        Actualizar Cliente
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
