<!DOCTYPE html>
<html>
<head>
    <title>Login Bibliotecario</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8">
</head>
<body>
    <a href="index.php?action=home" class="btn-regreso">← Volver al Inicio</a>
    <h1>Login</h1>
    <form action="index.php?action=login" method="POST">
        Usuario: <input type="text" name="usuario" required><br>
        Contraseña: <input type="password" name="password" required><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>