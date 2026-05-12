<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../views/auth/login.php");
        exit();
    }
}

function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

function requireAdmin() {
    requireLogin();
    if (getUserRole() !== 'admin') {
        header("Location: ../views/dashboard/index.php?error=Acceso denegado");
        exit();
    }
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

function logout() {
    session_destroy();
    header("Location: ../views/auth/login.php");
    exit();
}
?>
