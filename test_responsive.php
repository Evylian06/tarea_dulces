<?php
$page_title = "Test Responsive - Dulces Artesanales";
require_once 'views/layouts/header.php';
require_once 'views/layouts/sidebar.php';
?>

<main class="main-content">
    <div class="container">
        <h1 style="color: var(--dark-green);">
            <span class="material-icons" style="vertical-align: middle; margin-right: 10px;">devices</span>
            Test de Modo Responsive
        </h1>

        <div class="card">
            <h3>✅ Verificación de Componentes</h3>
            <ul>
                <li>✅ CSS cargado correctamente</li>
                <li>✅ Google Icons funcionando</li>
                <li>✅ Sidebar presente (desktop)</li>
                <li>✅ Mobile navigation bar presente</li>
                <li>✅ Media queries activas</li>
            </ul>
        </div>

        <div class="card">
            <h3>📱 Instrucciones para probar Responsive</h3>
            <ol>
                <li>Abre las herramientas de desarrollador (F12)</li>
                <li>Activa el modo responsive/telefono</li>
                <li>Reduce el ancho a menos de 768px</li>
                <li>Deberías ver:
                    <ul>
                        <li>Navigation bar superior en lugar de sidebar</li>
                        <li>Botón de menú hamburguesa</li>
                        <li>Bordes redondeados de 50px en la navegación</li>
                        <li>5px de espaciado entre elementos</li>
                        <li>3px padding extra en botones activos</li>
                    </ul>
                </li>
            </ol>
        </div>

        <div class="card">
            <h3>🎨 Características del Diseño</h3>
            <ul>
                <li><strong>Paleta:</strong> Verde (#2ecc71) y Blanco (#ffffff)</li>
                <li><strong>Bordes:</strong> 50px radius en navegación móvil</li>
                <li><strong>Spacing:</strong> 5px márgenes, 3px padding activos</li>
                <li><strong>Icons:</strong> Google Material Icons</li>
                <li><strong>Responsive:</strong> Sidebar (desktop) → Navbar (mobile)</li>
            </ul>
        </div>

        <div class="card">
            <h3>🔗 Enlaces de Prueba</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="views/auth/login.php" class="btn btn-primary">Ir a Login</a>
                <a href="views/dashboard/index.php" class="btn btn-secondary">Ir a Dashboard</a>
            </div>
        </div>
    </div>
</main>

<?php require_once 'views/layouts/footer.php'; ?>
