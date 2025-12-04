<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

// cargar el archivo REAL que está fuera de /public
require_once __DIR__ . "/../../admin/generar_recibo.php";