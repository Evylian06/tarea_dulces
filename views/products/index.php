<?php
require_once '../../config/auth.php';
requireLogin();

$page_title = "Productos - Dulces Artesanales";
$page_css = "products.css";
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';

require_once '../../config/database.php';
require_once '../../models/Product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $product->nombre_producto = isset($_POST['nombre_producto']) ? $_POST['nombre_producto'] : '';
        $product->categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
        $product->region_origen = isset($_POST['region_origen']) ? $_POST['region_origen'] : '';
        $product->precio = isset($_POST['precio']) ? $_POST['precio'] : '';
        $product->stock = isset($_POST['stock']) ? $_POST['stock'] : '';
        $product->descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
        $product->imagen = isset($_POST['imagen']) ? $_POST['imagen'] : '';

        if (empty($product->nombre_producto) || empty($product->categoria) || empty($product->precio)) {
            $message = 'error=Los campos nombre, categoría y precio son obligatorios';
        } elseif (!is_numeric($product->precio) || $product->precio <= 0) {
            $message = 'error=El precio debe ser un número mayor a 0';
        } elseif (!is_numeric($product->stock) || $product->stock < 0) {
            $message = 'error=El stock debe ser un número mayor o igual a 0';
        } elseif ($product->create()) {
            $message = 'success=Producto creado exitosamente';
        } else {
            $message = 'error=Error al crear el producto';
        }
        
        header("Location: index.php?page=products&{$message}");
        exit();
    }

    if (isset($_POST['update'])) {
        $product->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
        $product->nombre_producto = isset($_POST['nombre_producto']) ? $_POST['nombre_producto'] : '';
        $product->categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
        $product->region_origen = isset($_POST['region_origen']) ? $_POST['region_origen'] : '';
        $product->precio = isset($_POST['precio']) ? $_POST['precio'] : '';
        $product->stock = isset($_POST['stock']) ? $_POST['stock'] : '';
        $product->descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
        $product->imagen = isset($_POST['imagen']) ? $_POST['imagen'] : '';

        if (empty($product->nombre_producto) || empty($product->categoria) || empty($product->precio)) {
            $message = 'error=Los campos nombre, categoría y precio son obligatorios';
        } elseif (!is_numeric($product->precio) || $product->precio <= 0) {
            $message = 'error=El precio debe ser un número mayor a 0';
        } elseif (!is_numeric($product->stock) || $product->stock < 0) {
            $message = 'error=El stock debe ser un número mayor o igual a 0';
        } elseif ($product->update()) {
            $message = 'success=Producto actualizado exitosamente';
        } else {
            $message = 'error=Error al actualizar el producto';
        }
        
        header("Location: index.php?page=products&{$message}");
        exit();
    }

    if (isset($_POST['delete'])) {
        $product->id_producto = isset($_POST['id_producto']) ? $_POST['id_producto'] : '';
        
        if ($product->delete()) {
            $message = 'success=Producto eliminado exitosamente';
        } else {
            $message = 'error=Error al eliminar el producto';
        }
        
        header("Location: index.php?page=products&{$message}");
        exit();
    }
}

// Get products data for all actions
if ($action == 'search') {
    $search_term = isset($_GET['q']) ? $_GET['q'] : '';
    $products = $product->search($search_term);
} elseif ($action == 'category') {
    $category = isset($_GET['cat']) ? $_GET['cat'] : '';
    $products = $product->getByCategory($category);
} else {
    $products = $product->readAll();
}

$categories = $product->getCategories();

// Handle different actions
switch ($action) {
    case 'new':
        include 'create.php';
        break;
    case 'edit':
        $product->id_producto = isset($_GET['id']) ? $_GET['id'] : '';
        if ($product->readOne()) {
            include 'edit.php';
        } else {
            header("Location: index.php?page=products&error=Producto no encontrado");
            exit();
        }
        break;
    case 'delete':
        $product->id_producto = isset($_GET['id']) ? $_GET['id'] : '';
        if ($product->readOne()) {
            include 'delete.php';
        } else {
            header("Location: index.php?page=products&error=Producto no encontrado");
            exit();
        }
        break;
    default:
        include 'list.php';
        break;
}
?>

<?php require_once '../layouts/footer.php'; ?>
