<!DOCTYPE html>
<html lang="es">
<head>
    <title>Gestionar Categorías</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=dashboard" class="btn-regreso">← Volver al Dashboard</a>
    
    <div class="main-content-box">
        <h1>Gestión de Categorías</h1>
        
        <?php 
        
        if (isset($msg)) {
           
            $clase_msg = (strpos($msg, 'Error') !== false || strpos($msg, 'No se puede eliminar') !== false) ? 'msg-error' : 'msg-success';
            echo '<div class="mensaje-resultado ' . $clase_msg . '">' . htmlspecialchars($msg) . '</div>';
        }
        ?>

        <h2 class="section-title">Crear Nueva Categoría</h2>
        <form action="index.php?action=gestionarCategorias" method="POST" class="form-standard">
            <label for="nombre_crear">Nombre de la Categoría:</label>
            <input type="text" id="nombre_crear" name="nombre_crear" required><br>
            <button type="submit" name="action_type" value="crear" class="btn btn-primary">Crear Categoría</button>
        </form>

        <hr class="separator">
        
        <h2 class="section-title">Categorías Existentes</h2>
        
        <div class="list-container">
            <?php 
            if (!empty($categorias)): ?>
                <ul class="category-list">
                    <?php foreach ($categorias as $cat): ?>
                        <li class="category-item">
                            <span class="category-name"><?php echo htmlspecialchars($cat['nombre']); ?> (ID: <?php echo htmlspecialchars($cat['id']); ?>)</span>
                            
                            <form action="index.php?action=gestionarCategorias" method="POST" onsubmit="return confirm('¿Está seguro de eliminar la categoría <?php echo htmlspecialchars($cat['nombre']); ?>?');" class="form-delete">
                                <input type="hidden" name="eliminar_id" value="<?php echo htmlspecialchars($cat['id']); ?>">
                                <button type="submit" name="action_type" value="eliminar" class="btn btn-danger">Eliminar</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-data">No hay categorías registradas.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>