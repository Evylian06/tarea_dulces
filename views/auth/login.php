<?php
$page_title = "Login - Dulces Artesanales";
require_once '../layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Dulces Artesanales</h2>
            <p>Iniciar Sesión</p>
        </div>

        <?php
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
        }
        ?>

        <form action="/dulces_artesanales/controllers/AuthController.php?action=login" method="POST">
            <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" class="form-control" required 
                       placeholder="tu@email.com" value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="form-control" required 
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <span class="material-icons" style="margin-right: 8px;">login</span>
                Iniciar Sesión
            </button>
        </form>

        <div class="text-center mt-3">
            <p>¿No tienes una cuenta? <a href="/dulces_artesanales/views/auth/register.php" style="color: var(--primary-green);">Regístrate aquí</a></p>
        </div>
    </div>
</div>

<?php require_once '../layouts/footer.php'; ?>
