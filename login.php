<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
<link rel="stylesheet" href="../css/style.css?v=login">
</head>
<body class="pag-formulario">
<h2>Acceso de usuarios</h2>
<form method="post" action="../logica/login_logic.php"> <!--Uso de post que es más seguro que get-->
    <label>Email *</label>
    <input type="email" name="email" required>
    <label>Contraseña *</label>
    <input type="password" name="password" required>
    <button type="submit" name="entrar">Entrar</button>
</form>

</body>
</html>
