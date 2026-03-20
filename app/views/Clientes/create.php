<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear cliente</title>
</head>
<body>

<h1>Crear cliente</h1>

<?php if ($error !== ''): ?>
  <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post" action="index.php?action=store">

  <input type="text" name="nombre" placeholder="Nombre"><br>
  <input type="date" name="fecha"><br>
  <input type="text" name="direccion" placeholder="Dirección"><br>
  <input type="number" name="edad" placeholder="Edad"><br>


  <button type="submit">Guardar</button>
</form>

<a href="index.php?action=index">Volver</a>

</body>
</html>