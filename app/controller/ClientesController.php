<?php
require_once __DIR__ . '/../model/Clientes.php';

class clienteController
{
  public function index(): void
  {
    $clientes = cliente::all();
    require __DIR__ . '/../views/Clientes/index.php';
  }

  public function create(): void
  {
    $error = '';
    require __DIR__ . '/../views/Clientes/create.php';
  }

  public function store(): void
  {
    try {
      $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'fecha_primera_compra' => $_POST['fecha'] ?? null,
        'direccion' => $_POST['direccion'] ?? '',
        'edad' => (int)($_POST['edad'] ?? 0)
        
      ];

      cliente::create($data);

      header("Location: index.php?action=index");
      exit;
    } catch (Exception $e) {
      $error = $e->getMessage();
      require __DIR__ . '/../views/Clientes/create.php';
    }
  }

  public function edit(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $cliente = cliente::find($id);

    if (!$cliente) {
      echo "Cliente no encontrado";
      return;
    }

    $error = '';
    require __DIR__ . '/../views/Clientes/edit.php';
  }

  public function update(): void
  {
    try {
      $id = (int)($_POST['id'] ?? 0);

      $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'fecha_primera_compra' => $_POST['fecha'] ?? null,
        'direccion' => $_POST['direccion'] ?? '',
        'edad' => (int)($_POST['edad'] ?? 0),
        
      ];

      cliente::update($id, $data);

      header("Location: index.php?action=index");
      exit;
    } catch (Exception $e) {
      $error = $e->getMessage();
      $cliente = cliente::find($id);
      require __DIR__ . '/../views/Clientes/edit.php';
    }
  }

  public function delete(): void
  {
    $id = (int)($_POST['id'] ?? 0);
    cliente::delete($id);

    header("Location: index.php?action=index");
    exit;
  }
}