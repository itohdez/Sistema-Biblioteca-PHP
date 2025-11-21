<!DOCTYPE html>
<html>
<head>
    <title>Crear Libro</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Crear Libro</h1>
    
    <?php 
    if (isset($msg)) {
        // Asegúrate de tener la clase .mensaje-exito en tu style.css
        echo '<div class="mensaje-exito" style="max-width: 400px; margin: 10px auto;">' . htmlspecialchars($msg) . '</div>';
    }
    ?>

    <form action="index.php?action=crear_libro" method="POST">
        Nombre: <input type="text" name="nombre" required><br>
        ISBN: <input type="text" name="isbn" required><br>
        Código Ejemplar: <input type="text" name="codigo_ejemplar" required><br>
        
        Categoría: 
        <select name="categoria_id" required>
            <option value="">Seleccione una categoría</option>
            
            <?php 
            if (isset($categorias) && is_array($categorias)):
                foreach ($categorias as $categoria): ?>
                <option value="<?php echo htmlspecialchars($categoria['id']); ?>">
                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                </option>
            <?php endforeach; 
            else:
                echo '<option value="" disabled>No hay categorías disponibles</option>';
            endif;
            ?>
        </select>
        <br>
        
        <button type="submit">Crear</button>
    </form>
</body>
</html>