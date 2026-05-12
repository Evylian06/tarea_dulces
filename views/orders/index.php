<?php
require_once '../../config/auth.php';
requireLogin();

$page_title = "Pedidos - Dulces Artesanales";
$page_css = "orders.css";
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';

require_once '../../config/database.php';
require_once '../../models/Order.php';
require_once '../../models/Client.php';
require_once '../../models/Product.php';

$database = new Database();
$db = $database->getConnection();
$order = new Order($db);
$client = new Client($db);
$product = new Product($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $order->id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : '';
        $order->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
        $order->cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : '';
        $order->total = isset($_POST['total']) ? $_POST['total'] : '';
        $order->estado_pedido = 'pendiente';

        if (empty($order->id_cliente) || empty($order->id_producto) || empty($order->cantidad) || empty($order->total)) {
            $message = 'error=Todos los campos son obligatorios';
        } elseif (!is_numeric($order->cantidad) || $order->cantidad <= 0) {
            $message = 'error=La cantidad debe ser un número mayor a 0';
        } elseif (!is_numeric($order->total) || $order->total <= 0) {
            $message = 'error=El total debe ser un número mayor a 0';
        } elseif ($order->create()) {
            // Update product stock
            $product->id_producto = $order->id_producto;
            $product->updateStock(-$order->cantidad);
            
            $message = 'success=Pedido creado exitosamente';
        } else {
            $message = 'error=Error al crear el pedido';
        }
        
        header("Location: index.php?page=orders&{$message}");
        exit();
    }

    if (isset($_POST['update'])) {
        $order->id_pedido = isset($_POST['id_pedido']) ? $_POST['id_pedido'] : '';
        $order->id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : '';
        $order->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
        $order->cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : '';
        $order->total = isset($_POST['total']) ? $_POST['total'] : '';
        $order->estado_pedido = isset($_POST['estado_pedido']) ? $_POST['estado_pedido'] : '';

        if (empty($order->id_cliente) || empty($order->id_producto) || empty($order->cantidad) || empty($order->total)) {
            $message = 'error=Todos los campos son obligatorios';
        } elseif (!is_numeric($order->cantidad) || $order->cantidad <= 0) {
            $message = 'error=La cantidad debe ser un número mayor a 0';
        } elseif (!is_numeric($order->total) || $order->total <= 0) {
            $message = 'error=El total debe ser un número mayor a 0';
        } elseif ($order->update()) {
            $message = 'success=Pedido actualizado exitosamente';
        } else {
            $message = 'error=Error al actualizar el pedido';
        }
        
        header("Location: index.php?page=orders&{$message}");
        exit();
    }

    if (isset($_POST['update_status'])) {
        $order->id_pedido = isset($_POST['id_pedido']) ? $_POST['id_pedido'] : '';
        $order->estado_pedido = isset($_POST['estado_pedido']) ? $_POST['estado_pedido'] : '';

        if ($order->updateStatus()) {
            $message = 'success=Estado del pedido actualizado exitosamente';
        } else {
            $message = 'error=Error al actualizar el estado del pedido';
        }
        
        header("Location: index.php?page=orders&{$message}");
        exit();
    }

    if (isset($_POST['delete'])) {
        $order->id_pedido = isset($_POST['id_pedido']) ? $_POST['id_pedido'] : '';
        
        // Get order info to restore stock
        $order_info = $order->readOne();
        if ($order_info && $order_info['estado_pedido'] != 'cancelado') {
            $product->id_producto = $order_info['id_producto'];
            $product->updateStock($order_info['cantidad']);
        }
        
        if ($order->delete()) {
            $message = 'success=Pedido eliminado exitosamente';
        } else {
            $message = 'error=Error al eliminar el pedido';
        }
        
        header("Location: index.php?page=orders&{$message}");
        exit();
    }
}

// Get orders data for all actions
if ($action == 'search') {
    $search_term = isset($_GET['q']) ? $_GET['q'] : '';
    $orders = $order->search($search_term);
} elseif ($action == 'status') {
    $status = isset($_GET['s']) ? $_GET['s'] : '';
    $orders = $order->getByStatus($status);
} else {
    $orders = $order->readAll();
}

$clients = $client->readAll();
$products = $product->readAll();

// Handle different actions
switch ($action) {
    case 'new':
        include 'create.php';
        break;
    case 'edit':
        $order->id_pedido = isset($_GET['id']) ? $_GET['id'] : '';
        $order_info = $order->readOne();
        if ($order_info) {
            include 'edit.php';
        } else {
            header("Location: index.php?page=orders&error=Pedido no encontrado");
            exit();
        }
        break;
    case 'delete':
        $order->id_pedido = isset($_GET['id']) ? $_GET['id'] : '';
        $order_info = $order->readOne();
        if ($order_info) {
            include 'delete.php';
        } else {
            header("Location: index.php?page=orders&error=Pedido no encontrado");
            exit();
        }
        break;
    default:
        include 'list.php';
        break;
}
?>

<?php require_once '../layouts/footer.php'; ?>
