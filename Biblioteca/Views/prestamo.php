<!DOCTYPE html>
<html>
<head>
    <title>Préstamo</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Préstamo de Libro</h1>
    
    <?php 
    // Muestra el mensaje de resultado del préstamo ($msg)
    if (isset($msg)) {
        // Asumiendo que .mensaje-exito puede usarse para éxito o error con estilos adecuados
        $style = (strpos($msg, 'Error') !== false) ? 'color: red;' : 'color: green;';
        echo '<div class="mensaje-resultado" style="max-width: 400px; margin: 10px auto; ' . $style . '">' . htmlspecialchars($msg) . '</div>';
    }
    ?>

    <form action="index.php?action=prestamo" method="POST">
        ISBN: <input type="text" name="isbn" placeholder="Opcional" value="" ><br> 
        
        Usuario: 
        <select name="usuario_id" required>
            <option value="">Seleccione un Usuario</option>
            <?php 
            if (isset($usuariosActivos) && is_array($usuariosActivos)):
                foreach ($usuariosActivos as $usuario): ?>
                <option value="<?php echo htmlspecialchars($usuario['id']); ?>">
                    <?php echo htmlspecialchars($usuario['nombre']) . ' (Cédula: ' . htmlspecialchars($usuario['cedula']) . ')'; ?>
                </option>
            <?php endforeach; 
            else:
                echo '<option value="" disabled>No hay usuarios activos</option>';
            endif;
            ?>
        </select>
        <br>

        Ejemplar (Libro ID): 
        <select name="libro_id" required>
            <option value="">Seleccione un Ejemplar Disponible</option>
            <?php 
            if (isset($ejemplaresDisponibles) && is_array($ejemplaresDisponibles)):
                foreach ($ejemplaresDisponibles as $libro): ?>
                <option value="<?php echo htmlspecialchars($libro['id']); ?>">
                    <?php echo htmlspecialchars($libro['nombre']) . ' (Cód. ' . htmlspecialchars($libro['codigo_ejemplar']) . ')'; ?>
                </option>
            <?php endforeach; 
            else:
                echo '<option value="" disabled>No hay ejemplares disponibles</option>';
            endif;
            ?>
        </select>
        <br>
        
        <button type="submit">Prestar</button>
    </form>
</body>
</html>