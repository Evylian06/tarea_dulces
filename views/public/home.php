<?php
require_once __DIR__ . '/../../config/paths.php';
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $stmt = $db->prepare("INSERT INTO solicitud_inscripcion (nombre, dni, telefono, correo, id_plan, fecha_inicio, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['nombre'], $_POST['dni'], $_POST['telefono'], $_POST['correo'], $_POST['id_plan'], $_POST['fecha_inicio'], $_POST['observaciones']]);
    redirect_to('views/public/home.php?success=' . urlencode('Solicitud enviada. Nos comunicaremos contigo pronto.'));
}
$plans = $db->query("SELECT * FROM plan WHERE estado='activo' ORDER BY precio")->fetchAll(PDO::FETCH_ASSOC);
$trainers = $db->query("SELECT * FROM entrenador WHERE estado='activo' ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVYAN Fitness</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
<main class="container" style="padding:2rem 1rem;">
    <div class="page-header">
        <div>
            <h1 class="page-title"><span class="material-icons">fitness_center</span>EVYAN Fitness</h1>
            <p class="page-subtitle">Planes, entrenadores, horarios y clases para iniciar tu entrenamiento.</p>
        </div>
        <a class="btn btn-primary" href="<?php echo app_url('views/auth/login.php'); ?>"><span class="material-icons">login</span>Administracion</a>
    </div>

    <?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div><?php endif; ?>

    <section class="stat-grid">
        <?php foreach ($plans as $plan): ?>
            <article class="card">
                <div class="card-header"><h3><?php echo htmlspecialchars($plan['nombre_plan']); ?></h3></div>
                <p><strong>S/ <?php echo number_format($plan['precio'], 2); ?></strong> por <?php echo $plan['duracion_dias']; ?> dias</p>
                <p><?php echo htmlspecialchars($plan['descripcion']); ?></p>
                <p><span class="badge badge-soft"><?php echo htmlspecialchars($plan['tipo']); ?></span></p>
                <p><?php echo htmlspecialchars($plan['beneficios']); ?></p>
                <a href="#inscripcion" class="btn btn-secondary"><span class="material-icons">assignment</span>Solicitar inscripcion</a>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="dashboard-grid" style="margin-top:2rem;">
        <div class="card">
            <div class="card-header"><h3>Entrenadores</h3></div>
            <table class="table"><thead><tr><th>Nombre</th><th>Especialidad</th><th>Horario</th></tr></thead><tbody>
                <?php foreach ($trainers as $trainer): ?><tr><td><?php echo htmlspecialchars($trainer['nombre']); ?></td><td><?php echo htmlspecialchars($trainer['especialidad']); ?></td><td><?php echo htmlspecialchars($trainer['horario']); ?></td></tr><?php endforeach; ?>
            </tbody></table>
        </div>
        <div class="card" id="inscripcion">
            <div class="card-header"><h3>Formulario de inscripcion</h3></div>
            <form method="POST">
                <div class="form-group"><label>Nombre completo *</label><input name="nombre" class="form-control" required></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group"><label>DNI</label><input name="dni" class="form-control"></div>
                    <div class="form-group"><label>Telefono</label><input name="telefono" class="form-control"></div>
                </div>
                <div class="form-group"><label>Correo</label><input name="correo" type="email" class="form-control"></div>
                <div class="form-group"><label>Plan deseado</label><select name="id_plan" class="form-control"><?php foreach ($plans as $plan): ?><option value="<?php echo $plan['id_plan']; ?>"><?php echo htmlspecialchars($plan['nombre_plan']); ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label>Fecha de inicio</label><input name="fecha_inicio" type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
                <div class="form-group"><label>Observaciones</label><textarea name="observaciones" class="form-control" rows="3"></textarea></div>
                <button class="btn btn-primary" type="submit"><span class="material-icons">send</span>Enviar solicitud</button>
            </form>
        </div>
    </section>
</main>
</body>
</html>
