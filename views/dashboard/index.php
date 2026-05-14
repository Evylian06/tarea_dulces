<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();

$page_title = "Dashboard - EVYAN Fitness";
$page_css = "dashboard.css";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../../config/database.php';

$db = (new Database())->getConnection();
$stats = [
    'clients' => $db->query("SELECT COUNT(*) FROM cliente")->fetchColumn(),
    'trainers' => $db->query("SELECT COUNT(*) FROM entrenador WHERE estado = 'activo'")->fetchColumn(),
    'active_memberships' => $db->query("SELECT COUNT(*) FROM membresia WHERE estado = 'activa' AND fecha_fin >= CURDATE()")->fetchColumn(),
    'month_payments' => $db->query("SELECT COALESCE(SUM(monto), 0) FROM pago WHERE estado = 'pagado' AND MONTH(fecha_pago) = MONTH(CURDATE()) AND YEAR(fecha_pago) = YEAR(CURDATE())")->fetchColumn(),
    'pending_requests' => $db->query("SELECT COUNT(*) FROM solicitud_inscripcion WHERE estado = 'pendiente'")->fetchColumn(),
];
$recent_memberships = $db->query("SELECT m.id_membresia, c.nombre, c.apellido, p.nombre_plan, m.fecha_fin, m.estado, m.costo FROM membresia m JOIN cliente c ON m.id_cliente = c.id_cliente JOIN plan p ON m.id_plan = p.id_plan ORDER BY m.fecha_registro DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="main-content">
    <div class="container">
        <section class="dashboard-hero">
            <div class="page-header">
                <div>
                    <h1 class="page-title"><span class="material-icons">dashboard</span>Panel de Control</h1>
                    <p class="page-subtitle">Resumen de clientes, entrenadores, membresias, pagos y solicitudes.</p>
                </div>
                <a href="../orders/index.php?page=orders&action=new" class="btn btn-secondary"><span class="material-icons">add</span>Nueva Membresia</a>
            </div>
        </section>

        <section class="stat-grid">
            <div class="card stat-card clients"><div class="stat-content"><div><h3><?php echo $stats['clients']; ?></h3><p>Clientes registrados</p></div><span class="material-icons">people</span></div></div>
            <div class="card stat-card products"><div class="stat-content"><div><h3><?php echo $stats['active_memberships']; ?></h3><p>Membresias vigentes</p></div><span class="material-icons">card_membership</span></div></div>
            <div class="card stat-card orders"><div class="stat-content"><div><h3>S/ <?php echo number_format($stats['month_payments'], 2); ?></h3><p>Pagos del mes</p></div><span class="material-icons">payments</span></div></div>
        </section>

        <section class="stat-grid">
            <div class="card stat-card"><div class="stat-content"><div><h3><?php echo $stats['trainers']; ?></h3><p>Entrenadores activos</p></div><span class="material-icons">sports</span></div></div>
            <div class="card stat-card"><div class="stat-content"><div><h3><?php echo $stats['pending_requests']; ?></h3><p>Inscripciones pendientes</p></div><span class="material-icons">assignment</span></div></div>
        </section>

        <section class="card">
            <div class="card-header"><h3><span class="material-icons">card_membership</span>Membresias recientes</h3></div>
            <div class="dashboard-table-wrap">
                <table class="table">
                    <thead><tr><th>ID</th><th>Cliente</th><th>Plan</th><th>Fin</th><th>Costo</th><th>Estado</th></tr></thead>
                    <tbody>
                        <?php foreach ($recent_memberships as $row): ?>
                            <tr>
                                <td>#<?php echo $row['id_membresia']; ?></td>
                                <td><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_plan']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['fecha_fin'])); ?></td>
                                <td>S/ <?php echo number_format($row['costo'], 2); ?></td>
                                <td><span class="badge badge-soft"><?php echo htmlspecialchars($row['estado']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
