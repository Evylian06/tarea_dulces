<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect_to('views/auth/login.php');
        }

        $user->correo = trim($_POST['correo'] ?? '');
        $user->contrasena = $_POST['contrasena'] ?? '';

        if ($user->login()) {
            $_SESSION['user_id'] = $user->id_usuario;
            $_SESSION['username'] = $user->nombre_usuario;
            $_SESSION['email'] = $user->correo;
            $_SESSION['role'] = $user->rol;

            redirect_to('views/dashboard/index.php?page=dashboard');
        }

        redirect_to('views/auth/login.php?error=' . urlencode('Correo o contrasena incorrectos'));
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect_to('views/auth/register.php');
        }

        $user->nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
        $user->correo = trim($_POST['correo'] ?? '');
        $user->contrasena = $_POST['contrasena'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($user->nombre_usuario) || empty($user->correo) || empty($user->contrasena)) {
            redirect_to('views/auth/register.php?error=' . urlencode('Todos los campos son obligatorios'));
        }

        if ($user->contrasena !== $confirm_password) {
            redirect_to('views/auth/register.php?error=' . urlencode('Las contrasenas no coinciden'));
        }

        if (strlen($user->contrasena) < 6) {
            redirect_to('views/auth/register.php?error=' . urlencode('La contrasena debe tener al menos 6 caracteres'));
        }

        if ($user->emailExists()) {
            redirect_to('views/auth/register.php?error=' . urlencode('Este correo electronico ya esta registrado'));
        }

        if ($user->usernameExists()) {
            redirect_to('views/auth/register.php?error=' . urlencode('Este nombre de usuario ya esta en uso'));
        }

        if ($user->register()) {
            redirect_to('views/auth/login.php?success=' . urlencode('Usuario registrado exitosamente'));
        }

        redirect_to('views/auth/register.php?error=' . urlencode('Error al registrar el usuario'));
        break;

    case 'logout':
        session_destroy();
        redirect_to('views/public/home.php');
        break;

    default:
        redirect_to('views/public/home.php');
        break;
}
?>
