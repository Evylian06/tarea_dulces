<?php
require_once __DIR__ . '/../../config/auth.php';
requireLogin();

$page_title = "Planes - EVYAN Fitness";
$page_css = "products.css";
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
    $product->nombre_producto = isset($_POST['nombre_producto']) ? $_POST['nombre_producto'] : '';
    $product->categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
    $product->region_origen = isset($_POST['region_origen']) ? $_POST['region_origen'] : '';
    $product->precio = isset($_POST['precio']) ? $_POST['precio'] : '';
    $product->stock = isset($_POST['stock']) ? $_POST['stock'] : '';
    $product->descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';

    if (isset($_POST['delete'])) {
        $message = $product->delete() ? 'success=Plan eliminado exitosamente' : 'error=Error al eliminar el plan';
    } elseif (empty($product->nombre_producto) || empty($product->categoria) || empty($product->precio) || empty($product->stock)) {
        $message = 'error=Nombre, tipo, precio y duracion son obligatorios';
    } elseif (!is_numeric($product->precio) || $product->precio <= 0 || !is_numeric($product->stock) || $product->stock <= 0) {
        $message = 'error=Precio y duracion deben ser mayores a 0';
    } elseif (isset($_POST['create']) && $product->create()) {
        $message = 'success=Plan creado exitosamente';
    } elseif (isset($_POST['update']) && $product->update()) {
        $message = 'success=Plan actualizado exitosamente';
    } else {
        $message = 'error=No se pudo guardar el plan';
    }

    header("Location: index.php?page=products&{$message}");
    exit();
}

if ($action == 'search') {
    $products = $product->search(isset($_GET['q']) ? $_GET['q'] : '');
} elseif ($action == 'category') {
    $products = $product->getByCategory(isset($_GET['cat']) ? $_GET['cat'] : '');
} else {
    $products = $product->readAll();
}

$categories = $product->getCategories();

switch ($action) {
    case 'new':
        include __DIR__ . '/create.php';
        break;
    case 'edit':
        $product->id_producto = isset($_GET['id']) ? $_GET['id'] : '';
        if ($product->readOne()) {
            include __DIR__ . '/edit.php';
        } else {
            header("Location: index.php?page=products&error=Plan no encontrado");
            exit();
        }
        break;
    case 'delete':
        $product->id_producto = isset($_GET['id']) ? $_GET['id'] : '';
        if ($product->readOne()) {
            include __DIR__ . '/delete.php';
        } else {
            header("Location: index.php?page=products&error=Plan no encontrado");
            exit();
        }
        break;
    default:
        include __DIR__ . '/list.php';
        break;
}
?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
