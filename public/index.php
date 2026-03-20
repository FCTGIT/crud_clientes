<?php
require_once __DIR__ . '/../app/controller/ClientesController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$controller = new clienteController();

// Si el método no existe, error sencillo
if (!method_exists($controller, $action)) {
  echo "Acción no encontrada";
  exit;
}

// Llamamos a la acción
$controller->$action();