<?php
$page_title = "Login - Dulces Artesanales";
$page_css = "auth.css";
require_once '../layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-shell">
        <section class="auth-panel">
            <div>
                <div class="brand-mark">
                    <span class="brand-icon material-icons">bakery_dining</span>
                    <div class="brand-text">
                        <strong>DULCES ARTESANALES</strong>
                        <span>Doña Solina</span>
                    </div>
                </div>
            </div>
            <div class="auth-highlights">
                <span><span class="material-icons">verified</span> Acceso seguro</span>
                <span><span class="material-icons">inventory_2</span> Stock y productos</span>
                <span><span class="material-icons">groups</span> Gestion de clientes</span>
            </div>
        </section>

        <div class="auth-card">
            <div class="auth-header">
                <h2>Bienvenido</h2>
                <p>Iniciar sesion</p>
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
                    <label for="correo">Correo electronico</label>
                    <input type="email" id="correo" name="correo" class="form-control" required
                           placeholder="admin@dulces.com" value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="contrasena">Contrasena</label>
                    <input type="password" id="contrasena" name="contrasena" class="form-control" required
                           placeholder="Minimo 6 caracteres">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span class="material-icons">login</span>
                    Iniciar sesion
                </button>
            </form>

            <div class="text-center mt-3">
                <p>No tienes una cuenta? <a href="/dulces_artesanales/views/auth/register.php">Registrate aqui</a></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../layouts/footer.php'; ?>
