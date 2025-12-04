<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../../admin/ticket_compra.php';