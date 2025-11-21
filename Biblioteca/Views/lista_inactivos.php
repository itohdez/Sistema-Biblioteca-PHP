<!DOCTYPE html>
<html>
<head>
    <title>Usuarios Inactivos</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Usuarios Inactivos</h1>
    <ul>
        <?php foreach ($usuarios as $usuario): ?>
            <li><?php echo $usuario['nombre'] . ' - ' . $usuario['cedula']; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>