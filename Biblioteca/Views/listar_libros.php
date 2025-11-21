<!DOCTYPE html>
<html>
<head>
    <title>Libros</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Libros</h1>
    <table border="1">
        <tr><th>Nombre</th><th>ISBN</th><th>Código Ejemplar</th><th>Categoría</th><th>Disponible</th></tr>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?php echo $libro['nombre']; ?></td>
                <td><?php echo $libro['isbn']; ?></td>
                <td><?php echo $libro['codigo_ejemplar']; ?></td>
                <td><?php echo $libro['categoria']; ?></td>
                <td><?php echo $libro['disponible'] ? 'Sí' : 'No'; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>