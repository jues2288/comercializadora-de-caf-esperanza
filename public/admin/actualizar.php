<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Cargar la página real desde admin (carpeta pública)
require_once __DIR__ . '/../../admin/actualizar_cantidad_admin.php';