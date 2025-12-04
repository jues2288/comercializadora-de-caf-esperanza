<?php
session_start();

if (!isset($_SESSION['usuario']['sede_id'])) {
    header("Location: ../login.php");
    exit;
}

// Cargar la página real desde admin
require_once __DIR__ . '/../../admin/compras_personas.php';
