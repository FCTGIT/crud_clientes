<?php
require_once __DIR__ . '/../Database.php';

class cliente
{
  public static function all(): array
  {
    $stmt = Database::pdo()->query("SELECT * FROM clientes ORDER BY id DESC");
    return $stmt->fetchAll();
  }

  public static function find(int $id): ?array
  {
    $stmt = Database::pdo()->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    return $data ?: null;
  }

  public static function create(array $data): void
  {
    $sql = "INSERT INTO clientes 
    (nombre, fecha_primera_compra, direccion, edad)
    VALUES (?, ?, ?, ?)";

    Database::pdo()->prepare($sql)->execute([
      $data['nombre'],
      $data['fecha_primera_compra'],
      $data['direccion'],
      $data['edad']

    ]);
  }

  public static function update(int $id, array $data): void
  {
    $sql = "UPDATE clientes SET
      nombre = ?,
      fecha_primera_compra = ?,
      direccion = ?,
      edad = ?,

      WHERE id = ?";

    Database::pdo()->prepare($sql)->execute([
      $data['nombre'],
      $data['fecha_primera_compra'],
      $data['direccion'],
      $data['edad'],

      $id
    ]);
  }

  public static function delete(int $id): void
  {
    $stmt = Database::pdo()->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
  }
}