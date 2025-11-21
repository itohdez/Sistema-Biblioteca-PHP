<!DOCTYPE html>
<html>
<head>
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <h1>Modificar Usuario</h1>
    <form action="index.php?action=modificar_usuario" method="POST">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
        Nombre: <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required><br>
        Fecha Nacimiento: <input type="date" name="fecha_nacimiento" value="<?php echo $usuario['fecha_nacimiento']; ?>" required><br>
        Sexo: <select name="sexo"><option <?php if ($usuario['sexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option><option <?php if ($usuario['sexo'] == 'Femenino') echo 'selected'; ?>>Femenino</option></select><br>
        Tipo: <input type="radio" name="tipo" value="estudiante" <?php if ($usuario['tipo'] == 'estudiante') echo 'checked'; ?>> Estudiante
              <input type="radio" name="tipo" value="profesor" <?php if ($usuario['tipo'] == 'profesor') echo 'checked'; ?>> Profesor<br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>