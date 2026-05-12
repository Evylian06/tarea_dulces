<?php
require_once '../../config/auth.php';
requireLogin();

$page_title = "Clientes - Dulces Artesanales";
$page_css = "clients.css";
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';

require_once '../../config/database.php';
require_once '../../models/Client.php';

$database = new Database();
$db = $database->getConnection();
$client = new Client($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $client->nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
        $client->apellido = isset($_POST['apellido']) ? $_POST['apellido'] : '';
        $client->dni = isset($_POST['dni']) ? $_POST['dni'] : '';
        $client->telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
        $client->direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';
        $client->correo = isset($_POST['correo']) ? $_POST['correo'] : '';

        if (empty($client->nombre) || empty($client->apellido) || empty($client->dni)) {
            $message = 'error=Los campos nombre, apellido y DNI son obligatorios';
        } elseif ($client->dniExists()) {
            $message = 'error=El DNI ya está registrado';
        } elseif (!empty($client->correo) && $client->emailExists()) {
            $message = 'error=El correo electrónico ya está registrado';
        } elseif ($client->create()) {
            $message = 'success=Cliente creado exitosamente';
        } else {
            $message = 'error=Error al crear el cliente';
        }
        
        header("Location: index.php?page=clients&{$message}");
        exit();
    }

    if (isset($_POST['update'])) {
        $client->id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : '';
        $client->nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
        $client->apellido = isset($_POST['apellido']) ? $_POST['apellido'] : '';
        $client->dni = isset($_POST['dni']) ? $_POST['dni'] : '';
        $client->telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
        $client->direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';
        $client->correo = isset($_POST['correo']) ? $_POST['correo'] : '';

        if (empty($client->nombre) || empty($client->apellido) || empty($client->dni)) {
            $message = 'error=Los campos nombre, apellido y DNI son obligatorios';
        } elseif ($client->dniExists()) {
            $message = 'error=El DNI ya está registrado';
        } elseif (!empty($client->correo) && $client->emailExists()) {
            $message = 'error=El correo electrónico ya está registrado';
        } elseif ($client->update()) {
            $message = 'success=Cliente actualizado exitosamente';
        } else {
            $message = 'error=Error al actualizar el cliente';
        }
        
        header("Location: index.php?page=clients&{$message}");
        exit();
    }

    if (isset($_POST['delete'])) {
        $client->id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : '';
        
        if ($client->delete()) {
            $message = 'success=Cliente eliminado exitosamente';
        } else {
            $message = 'error=Error al eliminar el cliente';
        }
        
        header("Location: index.php?page=clients&{$message}");
        exit();
    }
}

// Get clients data for all actions
if ($action == 'search') {
    $search_term = isset($_GET['q']) ? $_GET['q'] : '';
    $clients = $client->search($search_term);
} else {
    $clients = $client->readAll();
}

// Handle different actions
switch ($action) {
    case 'new':
        include 'create.php';
        break;
    case 'edit':
        $client->id_cliente = isset($_GET['id']) ? $_GET['id'] : '';
        if ($client->readOne()) {
            include 'edit.php';
        } else {
            header("Location: index.php?page=clients&error=Cliente no encontrado");
            exit();
        }
        break;
    case 'delete':
        $client->id_cliente = isset($_GET['id']) ? $_GET['id'] : '';
        if ($client->readOne()) {
            include 'delete.php';
        } else {
            header("Location: index.php?page=clients&error=Cliente no encontrado");
            exit();
        }
        break;
    default:
        include 'list.php';
        break;
}
?>

<?php require_once '../layouts/footer.php'; ?>
