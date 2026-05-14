<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();
$page_title = "Pagos - EVYAN Fitness";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("INSERT INTO pago (id_membresia, metodo_pago, monto, fecha_pago, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['id_membresia'], $_POST['metodo_pago'], $_POST['monto'], $_POST['fecha_pago'], $_POST['estado']]);
    $db->prepare("UPDATE membresia SET estado = 'activa' WHERE id_membresia = ?")->execute([$_POST['id_membresia']]);
    header("Location: index.php?page=payments&success=Pago registrado");
    exit();
}
$memberships = $db->query("SELECT m.id_membresia, c.nombre, c.apellido, p.nombre_plan, m.costo FROM membresia m JOIN cliente c ON m.id_cliente=c.id_cliente JOIN plan p ON m.id_plan=p.id_plan ORDER BY m.id_membresia DESC")->fetchAll(PDO::FETCH_ASSOC);
$payments = $db->query("SELECT pa.*, c.nombre, c.apellido, pl.nombre_plan FROM pago pa JOIN membresia m ON pa.id_membresia=m.id_membresia JOIN cliente c ON m.id_cliente=c.id_cliente JOIN plan pl ON m.id_plan=pl.id_plan ORDER BY pa.fecha_pago DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="main-content"><div class="container">
<div class="page-header"><div><h1 class="page-title"><span class="material-icons">payments</span>Pagos</h1><p class="page-subtitle">Registro de monto, metodo, fecha y estado.</p></div></div>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>
<div class="card mb-2"><form method="POST"><div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:1rem;">
<div class="form-group"><label>Membresia *</label><select name="id_membresia" class="form-control" required><?php foreach ($memberships as $m): ?><option value="<?php echo $m['id_membresia']; ?>">#<?php echo $m['id_membresia']; ?> - <?php echo htmlspecialchars($m['nombre'].' '.$m['apellido'].' / '.$m['nombre_plan']); ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Metodo</label><select name="metodo_pago" class="form-control"><option>efectivo</option><option>tarjeta</option><option>yape</option><option>plin</option><option>transferencia</option></select></div>
<div class="form-group"><label>Monto</label><input name="monto" type="number" step="0.01" min="0.01" class="form-control" required></div>
<div class="form-group"><label>Fecha</label><input name="fecha_pago" type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
<div class="form-group"><label>Estado</label><select name="estado" class="form-control"><option>pagado</option><option>pendiente</option><option>anulado</option></select></div>
</div><button class="btn btn-primary"><span class="material-icons">save</span>Registrar Pago</button></form></div>
<div class="card"><div style="overflow-x:auto;"><table class="table"><thead><tr><th>ID</th><th>Cliente</th><th>Plan</th><th>Metodo</th><th>Monto</th><th>Fecha</th><th>Estado</th></tr></thead><tbody><?php foreach ($payments as $p): ?><tr><td>#<?php echo $p['id_pago']; ?></td><td><?php echo htmlspecialchars($p['nombre'].' '.$p['apellido']); ?></td><td><?php echo htmlspecialchars($p['nombre_plan']); ?></td><td><?php echo htmlspecialchars($p['metodo_pago']); ?></td><td>S/ <?php echo number_format($p['monto'],2); ?></td><td><?php echo date('d/m/Y', strtotime($p['fecha_pago'])); ?></td><td><span class="badge badge-soft"><?php echo htmlspecialchars($p['estado']); ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
</div></main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
