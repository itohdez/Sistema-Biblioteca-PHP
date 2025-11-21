<!DOCTYPE html>
<html>
<head>
    <title>Devolución</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    <h1>Devolución de Libro</h1>
    
    <?php 
    if (isset($msg)) {
        $style = (strpos($msg, 'Error') !== false) ? 'color: red;' : 'color: green;';
        echo '<div class="mensaje-resultado" style="max-width: 400px; margin: 10px auto; ' . $style . '">' . htmlspecialchars($msg) . '</div>';
    }
    ?>

    <form action="index.php?action=devolucion" method="POST">
        Préstamo a Devolver: 
        <select name="id_prestamo" required>
            <option value="">Seleccione el Préstamo Activo</option>
            
            <?php 
            if (isset($prestamosActivos) && is_array($prestamosActivos)):
                foreach ($prestamosActivos as $prestamo): ?>
                <option value="<?php echo htmlspecialchars($prestamo['id']); ?>">
                    <?php 
                    echo htmlspecialchars($prestamo['usuario']) . ' | ' . 
                         htmlspecialchars($prestamo['libro']) . ' (Cód. ' . 
                         htmlspecialchars($prestamo['codigo_ejemplar']) . ')'; 
                    ?>
                </option>
            <?php endforeach; 
            else:
                echo '<option value="" disabled>No hay préstamos activos para devolver</option>';
            endif;
            ?>
        </select>
        <br>
        
        <button type="submit">Confirmar Devolución</button>
    </form>
</body>
</html>