<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Usuarios</h1>
    <table border="1">
        <tr><th>Nombre</th><th>Cédula</th><th>Tipo</th><th>Activo</th><th>Libros Prestados</th><th>Acciones</th></tr>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?php echo $usuario['nombre']; ?></td>
                <td><?php echo $usuario['cedula']; ?></td>
                <td><?php echo $usuario['tipo']; ?></td>
                <td><?php echo $usuario['activo'] ? 'Sí' : 'No'; ?></td>
                <td><?php echo $usuario['libros_prestados']; ?></td>
                <td>
                    <?php if (!$usuario['activo']): ?>
                        <a href="index.php?action=activar_usuario&id=<?php echo $usuario['id']; ?>">Activar</a>
                    <?php endif; ?>
                    <a href="index.php?action=modificar_usuario&cedula=<?php echo $usuario['cedula']; ?>">Modificar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>