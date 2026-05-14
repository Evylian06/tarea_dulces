<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();
$page_title = "Reportes - EVYAN Fitness";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
$payments = $db->query("SELECT DATE_FORMAT(fecha_pago, '%Y-%m') AS mes, COUNT(*) AS cantidad, SUM(monto) AS total FROM pago WHERE estado='pagado' GROUP BY mes ORDER BY mes DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
$expired = $db->query("SELECT c.nombre, c.apellido, p.nombre_plan, m.fecha_fin, m.estado FROM membresia m JOIN cliente c ON m.id_cliente=c.id_cliente JOIN plan p ON m.id_plan=p.id_plan WHERE m.fecha_fin < CURDATE() OR m.estado='vencida' ORDER BY m.fecha_fin ASC")->fetchAll(PDO::FETCH_ASSOC);
$requests = $db->query("SELECT s.*, p.nombre_plan FROM solicitud_inscripcion s LEFT JOIN plan p ON s.id_plan=p.id_plan ORDER BY s.fecha_solicitud DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="main-content"><div class="container">
<div class="page-header"><div><h1 class="page-title"><span class="material-icons">bar_chart</span>Reportes</h1><p class="page-subtitle">Pagos, membresias vencidas e inscripciones pendientes.</p></div></div>
<section class="dashboard-grid">
<div class="card"><div class="card-header"><h3>Pagos por mes</h3></div><table class="table"><thead><tr><th>Mes</th><th>Pagos</th><th>Total</th></tr></thead><tbody><?php foreach ($payments as $p): ?><tr><td><?php echo htmlspecialchars($p['mes']); ?></td><td><?php echo $p['cantidad']; ?></td><td>S/ <?php echo number_format($p['total'],2); ?></td></tr><?php endforeach; ?></tbody></table></div>
<div class="card"><div class="card-header"><h3>Membresias vencidas</h3></div><table class="table"><thead><tr><th>Cliente</th><th>Plan</th><th>Fin</th><th>Estado</th></tr></thead><tbody><?php foreach ($expired as $m): ?><tr><td><?php echo htmlspecialchars($m['nombre'].' '.$m['apellido']); ?></td><td><?php echo htmlspecialchars($m['nombre_plan']); ?></td><td><?php echo date('d/m/Y', strtotime($m['fecha_fin'])); ?></td><td><?php echo htmlspecialchars($m['estado']); ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<section class="card"><div class="card-header"><h3>Solicitudes publicas recientes</h3></div><div style="overflow-x:auto;"><table class="table"><thead><tr><th>Nombre</th><th>Telefono</th><th>Plan</th><th>Inicio deseado</th><th>Estado</th></tr></thead><tbody><?php foreach ($requests as $s): ?><tr><td><?php echo htmlspecialchars($s['nombre']); ?></td><td><?php echo htmlspecialchars($s['telefono']); ?></td><td><?php echo htmlspecialchars($s['nombre_plan'] ?? 'Sin plan'); ?></td><td><?php echo $s['fecha_inicio'] ? date('d/m/Y', strtotime($s['fecha_inicio'])) : '-'; ?></td><td><span class="badge badge-soft"><?php echo htmlspecialchars($s['estado']); ?></span></td></tr><?php endforeach; ?></tbody></table></div></section>
</div></main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
