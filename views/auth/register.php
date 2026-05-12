<?php
$page_title = "Registro - Dulces Artesanales";
require_once '../layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Dulces Artesanales</h2>
            <p>Crear Cuenta</p>
        </div>

        <?php
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <form action="/dulces_artesanales/controllers/AuthController.php?action=register" method="POST">
            <div class="form-group">
                <label for="nombre_usuario">Nombre de Usuario</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control" required 
                       placeholder="Tu nombre de usuario" value="<?php echo isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" class="form-control" required 
                       placeholder="tu@email.com" value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="form-control" required 
                       placeholder="Mínimo 6 caracteres" minlength="6">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required 
                       placeholder="Repite tu contraseña" minlength="6">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <span class="material-icons" style="margin-right: 8px;">person_add</span>
                Registrarse
            </button>
        </form>

        <div class="text-center mt-3">
            <p>¿Ya tienes una cuenta? <a href="/dulces_artesanales/views/auth/login.php" style="color: var(--primary-green);">Inicia sesión aquí</a></p>
        </div>
    </div>
</div>

<?php require_once '../layouts/footer.php'; ?>
