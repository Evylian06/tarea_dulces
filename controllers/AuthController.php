<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user->correo = isset($_POST['correo']) ? $_POST['correo'] : '';
            $user->contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

            if ($user->login()) {
                $_SESSION['user_id'] = $user->id_usuario;
                $_SESSION['username'] = $user->nombre_usuario;
                $_SESSION['email'] = $user->correo;
                $_SESSION['role'] = $user->rol;
                
                header("Location: /dulces_artesanales/views/dashboard/index.php");
                exit();
            } else {
                $error = "Correo o contraseña incorrectos";
                header("Location: /dulces_artesanales/views/auth/login.php?error=" . urlencode($error));
                exit();
            }
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user->nombre_usuario = isset($_POST['nombre_usuario']) ? $_POST['nombre_usuario'] : '';
            $user->correo = isset($_POST['correo']) ? $_POST['correo'] : '';
            $user->contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
            $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

            if (empty($user->nombre_usuario) || empty($user->correo) || empty($user->contrasena)) {
                $error = "Todos los campos son obligatorios";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }

            if ($user->contrasena !== $confirm_password) {
                $error = "Las contraseñas no coinciden";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }

            if (strlen($user->contrasena) < 6) {
                $error = "La contraseña debe tener al menos 6 caracteres";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }

            if ($user->emailExists()) {
                $error = "Este correo electrónico ya está registrado";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }

            if ($user->usernameExists()) {
                $error = "Este nombre de usuario ya está en uso";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }

            if ($user->register()) {
                $success = "Usuario registrado exitosamente";
                header("Location: /dulces_artesanales/views/auth/login.php?success=" . urlencode($success));
                exit();
            } else {
                $error = "Error al registrar el usuario";
                header("Location: /dulces_artesanales/views/auth/register.php?error=" . urlencode($error));
                exit();
            }
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: /dulces_artesanales/views/auth/login.php");
        exit();
        break;

    default:
        header("Location: /dulces_artesanales/views/auth/login.php");
        exit();
        break;
}
?>
