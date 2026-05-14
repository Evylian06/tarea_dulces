<?php
require_once __DIR__ . '/../../config/auth.php';

if (isLoggedIn()) {
    redirect_to('views/dashboard/index.php?page=dashboard');
}

$page_title = "Registro - EVYAN Fitness";
$page_css = "auth.css";
require_once '../layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-shell">
        <section class="auth-panel">
            <div>
                <div class="brand-mark">
                    <div class="brand-text">
                        <strong>EVYAN FITNESS</strong>
                        <span>GYMNASIO</span>
                    </div>
                </div>
                <h1>Usuarios para operar con orden.</h1>
                <p>Crea una cuenta para registrar tu progreso</p>
            </div>
            <div class="auth-highlights">
                <span><span class="material-icons">lock</span> Credenciales protegidas</span>
                <span><span class="material-icons">task_alt</span> Flujo simple</span>
                <span><span class="material-icons">storefront</span> Listo para la empresa</span>
            </div>
        </section>

        <div class="auth-card">
            <div class="auth-header">
                <h2>Crear cuenta</h2>
                <p>Completa tus datos de acceso</p>
            </div>

            <?php
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
            }
            ?>

            <form action="<?php echo app_url('controllers/AuthController.php?action=register'); ?>" method="POST">
                <div class="form-group">
                    <label for="nombre_usuario">Nombre de usuario</label>
                    <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control" required
                           placeholder="Tu usuario" value="<?php echo isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="correo">Correo electronico</label>
                    <input type="email" id="correo" name="correo" class="form-control" required
                           placeholder="tu@email.com" value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="contrasena">Contrasena</label>
                    <input type="password" id="contrasena" name="contrasena" class="form-control" required
                           placeholder="Minimo 6 caracteres" minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar contrasena</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required
                           placeholder="Repite tu contrasena" minlength="6">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span class="material-icons">person_add</span>
                    Registrarse
                </button>
            </form>

            <div class="text-center mt-3">
                <p>Ya tienes una cuenta? <a href="<?php echo app_url('views/auth/login.php'); ?>">Inicia sesion aqui</a></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../layouts/footer.php'; ?>
