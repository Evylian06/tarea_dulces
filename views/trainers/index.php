<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();
$page_title = "Entrenadores - EVYAN Fitness";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $db->prepare("DELETE FROM entrenador WHERE id_entrenador = ?");
        $stmt->execute([$_POST['id_entrenador']]);
        header("Location: index.php?page=trainers&success=Entrenador eliminado");
        exit();
    }
    $sql = isset($_POST['id_entrenador']) && $_POST['id_entrenador']
        ? "UPDATE entrenador SET nombre=?, especialidad=?, telefono=?, correo=?, horario=?, estado=? WHERE id_entrenador=?"
        : "INSERT INTO entrenador (nombre, especialidad, telefono, correo, horario, estado) VALUES (?, ?, ?, ?, ?, ?)";
    $params = [$_POST['nombre'], $_POST['especialidad'], $_POST['telefono'], $_POST['correo'], $_POST['horario'], $_POST['estado']];
    if (!empty($_POST['id_entrenador'])) $params[] = $_POST['id_entrenador'];
    $db->prepare($sql)->execute($params);
    header("Location: index.php?page=trainers&success=Entrenador guardado");
    exit();
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM entrenador WHERE id_entrenador = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
$trainers = $db->query("SELECT * FROM entrenador ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="main-content"><div class="container">
    <div class="page-header"><div><h1 class="page-title"><span class="material-icons">sports</span>Entrenadores</h1><p class="page-subtitle">Registro de especialidades, horarios y estado.</p></div></div>
    <?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>
    <div class="card mb-2">
        <form method="POST">
            <input type="hidden" name="id_entrenador" value="<?php echo htmlspecialchars($edit['id_entrenador'] ?? ''); ?>">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
                <div class="form-group"><label>Nombre *</label><input name="nombre" class="form-control" required value="<?php echo htmlspecialchars($edit['nombre'] ?? ''); ?>"></div>
                <div class="form-group"><label>Especialidad *</label><input name="especialidad" class="form-control" required value="<?php echo htmlspecialchars($edit['especialidad'] ?? ''); ?>"></div>
                <div class="form-group"><label>Telefono</label><input name="telefono" class="form-control" value="<?php echo htmlspecialchars($edit['telefono'] ?? ''); ?>"></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 160px;gap:1rem;">
                <div class="form-group"><label>Correo</label><input name="correo" type="email" class="form-control" value="<?php echo htmlspecialchars($edit['correo'] ?? ''); ?>"></div>
                <div class="form-group"><label>Horario</label><input name="horario" class="form-control" value="<?php echo htmlspecialchars($edit['horario'] ?? ''); ?>"></div>
                <div class="form-group"><label>Estado</label><select name="estado" class="form-control"><option value="activo">Activo</option><option value="inactivo" <?php echo (($edit['estado'] ?? '') === 'inactivo') ? 'selected' : ''; ?>>Inactivo</option></select></div>
            </div>
            <button class="btn btn-primary" type="submit"><span class="material-icons">save</span>Guardar</button>
        </form>
    </div>
    <div class="card"><div style="overflow-x:auto;"><table class="table"><thead><tr><th>Nombre</th><th>Especialidad</th><th>Telefono</th><th>Horario</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
        <?php foreach ($trainers as $trainer): ?><tr><td><?php echo htmlspecialchars($trainer['nombre']); ?></td><td><?php echo htmlspecialchars($trainer['especialidad']); ?></td><td><?php echo htmlspecialchars($trainer['telefono']); ?></td><td><?php echo htmlspecialchars($trainer['horario']); ?></td><td><span class="badge badge-soft"><?php echo htmlspecialchars($trainer['estado']); ?></span></td><td><a class="btn btn-sm btn-primary" href="?page=trainers&edit=<?php echo $trainer['id_entrenador']; ?>"><span class="material-icons" style="font-size:1rem;">edit</span></a><form method="POST" style="display:inline;"><input type="hidden" name="id_entrenador" value="<?php echo $trainer['id_entrenador']; ?>"><button name="delete" class="btn btn-sm btn-danger"><span class="material-icons" style="font-size:1rem;">delete</span></button></form></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
</div></main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
