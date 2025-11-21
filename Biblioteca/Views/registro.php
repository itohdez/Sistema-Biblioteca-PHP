<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=home" class="btn-regreso">← Volver al Inicio</a>
    <h1>Registro de Usuario</h1>
    <form action="index.php?action=registro" method="POST">
        Nombre: <input type="text" name="nombre" required><br>
        Cédula: <input type="text" name="cedula" required><br>
        Fecha Nacimiento (dd/mm/aaaa): <input type="date" name="fecha_nacimiento" required><br>
        Sexo: <select name="sexo"><option>Masculino</option><option>Femenino</option></select><br>
        Tipo: <input type="radio" name="tipo" value="estudiante" checked> Estudiante
              <input type="radio" name="tipo" value="profesor"> Profesor<br>
        <button type="submit">Registrar</button>
    </form>
</body>
</html>