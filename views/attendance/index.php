<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();
$page_title = "Asistencias - EVYAN Fitness";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("INSERT INTO asistencia (id_cliente, fecha, hora_entrada, observacion) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['id_cliente'], $_POST['fecha'], $_POST['hora_entrada'], $_POST['observacion']]);
    header("Location: index.php?page=attendance&success=Asistencia registrada");
    exit();
}
$clients = $db->query("SELECT id_cliente, nombre, apellido, dni FROM cliente ORDER BY apellido, nombre")->fetchAll(PDO::FETCH_ASSOC);
$rows = $db->query("SELECT a.*, c.nombre, c.apellido, c.dni FROM asistencia a JOIN cliente c ON a.id_cliente=c.id_cliente ORDER BY a.fecha DESC, a.hora_entrada DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="main-content"><div class="container">
<div class="page-header"><div><h1 class="page-title"><span class="material-icons">fact_check</span>Asistencias</h1><p class="page-subtitle">Control diario de ingreso de clientes.</p></div></div>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>
<div class="card mb-2"><form method="POST"><div style="display:grid;grid-template-columns:2fr 1fr 1fr 2fr;gap:1rem;">
<div class="form-group"><label>Cliente *</label><select name="id_cliente" class="form-control" required><?php foreach ($clients as $c): ?><option value="<?php echo $c['id_cliente']; ?>"><?php echo htmlspecialchars($c['apellido'].' '.$c['nombre'].' - '.$c['dni']); ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Fecha</label><input name="fecha" type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
<div class="form-group"><label>Hora</label><input name="hora_entrada" type="time" class="form-control" value="<?php echo date('H:i'); ?>" required></div>
<div class="form-group"><label>Observacion</label><input name="observacion" class="form-control"></div>
</div><button class="btn btn-primary"><span class="material-icons">save</span>Registrar Asistencia</button></form></div>
<div class="card"><div style="overflow-x:auto;"><table class="table"><thead><tr><th>Cliente</th><th>DNI</th><th>Fecha</th><th>Hora</th><th>Observacion</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?php echo htmlspecialchars($r['nombre'].' '.$r['apellido']); ?></td><td><?php echo htmlspecialchars($r['dni']); ?></td><td><?php echo date('d/m/Y', strtotime($r['fecha'])); ?></td><td><?php echo htmlspecialchars($r['hora_entrada']); ?></td><td><?php echo htmlspecialchars($r['observacion']); ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</div></main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
