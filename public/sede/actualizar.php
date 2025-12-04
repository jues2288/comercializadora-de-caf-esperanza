<?php
session_start();

// Verificar que el usuario esté autenticado y sea de tipo sede
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

// Cargar la página real desde admin
require_once __DIR__ . '/../../sede/actualizar_cantidad.php';