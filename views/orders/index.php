<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();

$page_title = "Membresias - EVYAN Fitness";
$page_css = "orders.css";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../models/Client.php';
require_once __DIR__ . '/../../models/Product.php';

$database = new Database();
$db = $database->getConnection();
$order = new Order($db);
$client = new Client($db);
$product = new Product($db);
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order->id_pedido = isset($_POST['id_pedido']) ? $_POST['id_pedido'] : '';
    $order->id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : '';
    $order->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
    $order->fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
    $order->fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';
    $order->total = isset($_POST['total']) ? $_POST['total'] : '';
    $order->estado_pedido = isset($_POST['estado_pedido']) ? $_POST['estado_pedido'] : 'activa';
    $order->observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : '';

    if (isset($_POST['delete'])) {
        $message = $order->delete() ? 'success=Membresia eliminada exitosamente' : 'error=Error al eliminar la membresia';
        header("Location: index.php?page=orders&{$message}");
        exit();
    }

    if (empty($order->id_cliente) || empty($order->id_producto) || empty($order->fecha_inicio) || empty($order->fecha_fin) || empty($order->total)) {
        $message = 'error=Cliente, plan, fechas y costo son obligatorios';
    } elseif (!is_numeric($order->total) || $order->total <= 0) {
        $message = 'error=El costo debe ser un numero mayor a 0';
    } elseif (isset($_POST['create']) && $order->create()) {
        $message = 'success=Membresia creada exitosamente';
    } elseif (isset($_POST['update']) && $order->update()) {
        $message = 'success=Membresia actualizada exitosamente';
    } else {
        $message = 'error=No se pudo guardar la membresia';
    }

    header("Location: index.php?page=orders&{$message}");
    exit();
}

if ($action == 'search') {
    $orders = $order->search(isset($_GET['q']) ? $_GET['q'] : '');
} elseif ($action == 'status') {
    $orders = $order->getByStatus(isset($_GET['s']) ? $_GET['s'] : '');
} else {
    $orders = $order->readAll();
}

$clients = $client->readAll();
$products = $product->readAll();

switch ($action) {
    case 'new':
        include __DIR__ . '/create.php';
        break;
    case 'edit':
        $order->id_pedido = isset($_GET['id']) ? $_GET['id'] : '';
        $order_info = $order->readOne();
        if ($order_info) {
            include __DIR__ . '/edit.php';
        } else {
            header("Location: index.php?page=orders&error=Membresia no encontrada");
            exit();
        }
        break;
    case 'delete':
        $order->id_pedido = isset($_GET['id']) ? $_GET['id'] : '';
        $order_info = $order->readOne();
        if ($order_info) {
            include __DIR__ . '/delete.php';
        } else {
            header("Location: index.php?page=orders&error=Membresia no encontrada");
            exit();
        }
        break;
    default:
        include __DIR__ . '/list.php';
        break;
}
?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
