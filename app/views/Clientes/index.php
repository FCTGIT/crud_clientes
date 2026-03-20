<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Clientes</title>
</head>
<body>

<h1>Listado de clientes</h1>

<a href="index.php?action=create">Crear cliente</a>

<table border="1">
<tr>
  <th>ID  </th>
  <th>Nombre</th>
  <th>Direccion</th>
  <th>Edad</th>
  <th>acciones</th>
</tr>

<?php foreach ($clientes as $c): ?>
<tr>
  <td><?php echo $c['id']; ?></td>
  <td><?php echo $c['nombre']; ?></td>
  <td><?php echo $c['direccion']; ?></td>
  <td><?php echo $c['edad']; ?></td>




  <td>
    <a href="index.php?action=edit&id=<?php echo $c['id']; ?>">Editar</a>

    <form method="post" action="index.php?action=delete" style="display:inline">
      <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
      <button>Borrar</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>