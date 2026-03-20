<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar cliente</title>
</head>
<body>

<h1>Editar cliente</h1>

<form method="post" action="index.php?action=update">
  <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">

  <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>"><br>
  <input type="date" name="fecha" value="<?php echo $cliente['fecha_primera_compra']; ?>"><br>
  <input type="text" name="direccion" value="<?php echo $cliente['direccion']; ?>"><br>
  <input type="number" name="edad" value="<?php echo $cliente['edad']; ?>"><br>


  <button type="submit">Actualizar</button>
</form>

<a href="index.php?action=index">Volver</a>

</body>
</html>