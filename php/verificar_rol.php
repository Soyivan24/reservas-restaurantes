<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarRol($rolesPermitidos = []) {
    if (!isset($_SESSION['id']) || !isset($_SESSION['rol'])) {
        // Redirige si no hay sesión válida
        header("Location: ../html/login.html");
        exit;
    }

    if (!in_array($_SESSION['rol'], $rolesPermitidos)) {
        // Redirige si no tiene el rol permitido
        header("Location: ../html/login.html");
        exit;
    }
}
?>
